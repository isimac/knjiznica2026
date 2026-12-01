<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clan;
use App\Models\Primjerak;
use App\Models\Posudba;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;



class PosudbaController extends Controller
{
    public function index(): View
    {
        $posudbe=Posudba::with(['clan', 'primjerak.knjiga'])
            ->whereNull('datumPovrata')
            ->orderByDesc('datumPosudbe')
            ->get();

            return view('posudbe.index', ['posudbe' =>$posudbe]);
    }

    public function create(): View
    {
        $clanovi=Clan::orderBy('prezime')->orderBy('ime')->get();
        $primjerci=Primjerak::with('knjiga')->whereDoesntHave('posudba', function($upit)
        {
            $upit->whereNull('datumPovrata');
        })->orderBy('inventarniBroj')->get();

        return view('posudbe.create', ['clanovi'=>$clanovi, 'primjerci'=>$primjerci]);
    }

    public function store(Request $request): RedirectResponse
    {
        $podaci=$request->validate([
            'clan_id'=>['required', 'integer', 'exists:clan,id'],
            'primjerak_id'=>['required', 'integer', 'exists:primjerak,id']
        ]);

        DB::transaction(function () use ($podaci)
        {
            $primjerak=Primjerak::whereKey(
                $podaci['primjerak_id'])->lockForUpdate()->firstOrFail();
               
            $vecPosuden=$primjerak->posudba()->whereNull('datumPovrata')->exists();

            if ($vecPosuden)
                {
                    throw ValidationException::withMessages(['primjerak_id'=>'Odabrani primjerak je već posuđen']);
                }
            
                $datumPosudbe=today();

                //provjera koliko čitač ima posudbi
                $clan=Clan::whereKey($podaci['clan_id'])
                    ->lockForUpdate()->firstOrFail();

                $brojPosudbi=$clan->posudba()->whereNull('datumPovrata')->count();

                if ($brojPosudbi>=3)
                    {
                        throw ValidationException::withMessages([
                            'clan_id'=>'Član već ima tri posuđene knjige'
                        ]);
                    }

               Posudba::create([
                'clan_id'=>$podaci['clan_id'],
                'primjerak_id'=>$podaci['primjerak_id'],
                'datumPosudbe'=>$datumPosudbe->toDateString(),
                'datumPovrata'=>null,
                'brojDanaKasnjenja'=>null,
                'zakasninaPlacena'=>false
               ]); 
        },3);

        return redirect()->route('posudbe.index')
                            ->with('uspjeh', 'Posudba je evidentirana');
    }

    public function povrat(Posudba $posudba): RedirectResponse
    {
        DB::transaction(function () use ($posudba)
        {
            /*
            $primjerak=\App\Models\Primjerak::whereKey($posudba->primjerak_id)
                        ->lockForUpdate()
                        ->firstOrFail();
                        //ovo koristmo kada nemam use \... u zaglavlju ove skripte
            */
            $primjerak=Primjerak::whereKey($posudba->primjerak_id)
                        ->lockForUpdate()
                        ->firstOrFail();

            $posudba=Posudba::whereKey($posudba->id)
                        ->lockForUpdate()
                        ->firstOrFail();

            if ($posudba->datumPovrata!==null)
                {
                    throw ValidationException::withMessages([
                        'povrat'=>'Povrat je već evidentiran'
                    ]);
                }
            $datumPovrata=today();
            $datumPosudbe=$posudba->datumPosudbe;
            //brojDanaKasnjenja=datumPovrata - datumPosudbe
            $brojDanaKasnjenja=$datumPosudbe->diffInDays($datumPovrata)-30;

            if ($brojDanaKasnjenja<0)
                {
                    $brojDanaKasnjenja=0;
                }
            $posudba->update([
                'datumPovrata'=>$datumPovrata->toDateString(),
                'brojDanaKasnjenja'=>$brojDanaKasnjenja
            ]);
        }, 3);

        return redirect()->route('posudbe.index')
            ->with('uspjeh', 'Povrat je uspješno evidentiran');

    }

    public function zakasnjele(): View
    {
        $posudbe=Posudba::with(['clan', 'primjerak.knjiga'])
            ->whereNull('datumPovrata')
            ->where('datumPosudbe', '<', today()->subDays(30))
            ->orderBy('datumPosudbe')
            ->get();

            return view('posudbe.zakasnjele', ['posudbe'=>$posudbe]);
    }

    public function povijest(): View
    {
        $posudbe=Posudba::with(['clan', 'primjerak.knjiga'])
            ->whereNotNull('datumPovrata')
            ->orderByDesc('datumPovrata')
            ->get();

        return view('posudbe.povijest', ['posudbe'=>$posudbe]);
    }

    public function destroy(Posudba $posudba): RedirectResponse
    {
        $posudba->delete();

        return back()->with('uspjeh', 'Posudba je uspješno obrisana.');
    }
}

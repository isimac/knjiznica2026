<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Knjiga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class KnjigaController extends Controller
{
    public function index(Request $request): View
    {
        //__________________DODANO ZA SEARCH PO NASLOVU; AUTORU; ISBN;
        $pretraga=$request->input('pretraga');
        $knjige=Knjiga::query();
        if($pretraga) {
            $knjige->where(function ($upit) use ($pretraga) {
                $upit->where('naslov', 'like', '%'.$pretraga.'%')
                    ->orWhere('autor', 'like', '%'.$pretraga.'%')
                    ->orWhere('isbn', 'like', '%'.$pretraga.'%');
            });
        }

        //ovo je van ifa, tako da ako ne nade nista po onom ifu od gori, povuc ce sve 
        $knjige=$knjige->withCount('primjerak')->get();
    

        //___________________KRAJ SEARCHA_______________________________

        //$knjige=Knjiga::orderBy('naslov')->get();
        //SELECT * FROM knjiga ORDER BY naslov ASC;

        //$knjige=Knjiga::withCount('primjerak')->orderBy('naslov')->get();
        //stvorit će se dodatni atribut (ne u bazi) koji se zove primjerak_count

        return view('knjige.index', ['knjige'=>$knjige]);
        //resources/views/knjige/index.blade.php
    }

    public function create(): View
    {
        return view('knjige.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $podaci=$request->validate([
            'naslov'=>['required', 'string', 'max:255'],
            'autor'=>['required', 'string', 'max:255'],
            'isbn'=>['nullable', 'digits:13', Rule::unique('knjiga', 'isbn')],
            'godinaIzdanja'=>['required', 'integer', 'between:1900,'.date('Y')]
        ]);
        $podaci['isbn']=$podaci['isbn'] ?? null;
        Knjiga::create($podaci);

        return redirect()->route('knjige.index')->with('uspjeh', 'Knjiga je uspješno nadodana');
    }

    public function update(Request $request, Knjiga $knjiga): RedirectResponse
    {
        $podaci=$request->validate([
            'naslov'=>['required', 'string', 'max:255'],
            'autor'=>['required', 'string', 'max:255'],
            'isbn'=>['nullable', 'digits:13', Rule::unique('knjiga', 'isbn')->ignore($knjiga->id)],
            'godinaIzdanja'=>['required', 'integer', 'between:1900, '.date('Y')]
        ]);
        $podaci['isbn']=$podaci['isbn'] ?? null;
        $knjiga->update($podaci);

        return redirect()->route('knjige.index')->with('uspjeh', 'Podatci o knjizi uspješno izmijenjeni');
    }

    public function destroy(Knjiga $knjiga): RedirectResponse
    {
        //ukoliko knjiga ima primjerke, tada ne smijemo brisati
        if ($knjiga->primjerak()->exists())
            {
                return redirect()->route('knjige.index')->with('greska', 'Knjiga ne može biti obrisana jer ima evidentirane primjerke');
            }
        $knjiga->delete();
        return redirect()->route('knjige.index')->with('uspjeh', 'Knjiga je uspješno obrisana');
    }

    public function edit(Knjiga $knjiga)
    {
        return view('knjige.edit', compact('knjiga'));
        //return view('knjige.edit', ['knjiga' => $knjiga]);
    }

    public function show(Knjiga $knjiga): View
    {
        $knjiga->load(['primjerak'=>function ($upit)
        {
            //$knjiga->load('primjerak);
           $upit->orderBy('inventarniBroj'); 
        }]);

        return view('knjige.show',['knjiga'=>$knjiga]);
    }
}

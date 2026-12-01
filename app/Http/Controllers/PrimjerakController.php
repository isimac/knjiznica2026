<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Primjerak;
use App\Models\Knjiga;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class PrimjerakController extends Controller
{
    public function index():View
    {
        $primjerci= Primjerak::with('knjiga')->withExists(['posudba as posuden' => function ($upit)#withExists vraća true ili false, "postoji li barem jedna posudba koja nije vraćena i to što dobiješ spremi u posuđen, prolazi kroz svaki primjerak"
        {
            $upit->whereNull('datumPovrata');

        }])->orderBy('inventarniBroj')->get();
        #$primjerci= Primjerak::with('knjiga')->orderBy('inventarniBroj')->get();
        return view('primjerci.index', compact('primjerci'));
    }
    public function create(Knjiga $knjiga): View
    {   
        return view('primjerci.create', ['knjiga' => $knjiga]);
    }

    public function store(Request $request, Knjiga $knjiga): RedirectResponse
    {
        $podaci = $request->validate([
            'inventarniBroj' => ['required', 'string','max:13', Rule::unique('primjerak', 'inventarniBroj')],
            'knjiga_id' => ['required']
        ]);

        Primjerak::create($podaci);

        return redirect()->route('knjige.show', $knjiga);
    }

    public function edit(Primjerak $primjerak): View
    {
        return view('primjerci.edit', ['primjerak' => $primjerak]);
    }

    public function update(Request $request, Primjerak $primjerak): RedirectResponse
    {
        $podaci = $request->validate([
            'inventarniBroj' => ['required', 'string','max:255', Rule::unique('primjerak', 'inventarniBroj')->ignore($primjerak->id)],
            'knjiga_id' => ['required']
        ]);

        $primjerak->update($podaci);

        return redirect()->route('knjige.show', $podaci['knjiga_id']);
        
    }

    public function destroy(Primjerak $primjerak): RedirectResponse
    {#$primjerak->posudba()->whereNull('datumPovrata')->exists()
        if($primjerak->posudba()->exists())#$)onda ne možemo obrisati primjerke koji su ikada imali posudbu
            {
                return redirect()->route('knjige.show', $primjerak->knjiga_id);
                #return back()->with('greska','Primjerak je trenutno posuđen!');
            }
        $primjerak->delete();
        return redirect()->route('knjige.show', $primjerak->knjiga_id)->with('obrisan','Primjerak je uspješno obrisan');
    }

}

<?php

namespace App\Http\Controllers;

use App\Models\Clan;
use App\Models\Primjerak;
use Illuminate\View\View;

class StatistikaController extends Controller
{
    public function index(): View
    {
        $brojPrimjeraka = Primjerak::count();#da se prebroje primjerci
        $brojClanova = Clan::count();#ne koristi se get jer count sam u sebi executa upit, where() i to nizanje upita trebaju imati get() (kada tražimo kolekciju, čupanje podataka iz baze), vraćanje broja ili sume, nekog broja, ne treba get()

        return view('statistika', [
            'brojPrimjeraka' => $brojPrimjeraka,
            'brojClanova' => $brojClanova
        ]);
    }
}

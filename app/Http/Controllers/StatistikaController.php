<?php

namespace App\Http\Controllers;

use App\Models\Primjerak;
use App\Models\Clan;
use Illuminate\View\View;

class StatistikaController extends Controller
{
    //sustav mora omogućiti prikaz broja primjeraka knjiga i broja članova
    public function index():View
    {
        $brojPrimjeraka=Primjerak::count();
        $brojClanova=Clan::count();

        return view('statistika', [
            'brojPrimjeraka'=>$brojPrimjeraka,
            'brojClanova'=>$brojClanova
        ]);
    }
}

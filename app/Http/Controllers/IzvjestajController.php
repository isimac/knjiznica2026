<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class IzvjestajController extends Controller
{
    public function innerJoin()
    {
        $podaci=DB::table('clan')
                ->join('posudba', 'clan.id', '=', 'posudba.clan_id')
                ->select('clan.ime', 'clan.prezime', 'posudba.datumPosudbe')
                ->get();

            return view('izvjestaji.inner', ['podaci'=>$podaci]);
    }

    public function leftJoin()
    {
        $podaci=DB::table('clan')
                ->leftjoin('posudba', 'clan.id', '=', 'posudba.clan_id')
                ->select('clan.ime', 'clan.prezime', 'posudba.datumPosudbe')
                ->get();

            return view('izvjestaji.left', ['podaci'=>$podaci]);
    }

    public function crossJoin()
    {
        $podaci=DB::table('clan')
                ->crossjoin('knjiga')
                ->select('clan.ime', 'clan.prezime', 'knjiga.naslov')
                ->get();

            return view('izvjestaji.cross', ['podaci'=>$podaci]);
    }
}

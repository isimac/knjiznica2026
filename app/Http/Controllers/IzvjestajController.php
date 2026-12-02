<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class IzvjestajController extends Controller
{
    public function innerJoin(): View
    {
        $podaci = DB::table('clan')#u sql FROM clan
                ->join('posudba', 'clan.id', '=', 'posudba.clan_id')#join posudba, where clan.id = posudba.clan_id
                ->select('clan.ime', 'clan.prezime', 'posudba.datumPosudbe')#SELECT clan.ime, clan.prezime, posudba.datumPosudbe
                ->get();

        return view('izvjestaji.inner', ['podaci' => $podaci]);

    }

    public function leftJoin(): View
    {
        $podaci = DB::table('clan')
                ->leftjoin('posudba', 'clan.id', '=', 'posudba.clan_id')
                ->select('clan.ime', 'clan.prezime', 'posudba.datumPosudbe')
                ->get();

        return view('izvjestaji.left', ['podaci' => $podaci]);
    }

    public function crossJoin(): View
    {
        $podaci = DB::table('clan')
                ->crossjoin('knjiga')
                ->select('clan.ime', 'clan.prezime', 'knjiga.naslov')
                ->get();

        return view('izvjestaji.cross', ['podaci' => $podaci]);
    }
}

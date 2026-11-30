<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knjiznica - povijest posudbi</title>
</head>
<body>
    
    <br>
    <a href="{{route('posudbe.index')}}">Idi na aktivne posudbe</a>
    <br>
    <br>
    @if(session('uspjeh')) {{session('uspjeh')}}
    @endif
    <br>
    @if(session('greska')) {{session('greska')}}
    @endif
    <br>
    <br>

    <h3>Povijest posudbi</h3>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Clan</th>
            <th>Knjiga</th>
            <th>Inventarni broj</th>
            <th>Datum posudbe</th>
            <th>Datum povrata</th>
            <th>Zakasnina</th>
        </tr>
    
    @forelse($posudbe as $posudba)
        <tr>
            <td>{{$posudba->id}}</td>
            <td>{{$posudba->clan->ime}} {{$posudba->clan->prezime}}</td>
            <td>{{$posudba->primjerak->knjiga->naslov}}</td>
            <td>{{$posudba->primjerak->inventarniBroj}}</td>
            <td>{{$posudba->datumPosudbe->format('d.m.Y')}}</td>
            <td>{{$posudba->datumPovrata?->format('d.m.Y') ?? 'Knjiga jos nije vracena'}}</td>
            <td>{{number_format($posudba->iznosZakasnine(),2,',','.')}} € </td>
        </tr>
    
    @empty
        <tr>
            <td colspan="7">Trenutno nema aktivnih posudbi<td>
        </tr>
    @endforelse
    </table>

</body>
</html>
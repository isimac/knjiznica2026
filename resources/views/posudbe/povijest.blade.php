<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Povijest posudbi</title>
</head>
<body>
    
        <h1>Povijest posudbi</h1>
        <a href="{{route('posudbe.index')}}">Prikaz aktivnih posudbi</a>

        @if(session('uspjeh'))
        {{session('uspjeh')}}
    @endif

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Član</th>
                <th>Knjiga</th>
                <th>Inventarni broj</th>
                <th>Datum posudbe</th>
                <th>Datum povrata</th> 
                <th>Zakasnina</th>   
            </tr>
        <tbody>
            @forelse ($posudbe as $posudba)
            <tr>
                <td>{{$posudba->id}}</td>
                <td>{{$posudba->clan->ime}}
                    {{$posudba->clan->prezime}}
                </td>
                <td>{{$posudba->primjerak->knjiga->naslov}}</td>
                <td>{{$posudba->primjerak->inventarniBroj}}</td>
                <td>{{$posudba->datumPosudbe->format('d.m.Y.')}}</td>
                <td>{{$posudba->datumPovrata?->format('d.m.Y.') ?? 'Knjiga nije vraćena'}}</td>
                <td>
                    {{number_format($posudba->iznosZakasnine(),2, ',','.')}} €
                </td>
                
            </tr>
            @empty
            <tr>
                <td colspan="7">Nema posudbi.</td>
            </tr>
            @endforelse
        </tbody>    
    </table>

</body>
</html>
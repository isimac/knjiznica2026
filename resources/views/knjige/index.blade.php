<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knjižnica - popis knjiga</title>
    <style>
        td
        {
            text-align:center;
            background-color:aqua;
        }
    </style>
</head>
<body>
    <h1>Informacijski sustav knjižnice</h1>
    <a href="{{route('clanovi.create')}}">Upravljanje clanovima</a>
    <br>
    <a href="{{route('posudbe.index')}}">Upravljanje posudbama</a>
    <br>
    <a href="{{route('primjerci.index')}}">Prikaz po primjercima</a>
    <br>
    <a href="{{route('knjige.create')}}">Dodaj novu knjigu</a>
    <br>
    @if(session('uspjeh'))
        {{session('uspjeh')}}
    @endif

    @if(session('greska'))
        {{session('greska')}}
    @endif

    <h3><strong>Pretrazi</strong></h3>
    <form method="get" action="{{route('knjige.index')}}">
        <input type="text" name="pretraga" value="{{request('pretraga')}}" placeholder="Unesite naslov, autora ili ISBN broj"></input>
        <button type="submit">Pretrazi</button>
    </form>
    <a href="{{route('knjige.index')}}">Reset filtera</a>

    <h3><strong>Popis knjiga</strong></h3>

    @if($knjige->isEmpty())
        <p>U knjižnici nema knjiga</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Naslov</th>
                    <th>Autor</th>
                    <th>ISBN</th>
                    <th>Godina izdanja</th>
                    <th>Broj primjeraka</th>
                    <th>Akcije</th>
                </tr>   
            </thead>  
            
            <tbody>
                @foreach($knjige as $knjiga)
                    <tr>
                        <td>{{$knjiga->id}}</td>
                        <td><a href="{{route('knjige.show', $knjiga)}}">{{$knjiga->naslov}}</a></td>
                        <td>{{$knjiga->autor}}</td>
                        <td>{{$knjiga->isbn ?? 'nema podatka'}}</td>
                        <td>{{$knjiga->godinaIzdanja}}</td>
                        <td>{{$knjiga->primjerak_count}}</td>
                        <td><a href="{{route('knjige.edit', $knjiga)}}">Uredi
                            <form action="{{route('knjige.destroy', $knjiga)}}" method="POST" onsubmit="return confirm('Želite li obrisati knjigu?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Obriši</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
            </tbody>
        </table>
        @endif
    
</body>
</html>
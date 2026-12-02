<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cross join</title>
</head>
<body>
    <h1>Cross Join</h1>
    <table border="1">
        <tr>
            <th>Ime</th>
            <th>Prezime</th>
            <th>Naslov knjige</th>
        </tr>
        @foreach($podaci as $podatak)
        <tr>
            <td>{{$podatak->ime}}</td>
            <td>{{$podatak->prezime}}</td>
            <td>{{$podatak->naslov}}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
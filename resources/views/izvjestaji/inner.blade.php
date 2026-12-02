<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inner join</title>
</head>
<body>
    <h1>Inner Join</h1>
    <table border="1">
        <tr>
            <th>Ime</th>
            <th>Prezime</th>
            <th>Datum posudbe</th>
        </tr>
        @foreach($podaci as $podatak)
        <tr>
            <td>{{$podatak->ime}}</td>
            <td>{{$podatak->prezime}}</td>
            <td>{{$podatak->datumPosudbe}}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
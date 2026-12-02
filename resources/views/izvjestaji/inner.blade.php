<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INNER JOIN</title>
</head>
<body>

    <h1>INNER JOIN</h1>
    <table border="1">
        <tr>
            <th>Ime</th>
            <th>Prezime</th>
            <th>Datum posudbe</th>
        </tr>
        @foreach ($podaci as $p)
            <tr>    
                <td>{{$p->ime}}</td>
                <td>{{$p->prezime}}</td>
                <td>{{$p->datumPosudbe}}</td>
            </tr>
        @endforeach
    </table>

</body>
</html>
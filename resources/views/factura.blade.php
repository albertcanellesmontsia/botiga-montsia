<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <title>Factura · {{ $botiga }}</title>
</head>
<body>
    <h1>{{ $botiga }}</h1>
    <table>
        <tr><th>Preu</th><th>Quantitat</th></tr>
        @foreach ($productes as $producte)
            <tr><td>{{ $producte['preu'] }} €</td><td>{{ $producte['quantitat'] }}</td></tr>
        @endforeach
    </table>
    <p>Total (IVA inclòs): {{ $total }} €</p>
</body>
</html>

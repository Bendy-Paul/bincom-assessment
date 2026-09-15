<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    foreach ($pollingUnits as $pollingUnit)
        <h2>{{ $pollingUnit->polling_unit_name }}</h2>
        <p>LGA: {{ $pollingUnit->lga->lga_name }}</p>
        <p>Ward: {{ $pollingUnit->ward->ward_name }}</p>
        <ul>
            @foreach ($pollingUnit->results as $result)
                <li>{{ $result->party_abbreviation }}: {{ $result->party_score }}</li>
            @endforeach
        </ul>
</body>
</html>
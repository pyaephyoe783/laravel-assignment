<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Country</title>
</head>
<body>
    <h1>Countries List</h1>
    <div>
        @foreach ($countries as $country => $city)

        @foreach ($city as $cityname => $details)

               <p>{{ $country }} in {{ $cityname }} is {{ $details['population'] }} population and area is {{ $details['area'] }} km </p>
        @endforeach

        @endforeach
    </div>
</body>
</html>

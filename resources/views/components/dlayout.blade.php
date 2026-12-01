@props(['title' => 'CleanSea'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donatiepagina
    </title>
    @vite(['resources/css/donate.css', 'resources/js/donate.js'])
</head>

<body>
    @include('layouts.header')
    {{ $slot }}
</body>
</html>
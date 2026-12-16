<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'CleanSea' }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo-without-name-blue.png') }}">

{{-- Fira Sans for text and Fira Mono for titles, as in the style guide. --}}
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=fira-mono:700|fira-sans:400,500,600,700&display=swap" rel="stylesheet">

@vite(['resources/css/app.css', 'resources/js/app.js'])

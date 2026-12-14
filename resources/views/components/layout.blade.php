@props([
    'title' => 'CleanSea',
])

<!doctype html>
<html lang="en">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-screen">
    <a href="#main-content" class="btn-primary sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60]">
        Skip to content
    </a>

    @include('partials.navbar')
    @include('partials.auth-modal')

    <main id="main-content" tabindex="-1" class="focus:outline-none">
        {{ $slot }}
    </main>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CleanSea') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-[#f4f4f6] font-sans text-[#003755] antialiased">
        @include('partials.navbar')

        <main class="flex flex-1 items-start justify-center px-4 py-12 sm:py-16">
            <section class="w-full max-w-md">
                @if (request()->routeIs('login', 'register'))
                    <nav aria-label="Authentication" class="relative z-10 flex gap-1">
                        <a
                            href="{{ route('login') }}"
                            @class([
                                'w-32 rounded-t-lg border-2 border-b-0 border-black px-4 py-2 text-center font-mono text-base text-white',
                                'bg-[#003755]' => request()->routeIs('login'),
                                'bg-[#00506f]' => ! request()->routeIs('login'),
                            ])
                            @if (request()->routeIs('login')) aria-current="page" @endif
                        >
                            Login
                        </a>
                        <a
                            href="{{ route('register') }}"
                            @class([
                                'w-32 rounded-t-lg border-2 border-b-0 border-black px-4 py-2 text-center font-mono text-base text-white',
                                'bg-[#003755]' => request()->routeIs('register'),
                                'bg-[#00506f]' => ! request()->routeIs('register'),
                            ])
                            @if (request()->routeIs('register')) aria-current="page" @endif
                        >
                            Register
                        </a>
                    </nav>
                @endif

                <div @class([
                    'relative rounded-xl border-2 border-black bg-[#003755] p-6 text-white sm:p-8',
                    '-mt-0.5 rounded-tl-none' => request()->routeIs('login', 'register'),
                ])>
                    {{ $slot }}
                </div>
            </section>
        </main>
    </body>
</html>

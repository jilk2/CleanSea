@props(['title' => 'Admin | CleanSea'])

@php
    $adminLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'activeRoutes' => 'admin.dashboard'],
        ['label' => 'Articles', 'route' => 'admin.articles.index', 'activeRoutes' => 'admin.articles.*'],
        ['label' => 'FAQ articles', 'route' => 'admin.faqs.index', 'activeRoutes' => 'admin.faqs.*'],
        ['label' => 'Projects', 'route' => 'admin.projects.index', 'activeRoutes' => 'admin.projects.*'],
        ['label' => 'Fishdex', 'route' => 'admin.fish.index', 'activeRoutes' => 'admin.fish.*'],
        ['label' => 'Quotes', 'route' => 'admin.quotes.index', 'activeRoutes' => 'admin.quotes.*'],
        ['label' => 'Support tickets', 'route' => 'admin.tickets.index', 'activeRoutes' => 'admin.tickets.*'],
    ];
    $linkClasses = 'block rounded px-3 py-2.5 text-base text-ink transition-colors hover:bg-ocean hover:text-mist';
    $activeLinkClasses = 'bg-ocean font-semibold text-mist';
@endphp

{{-- Shell of the admin pages: a sidebar with every admin section on the left, the page itself on the right. --}}
<x-layout :title="$title">
    <div class="page">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 md:flex-row md:items-start">
            <aside class="card w-full shrink-0 p-4 sm:p-4 md:sticky md:top-24 md:w-64">
                <h2 class="mx-3 border-b-[3px] border-ink pb-1 font-mono text-lg font-bold">
                    Admin
                </h2>

                <nav class="mt-3 grid gap-1" aria-label="Admin">
                    @foreach ($adminLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           @class([$linkClasses, $activeLinkClasses => request()->routeIs($link['activeRoutes'])])
                           @if (request()->routeIs($link['activeRoutes'])) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="mt-4 border-t border-ocean/15 pt-4">
                    <a href="{{ route('account') }}" class="btn-outline btn-sm w-full">
                        My profile
                    </a>
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col gap-6">
                @if (session('status'))
                    <p class="alert-status" role="status">{{ session('status') }}</p>
                @endif

                {{ $slot }}
            </div>
        </div>
    </div>
</x-layout>

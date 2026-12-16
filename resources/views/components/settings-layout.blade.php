@props(['title' => 'Settings'])

@php
    $settingsLinks = [
        ['label' => 'Account settings', 'route' => 'profile.edit'],
        ['label' => 'Privacy settings', 'route' => 'settings.privacy'],
    ];
    $billingLinks = [
        ['label' => 'Manage donations', 'route' => 'account.donations.monthly'],
        ['label' => 'Donation history', 'route' => 'account.donations.history'],
    ];
    $linkClasses = 'block rounded px-3 py-2.5 text-base text-ink transition-colors hover:bg-ocean hover:text-mist';
    $activeLinkClasses = 'bg-ocean font-semibold text-mist';
@endphp

{{-- Shell of the settings pages: a sidebar with every settings page on the left, the page itself on the right. --}}
<x-layout :title="$title">
    <div class="page">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 md:flex-row md:items-start">
            <aside class="card w-full shrink-0 p-4 sm:p-4 md:sticky md:top-24 md:w-64">
                <h2 class="mx-3 border-b-[3px] border-ink pb-1 font-mono text-lg font-bold">
                    Settings
                </h2>

                <nav class="mt-3 grid gap-1" aria-label="Settings">
                    @foreach ($settingsLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           @class([$linkClasses, $activeLinkClasses => request()->routeIs($link['route'])])
                           @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    <p class="mt-3 border-t border-ocean/15 px-3 pt-3 text-base font-bold text-ink">
                        Billing &amp; Donations
                    </p>
                    @foreach ($billingLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           @class([$linkClasses, 'pl-6', $activeLinkClasses => request()->routeIs($link['route'])])
                           @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="min-w-0 flex-1">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-layout>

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
    $linkClasses = 'block rounded-sm px-3 py-2 text-sm text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-cyan-600';
    $activeLinkClasses = 'bg-[#003b55] font-semibold text-white';
@endphp

{{-- Shell of the settings pages: a sidebar with every settings page on the left, the page itself on the right. --}}
<x-layout :title="$title">
    <div class="min-h-[calc(100vh-4rem)] bg-[#F4F4F6] px-4 py-8 sm:px-6 lg:py-12">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-6 md:flex-row md:items-start">
            <aside class="w-full shrink-0 rounded-sm border border-slate-300/80 bg-white p-4 shadow-xl md:sticky md:top-24 md:w-64">
                <p class="px-3 font-mono text-xs font-semibold uppercase tracking-[0.2em] text-[#087d98]">
                    Settings
                </p>

                <nav class="mt-3 grid gap-1" aria-label="Settings">
                    @foreach ($settingsLinks as $link)
                        <a href="{{ route($link['route']) }}"
                           @class([$linkClasses, $activeLinkClasses => request()->routeIs($link['route'])])
                           @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    <p class="mt-3 border-t border-slate-200 px-3 pt-3 text-sm font-semibold text-[#003b55]">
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

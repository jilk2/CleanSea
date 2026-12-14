@props(['title' => 'Donate | CleanSea'])

{{-- The donation pages share the site layout, so every page has the same navigation, fonts and colours. --}}
<x-layout :title="$title">
    {{ $slot }}
</x-layout>

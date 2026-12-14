<x-app-layout>
    <x-slot name="header">
        <h1 class="page-title">
            {{ __('Dashboard') }}
        </h1>
    </x-slot>

    <div class="card">
        {{ __("You're logged in!") }}
    </div>
</x-app-layout>

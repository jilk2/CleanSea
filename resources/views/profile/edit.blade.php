<x-settings-layout title="Account settings | CleanSea">
    <div class="flex w-full flex-col gap-6">
        <h1 class="page-title">
            Account settings
        </h1>

        <div class="card">
            @include('partials.update-profile-information-form')
        </div>

        <div class="card">
            @include('partials.update-password-form')
        </div>

        <div class="card border-red-700">
            @include('partials.delete-user-form')
        </div>
    </div>
</x-settings-layout>

<x-settings-layout title="Account settings">
    <div class="flex w-full flex-col gap-6">
        <h1 class="font-mono text-2xl font-bold text-[#003b55] sm:text-3xl">
            Account settings
        </h1>

        <div class="rounded-sm border border-slate-300/80 bg-[#f7f7f8] p-5 shadow-xl sm:p-8">
            @include('partials.update-profile-information-form')
        </div>

        <div class="rounded-sm border border-slate-300/80 bg-[#f7f7f8] p-5 shadow-xl sm:p-8">
            @include('partials.update-password-form')
        </div>

        <div class="rounded-sm border border-red-300 bg-[#f7f7f8] p-5 shadow-xl sm:p-8">
            @include('partials.delete-user-form')
        </div>
    </div>
</x-settings-layout>

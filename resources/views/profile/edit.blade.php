<x-layout>
    <div class="min-h-[calc(100vh-4rem)] bg-[#F4F4F6] px-4 py-8 sm:px-6 lg:py-12">
        <div class="mx-auto flex w-full max-w-2xl flex-col gap-6">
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
    </div>
</x-layout>

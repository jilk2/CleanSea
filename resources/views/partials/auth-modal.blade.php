@guest
    @php
        // Opened by the server after visiting /login or /register, or reopened after a failed login or registration.
        $openAuthTab = session('open_auth_modal') ?? old('auth_form');
    @endphp

    <x-modal name="auth" :show="$openAuthTab !== null" maxWidth="lg" focusable>
        <div class="flex flex-col items-center bg-[#f7f7f8] p-5 sm:p-8">
            <div class="mb-6 flex w-full items-start justify-between gap-4">
                <div>
                    <h2 class="font-mono text-xl font-bold text-[#003b55]">Welcome to CleanSea</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-700">
                        Log in or create an account. You will continue where you left off.
                    </p>
                </div>
                <button class="shrink-0 rounded-sm p-1 text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-cyan-600" type="button" x-on:click="$dispatch('close')" aria-label="Close">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </button>
            </div>

            <x-auth-card :active="$openAuthTab === 'register' ? 'register' : 'login'" />
        </div>
    </x-modal>
@endguest

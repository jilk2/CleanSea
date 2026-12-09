@guest
    @php
        // Opened by the server after visiting /login or /register, or reopened after a failed login or registration.
        $openAuthTab = session('open_auth_modal') ?? old('auth_form');
    @endphp

    <x-modal name="auth" :show="$openAuthTab !== null" maxWidth="md" bare centered focusable>
        <x-auth-card :active="$openAuthTab === 'register' ? 'register' : 'login'">
            <div class="mb-6 flex w-full items-start justify-between gap-4">
                <div>
                    <h2 class="font-mono text-xl font-bold text-white">Welcome to CleanSea</h2>
                    <p class="mt-2 text-sm leading-6 text-cyan-100">
                        Log in or create an account. You will continue where you left off.
                    </p>
                </div>
                <button class="shrink-0 rounded-sm p-1 text-white transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-cyan-400" type="button" x-on:click="$dispatch('close')" aria-label="Close">
                    <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                    </svg>
                </button>
            </div>
        </x-auth-card>
    </x-modal>
@endguest

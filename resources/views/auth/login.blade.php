<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-sm" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" class="sr-only" :value="__('Email')" />
            <x-text-input id="email" class="block h-12 w-full rounded-none border-0 bg-[#f4f4f6] px-4 text-base text-slate-900 shadow-none placeholder:text-slate-600 focus:ring-2 focus:ring-[#00c7d9]" type="email" name="email" :value="old('email')" placeholder="Email:" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" class="sr-only" :value="__('Password')" />
            <x-text-input id="password" class="block h-12 w-full rounded-none border-0 bg-[#f4f4f6] px-4 text-base text-slate-900 shadow-none placeholder:text-slate-600 focus:ring-2 focus:ring-[#00c7d9]"
                            type="password"
                            name="password"
                            placeholder="Password:"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
        </div>

        <!-- Remember Me -->
        <div>
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="h-5 w-5 rounded-sm border-0 bg-[#f4f4f6] text-[#00c7d9] focus:ring-2 focus:ring-[#00c7d9]" name="remember">
                <span class="ms-2 text-sm text-white">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="space-y-3">
            <button type="submit" class="h-11 w-full rounded bg-[#00c7d9] px-4 font-mono text-base font-normal text-[#003755] transition hover:bg-[#00b3c5] focus:outline-none focus:ring-2 focus:ring-[#00c7d9] focus:ring-offset-2 focus:ring-offset-[#003755]">
                {{ __('Login') }}
            </button>
            @if (Route::has('password.request'))
                <a class="block text-center text-sm text-white underline underline-offset-2 hover:text-[#00c7d9]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>
    </form>
</x-guest-layout>

<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" class="sr-only" :value="__('First name')" />
            <x-text-input id="name" class="block h-12 w-full rounded-none border-0 bg-[#f4f4f6] px-4 text-base text-slate-900 shadow-none placeholder:text-slate-600 focus:ring-2 focus:ring-[#00c7d9]" type="text" name="name" :value="old('name')" placeholder="First name:" required autofocus autocomplete="given-name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm" />
        </div>

        <!-- Last Name -->
        <div>
            <x-input-label for="last_name" class="sr-only" :value="__('Last name')" />
            <x-text-input id="last_name" class="block h-12 w-full rounded-none border-0 bg-[#f4f4f6] px-4 text-base text-slate-900 shadow-none placeholder:text-slate-600 focus:ring-2 focus:ring-[#00c7d9]" type="text" name="last_name" :value="old('last_name')" placeholder="Last name:" required autocomplete="family-name" />
            <x-input-error :messages="$errors->get('last_name')" class="mt-2 text-sm" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" class="sr-only" :value="__('Email')" />
            <x-text-input id="email" class="block h-12 w-full rounded-none border-0 bg-[#f4f4f6] px-4 text-base text-slate-900 shadow-none placeholder:text-slate-600 focus:ring-2 focus:ring-[#00c7d9]" type="email" name="email" :value="old('email')" placeholder="Email:" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" class="sr-only" :value="__('Password')" />
            <x-text-input id="password" class="block h-12 w-full rounded-none border-0 bg-[#f4f4f6] px-4 text-base text-slate-900 shadow-none placeholder:text-slate-600 focus:ring-2 focus:ring-[#00c7d9]"
                          type="password"
                          name="password"
                          placeholder="Password:"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" class="sr-only" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block h-12 w-full rounded-none border-0 bg-[#f4f4f6] px-4 text-base text-slate-900 shadow-none placeholder:text-slate-600 focus:ring-2 focus:ring-[#00c7d9]"
                          type="password"
                          name="password_confirmation"
                          placeholder="Confirm password:"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm" />
        </div>

        <div>
            <label for="newsletter" class="inline-flex cursor-pointer items-center gap-3 text-sm text-white">
                <input id="newsletter" type="checkbox" name="newsletter" value="1" @checked(old('newsletter')) class="h-5 w-5 rounded-sm border-0 bg-[#f4f4f6] text-[#00c7d9] focus:ring-2 focus:ring-[#00c7d9]">
                <span>{{ __('I want to sign up for the newsletter') }}</span>
            </label>
            <x-input-error :messages="$errors->get('newsletter')" class="mt-2 text-sm" />
        </div>

        <button type="submit" class="h-11 w-full rounded bg-[#00c7d9] px-4 font-mono text-base font-normal text-[#003755] transition hover:bg-[#00b3c5] focus:outline-none focus:ring-2 focus:ring-[#00c7d9] focus:ring-offset-2 focus:ring-offset-[#003755]">
            {{ __('Register') }}
        </button>
    </form>
</x-guest-layout>

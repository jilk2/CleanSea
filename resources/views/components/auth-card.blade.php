@props(['active' => 'login'])

@php
    // After a failed submit, reopen the tab of the form that was submitted.
    $initialTab = old('auth_form', $active) === 'register' ? 'register' : 'login';
    $submittedForm = old('auth_form');
    $returnTo = old('return_to', session('auth_return_to', url()->full()));
    $fieldClasses = 'flex min-h-12 items-center gap-2 rounded-sm bg-[#f3f3f5] px-3 text-sm font-medium text-slate-900 focus-within:ring-2 focus-within:ring-cyan-400';
    $inputClasses = 'w-full min-w-0 border-0 bg-transparent p-0 text-sm font-normal text-slate-900 focus:outline-none focus:ring-0';
    $tabClasses = 'rounded-t-md border-2 border-b-0 border-[#001f2e] px-5 pb-1 pt-1.5 font-mono text-sm text-white transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-400';
@endphp

<div {{ $attributes->merge(['class' => 'w-full max-w-md']) }} x-data="{ tab: @js($initialTab) }" x-on:auth-tab.window="tab = $event.detail">
    <div class="flex gap-1 pl-3" role="tablist" aria-label="{{ __('Login or register') }}">
        <button
            id="auth-tab-login"
            type="button"
            role="tab"
            aria-controls="auth-panel-login"
            aria-selected="{{ $initialTab === 'login' ? 'true' : 'false' }}"
            :aria-selected="(tab === 'login').toString()"
            @click="tab = 'login'"
            @class([$tabClasses, 'bg-[#003b55]' => $initialTab === 'login', 'bg-[#003b55]/70' => $initialTab !== 'login'])
            :class="tab === 'login' ? 'bg-[#003b55]' : 'bg-[#003b55]/70'"
        >
            {{ __('Login') }}
        </button>
        <button
            id="auth-tab-register"
            type="button"
            role="tab"
            aria-controls="auth-panel-register"
            aria-selected="{{ $initialTab === 'register' ? 'true' : 'false' }}"
            :aria-selected="(tab === 'register').toString()"
            @click="tab = 'register'"
            @class([$tabClasses, 'bg-[#003b55]' => $initialTab === 'register', 'bg-[#003b55]/70' => $initialTab !== 'register'])
            :class="tab === 'register' ? 'bg-[#003b55]' : 'bg-[#003b55]/70'"
        >
            {{ __('Register') }}
        </button>
    </div>

    <div class="rounded-md border-2 border-[#001f2e] bg-[#003b55] p-4 shadow-xl sm:p-5">
        @if (session('status'))
            <p class="mb-4 rounded-sm bg-cyan-50 px-3 py-2 text-sm text-[#003b55]">{{ session('status') }}</p>
        @endif

        <form
            id="auth-panel-login"
            role="tabpanel"
            aria-labelledby="auth-tab-login"
            method="POST"
            action="{{ route('login') }}"
            class="grid gap-4"
            x-show="tab === 'login'"
            @style(['display: none' => $initialTab !== 'login'])
        >
            @csrf
            <input type="hidden" name="auth_form" value="login">
            <input type="hidden" name="return_to" value="{{ $returnTo }}" data-auth-return-to>

            <div>
                <label class="{{ $fieldClasses }}" for="login-email">
                    <span class="shrink-0">{{ __('Email') }}:</span>
                    <input class="{{ $inputClasses }}" id="login-email" type="email" name="email" value="{{ $submittedForm === 'login' ? old('email') : '' }}" required autocomplete="username">
                </label>
                @if ($submittedForm !== 'register')
                    <x-input-error :messages="$errors->get('email')" class="mt-1 !text-red-200" />
                @endif
            </div>

            <div>
                <label class="{{ $fieldClasses }}" for="login-password">
                    <span class="shrink-0">{{ __('Password') }}:</span>
                    <input class="{{ $inputClasses }}" id="login-password" type="password" name="password" required autocomplete="current-password">
                </label>
                @if ($submittedForm !== 'register')
                    <x-input-error :messages="$errors->get('password')" class="mt-1 !text-red-200" />
                @endif
            </div>

            <button class="mt-2 min-h-11 w-full rounded-sm bg-[#00c8e0] px-4 font-mono text-base text-[#003b55] transition hover:bg-cyan-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-200" type="submit">
                {{ __('Login') }}
            </button>

            @if (Route::has('password.request'))
                <a class="justify-self-center text-xs text-cyan-100 underline hover:text-white" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </form>

        <form
            id="auth-panel-register"
            role="tabpanel"
            aria-labelledby="auth-tab-register"
            method="POST"
            action="{{ route('register') }}"
            class="grid gap-4"
            x-show="tab === 'register'"
            @style(['display: none' => $initialTab !== 'register'])
        >
            @csrf
            <input type="hidden" name="auth_form" value="register">
            <input type="hidden" name="return_to" value="{{ $returnTo }}" data-auth-return-to>

            <div>
                <label class="{{ $fieldClasses }}" for="register-email">
                    <span class="shrink-0">{{ __('Email') }}:</span>
                    <input class="{{ $inputClasses }}" id="register-email" type="email" name="email" value="{{ $submittedForm === 'register' ? old('email') : '' }}" required autocomplete="username">
                </label>
                @if ($submittedForm === 'register')
                    <x-input-error :messages="$errors->get('email')" class="mt-1 !text-red-200" />
                @endif
            </div>

            <div>
                <label class="{{ $fieldClasses }}" for="register-name">
                    <span class="shrink-0">{{ __('Name') }}:</span>
                    <input class="{{ $inputClasses }}" id="register-name" type="text" name="name" value="{{ $submittedForm === 'register' ? old('name') : '' }}" required autocomplete="given-name">
                </label>
                <x-input-error :messages="$errors->get('name')" class="mt-1 !text-red-200" />
            </div>

            <div>
                <label class="{{ $fieldClasses }}" for="register-surname">
                    <span class="shrink-0">{{ __('Surname') }}:</span>
                    <input class="{{ $inputClasses }}" id="register-surname" type="text" name="surname" value="{{ $submittedForm === 'register' ? old('surname') : '' }}" required autocomplete="family-name">
                </label>
                <x-input-error :messages="$errors->get('surname')" class="mt-1 !text-red-200" />
            </div>

            <div>
                <label class="{{ $fieldClasses }}" for="register-password">
                    <span class="shrink-0">{{ __('Password') }}:</span>
                    <input class="{{ $inputClasses }}" id="register-password" type="password" name="password" required autocomplete="new-password">
                </label>
                @if ($submittedForm === 'register')
                    <x-input-error :messages="$errors->get('password')" class="mt-1 !text-red-200" />
                @endif
            </div>

            <div>
                <label class="{{ $fieldClasses }}" for="register-password-confirmation">
                    <span class="shrink-0">{{ __('Confirm password') }}:</span>
                    <input class="{{ $inputClasses }}" id="register-password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                </label>
            </div>

            <button class="mt-2 min-h-11 w-full rounded-sm bg-[#00c8e0] px-4 font-mono text-base text-[#003b55] transition hover:bg-cyan-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-200" type="submit">
                {{ __('Register') }}
            </button>
        </form>
    </div>
</div>

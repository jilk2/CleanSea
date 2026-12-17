@props(['active' => 'login'])

@php
    // After a failed submit, reopen the tab of the form that was submitted.
    $initialTab = old('auth_form', $active) === 'register' ? 'register' : 'login';
    $submittedForm = old('auth_form');
    $returnTo = old('return_to', session('auth_return_to', url()->full()));
    $fieldClasses = 'grid min-h-12 grid-cols-[7.5rem_minmax(0,1fr)] items-center gap-2 rounded bg-mist px-3 text-sm font-semibold text-ink sm:grid-cols-[9.5rem_minmax(0,1fr)]';
    $inputClasses = 'w-full min-w-0 rounded border border-ocean bg-white px-2 py-1.5 text-base font-normal text-ink focus:border-ocean focus:outline-none focus:ring-2 focus:ring-ocean';
    $tabClasses = 'relative rounded-t border-2 border-ocean-dark bg-ocean-dark px-5 pb-1.5 pt-2 font-mono text-base font-bold text-mist transition-colors hover:bg-ocean aria-selected:z-20 aria-selected:border-b-0 aria-selected:bg-ocean aria-selected:pb-[calc(0.375rem+2px)]';
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }} x-data="{ tab: @js($initialTab) }" x-on:auth-tab.window="tab = $event.detail">
    {{-- The arrow keys move between the tabs, as in every tab list (WAI-ARIA tabs pattern). --}}
    <div class="on-dark relative z-10 -mb-0.5 flex gap-1 pl-3" role="tablist" aria-label="{{ __('Login or register') }}"
         x-on:keydown.arrow-right.prevent="tab = tab === 'login' ? 'register' : 'login'; $nextTick(() => $el.querySelector('[aria-selected=true]').focus())"
         x-on:keydown.arrow-left.prevent="tab = tab === 'login' ? 'register' : 'login'; $nextTick(() => $el.querySelector('[aria-selected=true]').focus())">
        <button
            id="auth-tab-login"
            type="button"
            role="tab"
            aria-controls="auth-panel-login"
            aria-selected="{{ $initialTab === 'login' ? 'true' : 'false' }}"
            :aria-selected="(tab === 'login').toString()"
            tabindex="{{ $initialTab === 'login' ? '0' : '-1' }}"
            :tabindex="tab === 'login' ? 0 : -1"
            @click="tab = 'login'"
            class="{{ $tabClasses }}"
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
            tabindex="{{ $initialTab === 'register' ? '0' : '-1' }}"
            :tabindex="tab === 'register' ? 0 : -1"
            @click="tab = 'register'"
            class="{{ $tabClasses }}"
        >
            {{ __('Register') }}
        </button>
    </div>

    <div class="on-dark rounded border-2 border-ocean-dark bg-ocean p-4 shadow-xl sm:p-5">
        {{ $slot }}

        @if (session('status'))
            <p class="alert-status mb-4" role="status">{{ session('status') }}</p>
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

            <button class="btn-light mt-2 w-full" type="submit">
                {{ __('Login') }}
            </button>

            @if (Route::has('password.request'))
                <a class="justify-self-center text-sm text-mist underline underline-offset-4 hover:text-white" href="{{ route('password.request') }}">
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

            <label class="flex cursor-pointer items-start gap-3 text-base text-mist" for="register-newsletter">
                <input class="mt-0.5 h-5 w-5 shrink-0 rounded border-mist text-aqua focus:ring-aqua focus:ring-offset-ocean" id="register-newsletter" type="checkbox" name="newsletter" value="1" @checked($submittedForm === 'register' && old('newsletter'))>
                <span>{{ __('Sign me up for the newsletter with this email address and unlock your second fish') }}</span>
            </label>

            <button class="btn-light mt-2 w-full" type="submit">
                {{ __('Register') }}
            </button>
        </form>

        <aside class="mt-6 flex items-center gap-4 rounded bg-aqua p-4 text-ink shadow-md shadow-aqua/30" aria-labelledby="auth-fishdex-heading">
            <div class="flex shrink-0 -space-x-3" aria-hidden="true">
                @foreach (['02_clownvis', '03_blauwe_tang', '12_gele_tang'] as $fishImage)
                    <img src="{{ asset('images/fishdex/'.$fishImage.'.gif') }}" alt="" data-still
                         class="h-12 w-12 rounded-full border-2 border-aqua bg-white object-contain p-1">
                @endforeach
            </div>
            <div>
                <h3 class="font-mono text-lg font-bold leading-tight" id="auth-fishdex-heading">
                    {{ __('Start your Fishdex') }}
                </h3>
                <p class="mt-1 text-sm leading-6">
                    {{ __('Collect fish while you help clean the ocean. Your first fish joins your Fishdex when you make an account, and your support unlock more.') }}
                </p>
            </div>
        </aside>
    </div>
</div>

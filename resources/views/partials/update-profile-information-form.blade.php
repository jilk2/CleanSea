<section>
    <header>
        <h2 class="section-title text-xl">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-3 text-base">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label class="form-label" for="name">
                {{ __('Name') }}
                <input class="form-input"
                       id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            </label>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label class="form-label" for="surname">
                {{ __('Surname') }}
                <input class="form-input"
                       id="surname" name="surname" type="text" value="{{ old('surname', $user->surname) }}" required autocomplete="family-name">
            </label>
            <x-input-error class="mt-2" :messages="$errors->get('surname')" />
        </div>

        <div>
            <label class="form-label" for="display_name">
                {{ __('Display name') }}
                <input class="form-input"
                       id="display_name" name="display_name" type="text" value="{{ old('display_name', $user->display_name) }}">
            </label>
            <x-input-error class="mt-2" :messages="$errors->get('display_name')" />
        </div>

        <div>
            <label class="form-label" for="email">
                {{ __('Email') }}
                <input class="form-input"
                       id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
            </label>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-base">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="link">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-base font-semibold text-green-800" role="status">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div>
            <input type="hidden" name="newsletter" value="0">
            <label class="flex items-center gap-3 text-base font-semibold" for="newsletter">
                <input id="newsletter" name="newsletter" type="checkbox" value="1"
                       class="h-5 w-5"
                       @checked(old('newsletter', $isSubscribedToNewsletter))>
                {{ __('Send me the newsletter at my account email') }}
            </label>
            <x-input-error class="mt-2" :messages="$errors->get('newsletter')" />
        </div>

        <div class="flex items-center gap-4">
            <button class="btn-primary"
                type="submit">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-base font-semibold text-green-800" role="status"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

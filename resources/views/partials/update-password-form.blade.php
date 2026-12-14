<section>
    <header>
        <h2 class="section-title text-xl">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-3 text-base">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label class="form-label" for="update_password_current_password">
                {{ __('Current Password') }}
                <input class="form-input"
                    id="update_password_current_password" name="current_password" type="password" autocomplete="current-password">
            </label>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label class="form-label" for="update_password_password">
                {{ __('New Password') }}
                <input class="form-input"
                    id="update_password_password" name="password" type="password" autocomplete="new-password">
            </label>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label class="form-label" for="update_password_password_confirmation">
                {{ __('Confirm Password') }}
                <input class="form-input"
                    id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </label>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button class="btn-primary"
                type="submit">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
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

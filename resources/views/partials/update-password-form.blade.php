<section>
    <header>
        <h2 class="font-mono text-xl font-bold text-[#003b55]">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-slate-700">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="update_password_current_password">
                {{ __('Current Password') }}
                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30"
                    id="update_password_current_password" name="current_password" type="password" autocomplete="current-password">
            </label>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="update_password_password">
                {{ __('New Password') }}
                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30"
                    id="update_password_password" name="password" type="password" autocomplete="new-password">
            </label>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="update_password_password_confirmation">
                {{ __('Confirm Password') }}
                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30"
                    id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </label>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button class="min-h-11 bg-[#003b55] px-6 font-mono text-sm font-semibold uppercase text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600"
                type="submit">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-700"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>

<section>
    <header>
        <h2 class="font-mono text-xl font-bold text-[#003b55]">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-slate-700">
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
            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="name">
                {{ __('Name') }}
                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30"
                    id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            </label>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="email">
                {{ __('Email') }}
                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30"
                    id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
            </label>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm text-slate-700">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="text-sm text-[#087d98] underline hover:text-[#003b55]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-700">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button class="min-h-11 bg-[#003b55] px-6 font-mono text-sm font-semibold uppercase text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600"
                type="submit">
                {{ __('Save') }}
            </button>

            @if (session('status') === 'profile-updated')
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

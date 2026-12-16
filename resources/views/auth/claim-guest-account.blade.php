<x-guest-layout title="Create your account | CleanSea">
    <h1 class="section-title mb-4">{{ __('Create your account') }}</h1>

    <p class="mb-6 text-base leading-7">
        @if ($donationCount > 0)
            {{ trans_choice('You have made :count donation with :email. Choose a password and it will be saved in your account.|You have made :count donations with :email. Choose a password and they will be saved in your account.', $donationCount, ['email' => $user->email]) }}
        @else
            {{ __('Choose a password to create your account for :email.', ['email' => $user->email]) }}
        @endif
    </p>

    {{-- Posting to the signed URL this page was opened with proves the visitor followed the link from the email. --}}
    <form method="POST" action="{{ url()->full() }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('First name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $user->name)" required autocomplete="given-name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="surname" :value="__('Last name')" />
            <x-text-input id="surname" class="block mt-1 w-full" type="text" name="surname" :value="old('surname', $user->surname)" required autocomplete="family-name" />
            <x-input-error :messages="$errors->get('surname')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autofocus autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6 flex items-center justify-end">
            <x-primary-button>
                {{ __('Create account') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>

<section class="space-y-6">
    <header>
        <h2 class="border-b-[3px] border-red-700 pb-2 font-mono text-2xl font-bold text-red-700">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-3 text-base">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button class="btn-danger-outline"
        type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        {{ __('Delete Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" maxWidth="md" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="bg-white p-6">
            @csrf
            @method('delete')

            <h2 class="section-title text-xl">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-4 text-base">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-5">
                <label class="sr-only" for="password">{{ __('Password') }}</label>
                <input class="form-input"
                    id="password" name="password" type="password" placeholder="{{ __('Password') }}" autocomplete="current-password">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button class="btn-outline"
                    type="button" x-on:click="$dispatch('close')">
                    {{ __('Return') }}
                </button>
                <button class="btn-danger"
                    type="submit">
                    {{ __('Delete') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>

<section class="space-y-6">
    <header>
        <h2 class="font-mono text-xl font-bold text-red-700">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-slate-700">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button class="min-h-11 border border-red-700 px-6 font-mono text-sm font-semibold uppercase text-red-700 transition hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
        type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        {{ __('Delete Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" maxWidth="md" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="bg-[#f7f7f8] p-6">
            @csrf
            @method('delete')

            <h2 class="font-mono text-xl font-bold text-[#003b55]">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-3 text-sm text-slate-700">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-5">
                <label class="sr-only" for="password">{{ __('Password') }}</label>
                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm text-slate-900 shadow-sm placeholder:text-slate-500 focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30"
                    id="password" name="password" type="password" placeholder="{{ __('Password') }}">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button class="min-h-11 border border-[#003b55] px-4 font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50"
                    type="button" x-on:click="$dispatch('close')">
                    {{ __('Return') }}
                </button>
                <button class="min-h-11 border border-red-700 bg-red-700 px-4 font-mono text-sm font-semibold text-white transition hover:bg-red-800"
                    type="submit">
                    {{ __('Delete') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>

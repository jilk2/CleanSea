<x-settings-layout title="Privacy settings | CleanSea">
    <div class="flex w-full flex-col gap-6">
        <h1 class="page-title">
            Privacy settings
        </h1>

        @if (session('status'))
            <p class="alert-status" role="status">{{ session('status') }}</p>
        @endif

        <section class="card text-base" aria-labelledby="private-account-heading">
            <h2 class="section-title" id="private-account-heading">Private account</h2>

            <p class="mt-4">
                A private account is not shown in the latest donors on the homepage.
            </p>

            <form class="mt-5" method="POST" action="{{ route('settings.privacy.update') }}">
                @csrf
                @method('PATCH')

                <input type="hidden" name="is_private" value="0">
                <label class="flex items-center gap-3 font-semibold" for="is_private">
                    <input id="is_private" name="is_private" type="checkbox" value="1"
                           class="h-5 w-5"
                           @checked(old('is_private', $user->is_private))>
                    Make my account private
                </label>
                <x-input-error class="mt-2" :messages="$errors->get('is_private')" />

                <button class="btn-primary mt-5" type="submit">Save</button>
            </form>
        </section>
    </div>
</x-settings-layout>

<x-settings-layout title="Privacy settings | CleanSea">
    <div class="flex w-full flex-col gap-6">
        <h1 class="page-title">
            Privacy settings
        </h1>

        @if (session('status'))
            <p class="alert-status" role="status">{{ session('status') }}</p>
        @endif

        <section class="card text-base" aria-labelledby="newsletter-heading">
            <h2 class="section-title" id="newsletter-heading">Newsletter</h2>

            @if ($newsletterSubscription)
                <p class="mt-4">
                    You receive our newsletter at <strong>{{ $newsletterSubscription->email }}</strong>.
                </p>

                <form class="mt-5" method="POST" action="{{ route('settings.newsletter.unsubscribe') }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn-outline" type="submit">Unsubscribe from the newsletter</button>
                </form>
            @else
                <p class="mt-4">
                    You don't receive our newsletter. Sign up to get updates about our projects at
                    <strong>{{ auth()->user()->email }}</strong>.
                </p>

                <form class="mt-5" method="POST" action="{{ route('settings.newsletter.subscribe') }}">
                    @csrf
                    <button class="btn-primary" type="submit">Subscribe to the newsletter</button>
                </form>
            @endif
        </section>
    </div>
</x-settings-layout>

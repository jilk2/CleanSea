<x-dlayout title="Thank you for your donation | CleanSea">
    <x-donation-page>
        <section class="card mx-auto flex w-full max-w-2xl flex-col gap-6 sm:p-10">
            <div>
                <p class="eyebrow">
                    Donation received
                </p>
                <h1 class="page-title mt-3">
                    Thank you, {{ $contact['name'] }}!
                </h1>
                <p class="mt-4 text-lg leading-8">
                    Thank you for supporting CleanSea.
                </p>
            </div>

            <div class="panel grid gap-3 text-base sm:grid-cols-2">
                <p><span class="font-semibold">Donation:</span> {{ $donation['currency'] }} {{ number_format((float) $donation['amount'], 2) }}</p>
                <p><span class="font-semibold">Frequency:</span> {{ $donation['frequency'] === 'monthly' ? 'Monthly' : 'One-time' }}</p>
                @if (! empty($donation['country']))
                    <p><span class="font-semibold">Country:</span> {{ $donation['country'] }}</p>
                @endif
                @if ($projectName)
                    <p><span class="font-semibold">Project:</span> {{ $projectName }}</p>
                @endif
                <p><span class="font-semibold">Email:</span> {{ $contact['email'] }}</p>
                @if ($contact['companyName'])
                    <p><span class="font-semibold">Company:</span> {{ $contact['companyName'] }}</p>
                @endif
            </div>

            @if ($donation['frequency'] === 'monthly')
                <div class="panel text-base leading-7">
                    <p>
                        Your next payment is on <span class="font-semibold">{{ $nextPaymentDate ?? '-' }}</span>, and then every 30 days.
                        We have emailed a confirmation of your monthly donation and its terms to {{ $accountEmail ?? $contact['email'] }}.
                    </p>
                    <p class="mt-2">
                        You can pause or cancel at any time, free of charge, under
                        <a class="link" href="{{ route('account.donations.monthly') }}">Monthly donations</a>
                        in your account.
                    </p>
                </div>
            @endif

            <a class="btn-primary" href="{{ url('/') }}">
                Back to home
            </a>
        </section>
    </x-donation-page>
</x-dlayout>

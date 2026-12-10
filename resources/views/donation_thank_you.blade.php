<x-dlayout>
    <x-donation-page :decorated="false">
        <section class="relative mx-auto flex w-full max-w-2xl flex-col gap-6 rounded-sm border border-white/70 bg-white/95 p-6 shadow-2xl sm:p-10">
            <div>
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-[#087d98]">
                    Donation received
                </p>
                <h1 class="mt-3 font-mono text-3xl font-bold leading-tight text-[#003b55] sm:text-4xl">
                    Thank you, {{ $contact['name'] }}!
                </h1>
                <p class="mt-4 leading-7 text-slate-700">
                    Thank you for supporting CleanSea.
                </p>
            </div>

            <div class="grid gap-3 border border-[#087d98]/20 bg-[#F4F4F6] p-5 text-sm text-slate-700 sm:grid-cols-2">
                <p><span class="font-semibold text-[#003b55]">Donation:</span> {{ $donation['currency'] }} {{ number_format((float) $donation['amount'], 2) }}</p>
                <p><span class="font-semibold text-[#003b55]">Frequency:</span> {{ $donation['frequency'] === 'monthly' ? 'Monthly' : 'One-time' }}</p>
                @if (! empty($donation['country']))
                    <p><span class="font-semibold text-[#003b55]">Country:</span> {{ $donation['country'] }}</p>
                @endif
                @if ($projectName)
                    <p><span class="font-semibold text-[#003b55]">Project:</span> {{ $projectName }}</p>
                @endif
                <p><span class="font-semibold text-[#003b55]">Email:</span> {{ $contact['email'] }}</p>
                @if ($contact['companyName'])
                    <p><span class="font-semibold text-[#003b55]">Company:</span> {{ $contact['companyName'] }}</p>
                @endif
            </div>

            @if ($donation['frequency'] === 'monthly')
                <div class="border border-[#087d98]/20 bg-[#F4F4F6] p-5 text-sm leading-6 text-slate-700">
                    <p>
                        Your next payment is on <span class="font-semibold text-[#003b55]">{{ $nextPaymentDate ?? '-' }}</span>, and then every 30 days.
                        We have emailed a confirmation of your monthly donation and its terms to {{ $accountEmail ?? $contact['email'] }}.
                    </p>
                    <p class="mt-2">
                        You can pause or cancel at any time, free of charge, under
                        <a class="font-semibold text-[#087d98] underline-offset-4 hover:underline" href="{{ route('account.donations.monthly') }}">Monthly donations</a>
                        in your account.
                    </p>
                </div>
            @endif

            <a class="inline-flex min-h-12 items-center justify-center bg-[#003b55] px-5 font-mono text-sm font-semibold text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ url('/') }}">
                Back to home
            </a>
        </section>
    </x-donation-page>
</x-dlayout>

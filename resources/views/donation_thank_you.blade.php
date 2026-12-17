@php
    $isMonthly = $donation['frequency'] === 'monthly';
    $formattedAmount = $donation['currency'].' '.number_format((float) $donation['amount'], 2);
@endphp

<x-dlayout title="Thank you for your donation | CleanSea">
    <x-donation-page>
        <article class="mx-auto w-full max-w-3xl overflow-hidden rounded border border-ocean/15 bg-white shadow-md">
            {{-- The underwater scene from the home page, with a few fish from the Fishdex swimming in it. --}}
            <div class="relative h-44 overflow-hidden bg-ocean sm:h-56" aria-hidden="true">
                <img src="{{ asset('images/fish-ocean.gif') }}" alt="" data-still class="absolute inset-0 h-full w-full object-cover object-bottom">
                <img src="{{ asset('images/fishdex/02_clownvis.gif') }}" alt="" data-still class="absolute left-[14%] top-[22%] w-20 sm:w-24">
                <img src="{{ asset('images/fishdex/03_blauwe_tang.gif') }}" alt="" data-still class="absolute left-[48%] top-[38%] w-16 -scale-x-100 sm:w-20">
                <img src="{{ asset('images/fishdex/12_gele_tang.gif') }}" alt="" data-still class="absolute right-[12%] top-[14%] w-14 sm:w-16">
            </div>

            <div class="p-6 sm:p-10">
                <h1 class="page-title">Thank you, {{ $contact['name'] }}!</h1>

                <p class="mt-4 max-w-xl text-lg leading-8">
                    @if ($projectName)
                        Your {{ $isMonthly ? 'monthly ' : '' }}gift of {{ $formattedAmount }} goes to <strong>{{ $projectName }}</strong>{{ ! empty($donation['country']) ? ' in '.$donation['country'] : '' }}.
                    @else
                        Your {{ $isMonthly ? 'monthly ' : '' }}gift of {{ $formattedAmount }} goes to our cleanup work.
                    @endif
                    Every bit of plastic we take out is a bit less in the sea.
                </p>

                <section class="mt-10" aria-labelledby="receipt-heading">
                    <h2 class="section-title text-xl" id="receipt-heading">Your receipt</h2>

                    <dl class="mt-2 divide-y divide-dashed divide-ocean/25 text-base">
                        <div class="flex justify-between gap-6 py-3">
                            <dt class="text-ink-muted">Amount</dt>
                            <dd class="font-mono font-bold">{{ $formattedAmount }}</dd>
                        </div>
                        <div class="flex justify-between gap-6 py-3">
                            <dt class="text-ink-muted">Type</dt>
                            <dd class="font-semibold">{{ $isMonthly ? 'Monthly' : 'One-time' }}</dd>
                        </div>
                        @if ($projectName)
                            <div class="flex justify-between gap-6 py-3">
                                <dt class="text-ink-muted">Project</dt>
                                <dd class="text-right font-semibold">{{ $projectName }}</dd>
                            </div>
                        @endif
                        @if (! empty($donation['country']))
                            <div class="flex justify-between gap-6 py-3">
                                <dt class="text-ink-muted">Country</dt>
                                <dd class="font-semibold">{{ $donation['country'] }}</dd>
                            </div>
                        @endif
                        @if ($contact['companyName'])
                            <div class="flex justify-between gap-6 py-3">
                                <dt class="text-ink-muted">Company</dt>
                                <dd class="text-right font-semibold">{{ $contact['companyName'] }}</dd>
                            </div>
                        @endif
                        @if ($contact['kvkNumber'] ?? null)
                            <div class="flex justify-between gap-6 py-3">
                                <dt class="text-ink-muted">KvK number</dt>
                                <dd class="text-right font-semibold">{{ $contact['kvkNumber'] }}</dd>
                            </div>
                        @endif
                        @if ($contact['vatNumber'] ?? null)
                            <div class="flex justify-between gap-6 py-3">
                                <dt class="text-ink-muted">VAT number</dt>
                                <dd class="text-right font-semibold">{{ $contact['vatNumber'] }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between gap-6 py-3">
                            <dt class="text-ink-muted">Receipt sent to</dt>
                            <dd class="break-all text-right font-semibold">{{ $contact['email'] }}</dd>
                        </div>
                    </dl>
                </section>

                {{-- The fish this donation unlocked. A guest gets them once they create their account. --}}
                @if ($unlockedFish->isNotEmpty() && ! ($donatedAsGuest ?? false))
                    <section class="mt-10" aria-labelledby="unlocked-fish-heading">
                        <h2 class="section-title text-xl" id="unlocked-fish-heading">
                            {{ $unlockedFish->count() === 1 ? 'New fish unlocked!' : 'New fish unlocked: '.$unlockedFish->count().'!' }}
                        </h2>

                        <ul class="mt-4 flex flex-wrap gap-6">
                            @foreach ($unlockedFish as $fish)
                                <li class="flex w-28 flex-col items-center gap-2 text-center">
                                    <img src="{{ asset('storage/'.$fish->image_path) }}" alt="" data-still class="h-20 w-20 object-contain -scale-x-100">
                                    <span class="text-base font-semibold">{{ $fish->name }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <a class="link mt-4 inline-block" href="{{ route('account.fishdex') }}">See them in your Fishdex</a>
                    </section>
                @endif

                @if ($isMonthly)
                    <div class="mt-8 border-l-4 border-aqua pl-4 text-base leading-7">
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

                @if ($donatedAsGuest ?? false)
                    <div class="mt-8 border-l-4 border-aqua bg-aqua/10 p-4 text-base leading-7" role="note">
                        <p class="font-semibold">Create an account to see your Fishdex and donations</p>
                        <p class="mt-1">
                            You donated without an account, so you cannot see your Fishdex, your donation history or your receipts yet.
                            We have emailed a link to {{ $contact['email'] }}. Use it to create a free account: this donation
                            is saved in it straight away, and you get your first fish for signing up.
                        </p>
                    </div>
                @elseif ($donatedWhileLoggedOut ?? false)
                    <div class="mt-8 border-l-4 border-aqua bg-aqua/10 p-4 text-base leading-7" role="note">
                        <p class="font-semibold">Log in to see this donation in your account</p>
                        <p class="mt-1">
                            {{ $contact['email'] }} already has an account, so we added this donation to it.
                            Log in to see it in your donation history and to check your Fishdex for new fish.
                        </p>
                        <a class="btn-primary btn-sm mt-3" href="{{ route('login') }}">Log in</a>
                    </div>
                @endif

                <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                    <a class="btn-primary" href="{{ route('updates.index') }}">See what we're working on</a>
                    <a class="btn-outline" href="{{ route('home') }}">Back to home</a>
                </div>
            </div>
        </article>
    </x-donation-page>
</x-dlayout>

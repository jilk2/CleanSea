<x-dlayout>
    <main class="relative isolate min-h-[calc(100vh-4rem)] overflow-hidden bg-gradient-to-br from-[#003b55] via-[#087d98] to-[#8ed3dc] px-4 py-8 sm:px-6 lg:py-12">
        <div aria-hidden="true" class="pointer-events-none absolute -left-24 top-0 h-80 w-80 rounded-full bg-cyan-100/20 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-28 -right-12 h-96 w-96 rounded-full bg-blue-950/20 blur-3xl"></div>

        <div class="relative mx-auto grid w-full max-w-6xl grid-cols-1 items-stretch gap-5 lg:grid-cols-2">
            <x-donation-summary :donation="$donation" :impact-estimate="$impactEstimate" intro="Add your details to continue." />

            {{-- Both steps share one grid cell, so the card always has the height of the tallest step and only the visible form changes. --}}
            <div class="grid">
                @php
                    $isDetailsStep = $step === 'details';
                    $isPaymentStep = $step === 'payment';
                @endphp

                <form
                    @class([
                        'col-start-1 row-start-1 flex flex-col rounded-sm border border-slate-300/80 bg-[#f7f7f8] p-5 shadow-2xl sm:p-8',
                        'invisible' => ! $isDetailsStep,
                    ])
                    method="POST"
                    action="{{ route('donate.confirmation.store') }}"
                    aria-label="Donation contact details"
                    @if (! $isDetailsStep) inert aria-hidden="true" @endif
                >
                    @csrf
                    <h2 class="mb-6 font-mono text-2xl font-bold text-[#003b55] text-center">
                        <strong>Confirm</strong>
                    </h2>

                    @include('partials.donation-project-details')

                    @if ($isDetailsStep)
                        @include('partials.donation-form-errors')
                    @endif

                    <label class="mt-6 flex cursor-pointer items-center gap-3 text-sm font-semibold text-[#003b55]" for="donation-business">
                        <input
                            class="peer sr-only"
                            id="donation-business"
                            name="is_business"
                            type="checkbox"
                            value="1"
                            role="switch"
                            aria-controls="donation-company-field"
                            aria-expanded="false"
                            @checked(old('is_business', $details['is_business'] ?? false))
                        >
                        <span aria-hidden="true" class="relative h-6 w-11 rounded-full bg-slate-300 transition before:absolute before:left-1 before:top-1 before:h-4 before:w-4 before:rounded-full before:bg-white before:transition before:content-[''] peer-checked:bg-[#003b55] peer-checked:before:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-cyan-600"></span>
                        <span>Business donation</span>
                    </label>

                    <label class="hidden mt-4 grid gap-2 text-sm font-semibold text-[#003b55]" id="donation-company-field" for="donation-company-name">
                        Company name
                        <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-company-name" name="company_name" type="text" value="{{ old('company_name', $details['company_name'] ?? '') }}" autocomplete="organization">
                    </label>

                    <fieldset class="mt-7 grid min-w-0 gap-4 border-0 p-0">
                        <legend class="text-sm font-bold text-[#003b55]">Your details</legend>

                        <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-name">
                            Name
                            <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-name" name="name" type="text" value="{{ old('name', $details['name']) }}" autocomplete="given-name" required>
                        </label>

                        <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-surname">
                            Surname
                            <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-surname" name="surname" type="text" value="{{ old('surname', $details['surname']) }}" autocomplete="family-name" required>
                        </label>

                        <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="donation-email">
                            Email
                            <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="donation-email" name="email" type="email" value="{{ old('email', $details['email']) }}" autocomplete="email" required>
                        </label>
                    </fieldset>

                    <div class="mt-auto grid gap-3 pt-8 sm:grid-cols-3">
                        <button class="min-h-12 bg-[#003b55] px-4 font-mono text-sm font-semibold text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 sm:col-span-1" type="submit">
                            Continue to payment
                        </button>
                        <button class="min-h-12 border border-[#003b55] px-4 font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" type="button" onclick="window.history.back()">
                            Go back
                        </button>
                        <a class="flex min-h-12 items-center justify-center border border-[#003b55] px-4 text-center font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ route('donate.create') }}">
                            Back to donation page
                        </a>
                    </div>
                </form>

                <form
                    @class([
                        'col-start-1 row-start-1 flex flex-col rounded-sm border border-slate-300/80 bg-[#f7f7f8] p-5 shadow-2xl sm:p-8',
                        'invisible' => ! $isPaymentStep,
                    ])
                    method="POST"
                    action="{{ route('donate.payment.store') }}"
                    aria-label="Donation payment details"
                    autocomplete="off"
                    @if (! $isPaymentStep) inert aria-hidden="true" @endif
                >
                    @csrf
                    <h2 class="mb-6 font-mono text-2xl font-bold text-[#003b55] text-center">
                        <strong>Payment</strong>
                    </h2>

                    @include('partials.donation-project-details')

                    @if ($isPaymentStep)
                        @include('partials.donation-form-errors')
                    @endif

                    <fieldset class="mt-7 grid min-w-0 gap-4 border-0 p-0">
                        <legend class="text-sm font-bold text-[#003b55]">Card details</legend>

                        <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="payment-card-number">
                            Card number
                            <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 font-mono text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="payment-card-number" name="card_number" type="text" inputmode="numeric" pattern="[0-9]{12,19}" minlength="12" maxlength="19" placeholder="1234567812345678" autocomplete="off" required>
                        </label>

                        <div class="grid grid-cols-3 gap-4">
                            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="payment-expiry-month">
                                Month
                                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 font-mono text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="payment-expiry-month" name="expiry_month" type="text" inputmode="numeric" pattern="(0?[1-9]|1[0-2])" maxlength="2" placeholder="MM" autocomplete="off" required>
                            </label>

                            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="payment-expiry-year">
                                Year
                                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 font-mono text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="payment-expiry-year" name="expiry_year" type="text" inputmode="numeric" pattern="[0-9]{2}" maxlength="2" placeholder="YY" autocomplete="off" required>
                            </label>

                            <label class="grid gap-2 text-sm font-semibold text-[#003b55]" for="payment-cvc">
                                CVC
                                <input class="min-h-11 w-full rounded-sm border border-slate-400 bg-white px-3 font-mono text-sm font-normal text-slate-900 shadow-sm focus:border-[#087d98] focus:outline-none focus:ring-2 focus:ring-cyan-600/30" id="payment-cvc" name="cvc" type="text" inputmode="numeric" pattern="[0-9]{3,4}" maxlength="4" placeholder="123" autocomplete="off" required>
                            </label>
                        </div>
                    </fieldset>

                    <div class="mt-auto grid gap-3 pt-8 sm:grid-cols-3">
                        <button class="min-h-12 bg-[#003b55] px-4 font-mono text-sm font-semibold text-white transition hover:bg-[#07516c] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600 sm:col-span-1" type="submit">
                            Pay {{ $donation['currency'] }} {{ number_format((float) $donation['amount'], 2) }}
                        </button>
                        <a class="flex min-h-12 items-center justify-center border border-[#003b55] px-4 text-center font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ route('donate.confirmation', ['step' => 'details']) }}">
                            Go back
                        </a>
                        <a class="flex min-h-12 items-center justify-center border border-[#003b55] px-4 text-center font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cyan-600" href="{{ route('donate.create') }}">
                            Back to donation page
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</x-dlayout>

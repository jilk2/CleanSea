<x-dlayout title="Confirm your donation | CleanSea">
    <x-donation-page>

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
                        'card col-start-1 row-start-1 flex flex-col',
                        'invisible' => ! $isDetailsStep,
                    ])
                    method="POST"
                    action="{{ route('donate.confirmation.store') }}"
                    aria-label="Donation contact details"
                    @if (! $isDetailsStep) inert aria-hidden="true" @endif
                >
                    @csrf
                    <h2 class="section-title mb-6">
                        <strong>Confirm</strong>
                    </h2>

                    @include('partials.donation-project-details')

                    @if ($isDetailsStep)
                        @include('partials.donation-form-errors')
                    @endif

                    <label class="mt-6 flex cursor-pointer items-center gap-3 text-base font-semibold text-ink" for="donation-business">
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
                        <span aria-hidden="true" class="relative h-6 w-11 rounded-full bg-ink-muted transition before:absolute before:left-1 before:top-1 before:h-4 before:w-4 before:rounded-full before:bg-white before:transition before:content-[''] peer-checked:bg-ocean peer-checked:before:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-ocean peer-focus-visible:ring-offset-2"></span>
                        <span>Business donation</span>
                    </label>

                    <fieldset class="mt-4 hidden min-w-0 gap-4 border-0 p-0" id="donation-company-field">
                        <legend class="sr-only">Business details</legend>

                        <label class="form-label" for="donation-company-name">
                            Company name
                            <input class="form-input" id="donation-company-name" name="company_name" type="text" value="{{ old('company_name', $details['company_name'] ?? '') }}" autocomplete="organization" data-business-required>
                        </label>

                        <p class="text-sm text-ink-muted" id="donation-business-numbers-hint">Fill in at least one: the KvK number or the VAT number.</p>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <label class="form-label" for="donation-kvk-number">
                                KvK number
                                <input class="form-input" id="donation-kvk-number" name="kvk_number" type="text" inputmode="numeric" maxlength="8" placeholder="12345678" value="{{ old('kvk_number', $details['kvk_number'] ?? '') }}" aria-describedby="donation-business-numbers-hint">
                            </label>

                            <label class="form-label" for="donation-vat-number">
                                VAT number
                                <input class="form-input" id="donation-vat-number" name="vat_number" type="text" maxlength="20" placeholder="NL123456789B01" value="{{ old('vat_number', $details['vat_number'] ?? '') }}" autocapitalize="characters" aria-describedby="donation-business-numbers-hint">
                            </label>
                        </div>
                    </fieldset>

                    <fieldset class="mt-7 grid min-w-0 gap-4 border-0 p-0">
                        <legend class="font-mono text-lg font-bold text-ink">Your details</legend>

                        <label class="form-label" for="donation-name">
                            Name
                            <input class="form-input" id="donation-name" name="name" type="text" value="{{ old('name', $details['name']) }}" autocomplete="given-name" required>
                        </label>

                        <label class="form-label" for="donation-surname">
                            Surname
                            <input class="form-input" id="donation-surname" name="surname" type="text" value="{{ old('surname', $details['surname']) }}" autocomplete="family-name" required>
                        </label>

                        <label class="form-label" for="donation-email">
                            Email
                            <input class="form-input" id="donation-email" name="email" type="email" value="{{ old('email', $details['email']) }}" autocomplete="email" required>
                        </label>
                    </fieldset>

                    @guest
                        <div class="mt-6 border-l-4 border-aqua bg-aqua/10 p-4 text-base leading-6 text-ink" role="note">
                            <p class="font-semibold">You are donating without being logged in.</p>
                            <p class="mt-1">
                                Your donation is saved under this email address, but you can only see it in your donation history,
                                download receipts and collect fish in your Fishdex after you log in or create an account.
                            </p>
                            <p class="mt-2">
                                Already have an account? <a class="link" href="{{ route('login') }}">Log in first</a>.
                            </p>
                        </div>
                    @endguest

                    @if ($donation['frequency'] === 'monthly')
                        @include('partials.monthly-donation-terms')
                    @endif

                    <div class="mt-auto grid gap-3 pt-8 sm:grid-cols-2">
                        <button class="btn-primary" type="submit">
                            Continue to payment
                        </button>
                        <a class="btn-outline" href="{{ route('donate.create') }}">
                            Back to donation page
                        </a>
                    </div>
                </form>

                <form
                    @class([
                        'card col-start-1 row-start-1 flex flex-col',
                        'invisible' => ! $isPaymentStep,
                    ])
                    method="POST"
                    action="{{ route('donate.payment.store') }}"
                    aria-label="Donation payment details"
                    autocomplete="off"
                    @if (! $isPaymentStep) inert aria-hidden="true" @endif
                >
                    @csrf
                    <h2 class="section-title mb-6">
                        <strong>Payment</strong>
                    </h2>

                    @include('partials.donation-project-details')

                    @if ($isPaymentStep)
                        @include('partials.donation-form-errors')
                    @endif

                    <fieldset class="mt-7 grid min-w-0 gap-4 border-0 p-0">
                        <legend class="font-mono text-lg font-bold text-ink">Card details</legend>

                        <label class="form-label" for="payment-card-number">
                            Card number
                            <input class="form-input font-mono" id="payment-card-number" name="card_number" type="text" inputmode="numeric" pattern="[0-9]{12,19}" minlength="12" maxlength="19" placeholder="1234567812345678" autocomplete="off" required>
                        </label>

                        <div class="grid grid-cols-3 gap-4">
                            <label class="form-label" for="payment-expiry-month">
                                Month
                                <input class="form-input font-mono" id="payment-expiry-month" name="expiry_month" type="text" inputmode="numeric" pattern="(0?[1-9]|1[0-2])" maxlength="2" placeholder="MM" autocomplete="off" required>
                            </label>

                            <label class="form-label" for="payment-expiry-year">
                                Year
                                <input class="form-input font-mono" id="payment-expiry-year" name="expiry_year" type="text" inputmode="numeric" pattern="[0-9]{2}" maxlength="2" placeholder="YY" autocomplete="off" required>
                            </label>

                            <label class="form-label" for="payment-cvc">
                                CVC
                                <input class="form-input font-mono" id="payment-cvc" name="cvc" type="text" inputmode="numeric" pattern="[0-9]{3,4}" maxlength="4" placeholder="123" autocomplete="off" required>
                            </label>
                        </div>
                    </fieldset>

                    <div class="mt-auto grid gap-3 pt-8 sm:grid-cols-2">
                        <button class="btn-donate sm:col-span-2" type="submit">
                            @if ($donation['frequency'] === 'monthly')
                                Pay {{ $donation['currency'] }} {{ number_format((float) $donation['amount'], 2) }} now and every month
                            @else
                                Pay {{ $donation['currency'] }} {{ number_format((float) $donation['amount'], 2) }}
                            @endif
                            <img src="{{ asset('images/icons/arrow-dark.svg') }}" alt="" aria-hidden="true">
                        </button>
                        <a class="btn-outline" href="{{ route('donate.confirmation', ['step' => 'details']) }}">
                            Go back
                        </a>
                        <a class="btn-outline" href="{{ route('donate.create') }}">
                            Back to donation page
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </x-donation-page>
</x-dlayout>

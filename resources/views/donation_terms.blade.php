<x-dlayout title="Terms and conditions of monthly donations | CleanSea">
    <x-donation-page>
        <article class="card mx-auto flex w-full max-w-3xl flex-col gap-8 text-base leading-7 sm:p-10">
            <header>
                <p class="eyebrow">
                    Monthly donations
                </p>
                <h1 class="page-title mt-3">
                    Terms and conditions
                </h1>
                <p class="mt-4 text-base leading-7">
                    These terms apply when you start a monthly donation to {{ $organisation['name'] }}.
                    You agree to them on the confirmation page before your first payment, and we email them to you after that payment.
                </p>
            </header>

            <section>
                <h2 class="section-title text-xl">1. Who you agree with</h2>
                <dl class="panel mt-3 grid gap-1">
                    <div>
                        <dt class="inline font-semibold">Organisation:</dt>
                        <dd class="inline">{{ $organisation['name'] }}</dd>
                    </div>
                    <div>
                        <dt class="inline font-semibold">Address:</dt>
                        <dd class="inline">{{ $organisation['address'] }}</dd>
                    </div>
                    <div>
                        <dt class="inline font-semibold">Email:</dt>
                        <dd class="inline">{{ $organisation['email'] }}</dd>
                    </div>
                    <div>
                        <dt class="inline font-semibold">Chamber of Commerce (KvK):</dt>
                        <dd class="inline">{{ $organisation['chamber_of_commerce_number'] }}</dd>
                    </div>
                </dl>
            </section>

            <section>
                <h2 class="section-title text-xl">2. Amount and payments</h2>
                <ul class="mt-3 list-disc space-y-1 pl-5">
                    <li>You choose the amount and the project on the donation page. The amount is shown again on the confirmation page before you pay.</li>
                    <li>The first payment is taken when you start your monthly donation.</li>
                    <li>After that, the same amount is charged every 30 days. A payment date past the 28th of a month moves to the 1st of the following month.</li>
                    <li>You can change the amount or the project at any time in your account under Monthly donations.</li>
                </ul>
            </section>

            <section>
                <h2 class="section-title text-xl">3. Duration</h2>
                <p class="mt-3">
                    Your monthly donation has no end date and no minimum term. It continues until you pause or cancel it.
                </p>
            </section>

            <section>
                <h2 class="section-title text-xl">4. Pausing and cancelling</h2>
                <ul class="mt-3 list-disc space-y-1 pl-5">
                    <li>You can pause or cancel at any time, free of charge, in your account under Monthly donations.</li>
                    <li>Cancelling takes effect immediately: no further payments are taken after you cancel.</li>
                    <li>We confirm every cancellation by email.</li>
                </ul>
            </section>

            <section>
                <h2 class="section-title text-xl">5. Your personal data</h2>
                <p class="mt-3">
                    We use your name and email address only to process your donation, send you confirmations and receipts, and manage your monthly donation.
                    You can view and change your details in your account.
                </p>
            </section>

            <section>
                <h2 class="section-title text-xl">6. Questions</h2>
                <p class="mt-3">
                    Contact us at {{ $organisation['email'] }}.
                </p>
            </section>

            <footer class="border-t border-ocean/15 pt-4 text-sm text-ink-muted">
                Version {{ $termsVersion }}
            </footer>
        </article>
    </x-donation-page>
</x-dlayout>

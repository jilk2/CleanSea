<x-dlayout>
    <x-donation-page :decorated="false">
        <article class="relative mx-auto flex w-full max-w-3xl flex-col gap-8 rounded-sm border border-white/70 bg-white/95 p-6 text-sm leading-6 text-slate-700 shadow-2xl sm:p-10">
            <header>
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-[#087d98]">
                    Monthly donations
                </p>
                <h1 class="mt-3 font-mono text-3xl font-bold leading-tight text-[#003b55] sm:text-4xl">
                    Terms and conditions
                </h1>
                <p class="mt-4 text-base leading-7">
                    These terms apply when you start a monthly donation to {{ $organisation['name'] }}.
                    You agree to them on the confirmation page before your first payment, and we email them to you after that payment.
                </p>
            </header>

            <section>
                <h2 class="font-mono text-lg font-bold text-[#003b55]">1. Who you agree with</h2>
                <dl class="mt-3 grid gap-1 border border-[#087d98]/20 bg-[#F4F4F6] p-4">
                    <div>
                        <dt class="inline font-semibold text-[#003b55]">Organisation:</dt>
                        <dd class="inline">{{ $organisation['name'] }}</dd>
                    </div>
                    <div>
                        <dt class="inline font-semibold text-[#003b55]">Address:</dt>
                        <dd class="inline">{{ $organisation['address'] }}</dd>
                    </div>
                    <div>
                        <dt class="inline font-semibold text-[#003b55]">Email:</dt>
                        <dd class="inline">{{ $organisation['email'] }}</dd>
                    </div>
                    <div>
                        <dt class="inline font-semibold text-[#003b55]">Chamber of Commerce (KvK):</dt>
                        <dd class="inline">{{ $organisation['chamber_of_commerce_number'] }}</dd>
                    </div>
                </dl>
            </section>

            <section>
                <h2 class="font-mono text-lg font-bold text-[#003b55]">2. Amount and payments</h2>
                <ul class="mt-3 list-disc space-y-1 pl-5">
                    <li>You choose the amount and the project on the donation page. The amount is shown again on the confirmation page before you pay.</li>
                    <li>The first payment is taken when you start your monthly donation.</li>
                    <li>After that, the same amount is charged every 30 days. A payment date past the 28th of a month moves to the 1st of the following month.</li>
                    <li>You can change the amount or the project at any time in your account under Monthly donations.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-mono text-lg font-bold text-[#003b55]">3. Duration</h2>
                <p class="mt-3">
                    Your monthly donation has no end date and no minimum term. It continues until you pause or cancel it.
                </p>
            </section>

            <section>
                <h2 class="font-mono text-lg font-bold text-[#003b55]">4. Pausing and cancelling</h2>
                <ul class="mt-3 list-disc space-y-1 pl-5">
                    <li>You can pause or cancel at any time, free of charge, in your account under Monthly donations.</li>
                    <li>Cancelling takes effect immediately: no further payments are taken after you cancel.</li>
                    <li>We confirm every cancellation by email.</li>
                </ul>
            </section>

            <section>
                <h2 class="font-mono text-lg font-bold text-[#003b55]">5. Your personal data</h2>
                <p class="mt-3">
                    We use your name and email address only to process your donation, send you confirmations and receipts, and manage your monthly donation.
                    You can view and change your details in your account.
                </p>
            </section>

            <section>
                <h2 class="font-mono text-lg font-bold text-[#003b55]">6. Questions</h2>
                <p class="mt-3">
                    Contact us at {{ $organisation['email'] }}.
                </p>
            </section>

            <footer class="border-t border-slate-200 pt-4 text-xs text-slate-500">
                Version {{ $termsVersion }}
            </footer>
        </article>
    </x-donation-page>
</x-dlayout>

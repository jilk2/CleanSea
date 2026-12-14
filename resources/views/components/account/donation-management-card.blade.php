@props([
    'amount',
    'nextPayment',
    'recipient',
    'historyUrl',
])

<section {{ $attributes->merge(['class' => 'card p-5 sm:p-6']) }}>
    <dl class="grid gap-2 text-base sm:grid-cols-2">
        <div>
            <dt class="inline font-semibold">Amount:</dt>
            <dd class="inline font-mono">{{ $amount }}</dd>
        </div>
        <div>
            <dt class="inline font-semibold">Next payment:</dt>
            <dd class="inline font-mono">{{ $nextPayment }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="inline font-semibold">Donation to:</dt>
            <dd class="inline">{{ $recipient }}</dd>
        </div>
    </dl>

    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-ocean/15 pt-4">
        {{ $slot }}
    </div>
</section>

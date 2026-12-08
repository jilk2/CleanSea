@props([
    'amount',
    'nextPayment',
    'recipient',
    'historyUrl',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center text-[#1E1720]']) }}>
    <section class="w-full max-w-[500px] rounded-md border border-[#003755] px-1.5 py-2 font-mono text-sm">
        <div class="flex flex-col gap-1 sm:flex-row sm:justify-between">
            <p><span class="font-bold">Amount:</span> {{ $amount }}</p>
            <p><span class="font-bold">Next Payment:</span> {{ $nextPayment }}</p>
        </div>

        <p class="mt-2"><span class="font-bold">Donation to:</span> {{ $recipient }}</p>

        <div class="mt-3 flex gap-1.5">
            {{ $slot }}
        </div>
    </section>
</div>

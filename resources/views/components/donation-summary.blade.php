@props(['donation', 'impactEstimate', 'intro'])

<section class="flex flex-col justify-between rounded-sm border border-white/70 bg-white/95 p-6 shadow-2xl sm:p-9">
    <div>
        <h1 class="mt-4 font-mono text-3xl font-bold leading-tight tracking-tight text-[#003b55] sm:text-4xl">
            Cleaner oceans start with your support.
        </h1>
        <p class="mt-6 text-base leading-7 text-slate-700 sm:text-lg">
            {{ $intro }}
        </p>
    </div>

    <div class="flex items-center justify-between gap-4 border border-[#087d98]/20 bg-[#F4F4F6] px-4 py-4">
        <span>
            <span class="block text-xs font-semibold uppercase tracking-wide text-slate-600">Your donation</span>
            <span class="mt-1 block text-sm text-[#003b55]">
                {{ $donation['frequency'] === 'monthly' ? 'Monthly donation' : 'One-time donation' }}
            </span>
        </span>
        <strong class="shrink-0 font-mono text-xl font-bold text-[#003b55]">
            {{ $donation['currency'] }} {{ $donation['amount'] }}
        </strong>
    </div>

    <div class="mt-10 rounded-sm bg-[#003b55] p-6 text-white sm:p-8">
        <p class="font-mono text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">
            Your impact
        </p>
        <p
            class="mt-3 font-mono text-2xl font-bold leading-snug sm:text-3xl"
            id="donation-impact-calculation"
        >
            {{ $impactEstimate }}
        </p>
        <p class="mt-3 text-sm leading-6 text-white/80">
            Monthly estimates are shown per year. USD uses the same numeric amount as EUR.
        </p>
    </div>
</section>

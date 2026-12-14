@props(['donation', 'impactEstimate', 'intro'])

<section class="card flex flex-col justify-between gap-8">
    <div>
        <h1 class="page-title">
            Cleaner oceans start with your support.
        </h1>
        <p class="mt-6 text-lg leading-8">
            {{ $intro }}
        </p>
    </div>

    <div class="panel flex items-center justify-between gap-4">
        <span>
            <span class="block text-sm font-semibold uppercase tracking-wide text-ink-muted">Your donation</span>
            <span class="mt-1 block text-base">
                {{ $donation['frequency'] === 'monthly' ? 'Monthly donation' : 'One-time donation' }}
            </span>
        </span>
        <strong class="shrink-0 font-mono text-xl font-bold text-ocean">
            {{ $donation['currency'] }} {{ $donation['amount'] }}
        </strong>
    </div>

    <div class="on-dark rounded bg-ocean p-6 text-mist sm:p-8">
        <p class="font-mono text-sm font-bold uppercase tracking-[0.15em] text-aqua">
            Your impact
        </p>
        <p class="mt-3 font-mono text-2xl font-bold leading-snug sm:text-3xl" id="donation-impact-calculation">
            {{ $impactEstimate }}
        </p>
        <p class="mt-3 text-base leading-6">
            Monthly estimates are shown per year. USD uses the same numeric amount as EUR.
        </p>
    </div>
</section>

<x-account.profile-layout :user="$user" active="info">
    <h2 class="sr-only">Info</h2>

    <dl class="grid gap-4">
        <div>
            <dt class="inline font-semibold">Current streak:</dt>
            <dd class="inline">{{ trans_choice(':count month|:count months', (int) $user->streak) }}</dd>
        </div>
        <div>
            <dt class="inline font-semibold">Total donations:</dt>
            <dd class="inline">{{ $totalDonations }}</dd>
        </div>
        <div>
            <dt class="inline font-semibold">Your impact:</dt>
            <dd class="inline">{{ number_format($totalImpact, 0, ',', '.') }} bottles</dd>
        </div>
    </dl>

    <img src="{{ asset('storage/images/bottles.jpg') }}"
         alt=""
         class="mt-2 h-32 w-40 rounded object-contain object-left">

    <p class="mt-2">
        <span class="font-semibold">Most recent donation:</span>
        @if ($latestDonation)
            €{{ number_format($latestDonation->amount / 100, 2, ',', '.') }}
        @else
            No donations yet
        @endif
    </p>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('account.donations.history') }}" class="btn-light">
            View full donation history
        </a>
        <a href="{{ route('account.donations.monthly') }}" class="btn-light">
            View ongoing donations
        </a>
    </div>
</x-account.profile-layout>

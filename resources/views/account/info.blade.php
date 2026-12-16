<x-account.profile-layout :user="$user" active="info">
    <h2 class="sr-only">Info</h2>

    <dl class="divide-y divide-mist/25">
        <div class="flex justify-between gap-6 py-3">
            <dt class="font-semibold">Current streak</dt>
            <dd class="font-mono font-bold">{{ trans_choice(':count month|:count months', (int) $user->streak) }}</dd>
        </div>
        <div class="flex justify-between gap-6 py-3">
            <dt class="font-semibold">Total donations</dt>
            <dd class="font-mono font-bold">{{ $totalDonations }}</dd>
        </div>
        <div class="flex justify-between gap-6 py-3">
            <dt class="font-semibold">Most recent donation</dt>
            <dd class="font-mono font-bold">
                @if ($latestDonation)
                    €{{ number_format($latestDonation->amount / 100, 2, ',', '.') }}
                @else
                    No donations yet
                @endif
            </dd>
        </div>
        <div class="flex flex-wrap justify-between gap-x-6 py-3">
            <dt class="font-semibold">Your impact</dt>
            <dd class="font-mono font-bold">{{ number_format($totalImpact, 0, ',', '.') }} bottles</dd>

            <dd class="mt-3 w-full">
                <div class="h-3 w-full rounded-full bg-mist/20">
                    <div class="h-3 rounded-full bg-aqua" style="width: {{ $impactProgress }}%"></div>
                </div>
                <p class="mt-1 text-sm">
                    @if ($nextImpactFish)
                        {{ number_format($totalImpact, 0, ',', '.') }} / {{ number_format($impactGoal, 0, ',', '.') }} bottles to unlock the {{ $nextImpactFish->name }}
                    @else
                        You unlocked every donation fish!
                    @endif
                </p>
            </dd>
        </div>
    </dl>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('account.donations.history') }}" class="btn-light">
            View full donation history
        </a>
        <a href="{{ route('account.donations.monthly') }}" class="btn-light">
            View ongoing donations
        </a>
    </div>
</x-account.profile-layout>

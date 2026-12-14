<x-settings-layout title="Manage donations | CleanSea">
    <div class="flex w-full flex-col gap-6">
        <h1 class="page-title">Manage donations</h1>

        @if (session('status'))
            <p class="alert-status" role="status">
                {{ session('status') }}
            </p>
        @endif

        @forelse ($donations as $donation)
            <x-account.donation-management-card :amount="'€' . number_format($donation->amount / 100, 2, ',', '.')"
                :next-payment="$donation->paused_at ? 'Paused' : ($donation->next_payment?->format('d/m/Y') ?? '-')" :recipient="$donation->project->country . ' - ' . $donation->project->name" :history-url="route('account.donations.history')">

                <a class="btn-primary btn-sm" href="{{ route('account.donations.monthly.edit', $donation) }}">
                    Edit<span class="sr-only"> donation to {{ $donation->project->name }}</span>
                </a>

                <form method="POST" action="{{ route('account.donations.monthly.pause', $donation) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn-outline btn-sm" type="submit">
                        {{ $donation->paused_at ? 'Resume' : 'Pause' }}<span class="sr-only"> donation to {{ $donation->project->name }}</span>
                    </button>
                </form>

                <button class="btn-danger-outline btn-sm ml-auto" type="button" x-data x-on:click="$dispatch('open-modal', 'confirm-stop-donation-{{ $donation->id }}')">
                    Cancel<span class="sr-only"> donation to {{ $donation->project->name }}</span>
                </button>

                <x-account.stop-donation-modal :donation="$donation" />
            </x-account.donation-management-card>
        @empty
            <div class="card text-base">
                <p>You don't have any monthly donations yet.</p>
                <x-donate-button :href="route('donate.create')" class="mt-4">Start a monthly donation</x-donate-button>
            </div>
        @endforelse
    </div>
</x-settings-layout>

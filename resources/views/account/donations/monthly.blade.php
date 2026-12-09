<x-layout>
    <div class="min-h-[calc(100vh-4rem)] bg-[#F4F4F6] py-6">
        <div class="mx-auto flex w-full max-w-[556px] flex-col gap-6 px-7">
            <a href="{{ route('account.donations.history') }}"
                class="inline-flex items-center justify-center self-end rounded-md border border-[#001D58] bg-[#003755] px-5 py-1 text-sm font-semibold text-white shadow-md transition-colors hover:bg-[#004766] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]">
                History
            </a>
            @forelse ($donations as $donation)


                <x-account.donation-management-card :amount="'€' . number_format($donation->amount / 100, 2, ',', '.')"
                    :next-payment="$donation->paused_at ? 'Paused' : ($donation->next_payment?->format('d/m/Y') ?? '-')" :recipient="$donation->project->country . ' - ' . $donation->project->name" :history-url="route('account.donations.history')">

                    <a class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow"
                        href="{{  route('account.donations.monthly.edit', $donation) }}">edit</a>

                    <form class="ml-auto" method="POST" action="{{ route('account.donations.monthly.pause', $donation) }}">
                        @csrf
                        @method('PATCH')
                        <button class="rounded-md border border-[#001D58] bg-[#003755] px-3 py-0.5 font-sans text-sm font-semibold text-white shadow"
                            type="submit">{{ $donation->paused_at ? 'resume' : 'pause' }}</button>
                    </form>

                </x-account.donation-management-card>
            @empty
                <p class="text-center text-[#1E1720]">You don't have any monthly donations yet</p>
            @endforelse
        </div>
    </div>
</x-layout>
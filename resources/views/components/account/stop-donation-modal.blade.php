@props(['donation'])

{{-- Asks the donor to confirm cancelling a monthly donation, offering to pause it instead. --}}
<x-modal name="confirm-stop-donation-{{ $donation->id }}" maxWidth="md" focusable>
    <div class="bg-[#f7f7f8] p-6 text-left font-sans">
        <h2 class="font-mono text-xl font-bold text-[#003b55]">
            Are you sure you want to cancel?
        </h2>
        <p class="mt-3 text-sm text-slate-700">
            @if ($donation->paused_at)
                Your donation is already paused. Cancelling ends your monthly donation for good.
            @else
                Would you rather pause your donation? You can resume it at any time. Cancelling ends your monthly donation for good.
            @endif
            No further payments will be taken, and we will email you a confirmation.
        </p>

        <div class="mt-6 grid gap-3 sm:grid-cols-3">
            <button class="min-h-12 border border-[#003b55] px-4 font-mono text-sm font-semibold text-[#003b55] transition hover:bg-cyan-50"
                type="button" x-on:click="$dispatch('close')">
                Return
            </button>

            @unless ($donation->paused_at)
                <form method="POST" action="{{ route('account.donations.monthly.pause', $donation) }}">
                    @csrf
                    @method('PATCH')
                    <button class="min-h-12 w-full bg-[#003b55] px-4 font-mono text-sm font-semibold text-white transition hover:bg-[#07516c]"
                        type="submit">
                        Pause
                    </button>
                </form>
            @endunless

            <form method="POST" action="{{ route('account.donations.monthly.stop', $donation) }}">
                @csrf
                @method('PATCH')
                <button class="min-h-12 w-full border border-red-700 bg-red-700 px-4 font-mono text-sm font-semibold text-white transition hover:bg-red-800"
                    type="submit">
                    Cancel donation
                </button>
            </form>
        </div>
    </div>
</x-modal>

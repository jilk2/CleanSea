@props(['donation'])

{{-- Asks the donor to confirm cancelling a monthly donation, offering to pause it instead. --}}
<x-modal name="confirm-stop-donation-{{ $donation->id }}" maxWidth="md" focusable>
    <div class="bg-white p-6 text-left">
        <h2 class="section-title text-xl">
            Are you sure you want to cancel?
        </h2>
        <p class="mt-4 text-base">
            @if ($donation->paused_at)
                Your donation is already paused. Cancelling ends your monthly donation for good.
            @else
                Would you rather pause your donation? You can resume it at any time. Cancelling ends your monthly donation for good.
            @endif
            No further payments will be taken, and we will email you a confirmation.
        </p>

        <div class="mt-6 grid gap-3 sm:grid-cols-3">
            <button class="btn-outline"
                type="button" x-on:click="$dispatch('close')">
                Return
            </button>

            @unless ($donation->paused_at)
                <form method="POST" action="{{ route('account.donations.monthly.pause', $donation) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn-primary w-full"
                        type="submit">
                        Pause
                    </button>
                </form>
            @endunless

            <form method="POST" action="{{ route('account.donations.monthly.stop', $donation) }}">
                @csrf
                @method('PATCH')
                <button class="btn-danger w-full"
                    type="submit">
                    Cancel donation
                </button>
            </form>
        </div>
    </div>
</x-modal>

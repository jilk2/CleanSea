<x-account.profile-layout :user="$user" active="fishdex" title="Fishdex | CleanSea">
    <h2 class="sr-only">Fishdex</h2>

    <p>Find all the fish you've collected here!</p>
    <p>Hover over a collected fish to see the name of the fish</p>
    <p>Hover over an undiscovered fish to see the unlock requirements</p>

    <ul class="mt-6 grid grid-cols-3 gap-3 sm:grid-cols-4 lg:grid-cols-6">
        @foreach ($fish as $fishItem)
            <li class="aspect-square overflow-hidden rounded bg-aqua">
                @if ($fishItem->collected)
                    <form method="POST"
                          action="{{ route('account.fishdex.badge', $fishItem) }}"
                          data-badge-fish-form
                          class="h-full">
                        @csrf
                        <input type="hidden" name="badge_slot" value="" data-badge-slot-input>

                        <button type="submit"
                                disabled
                                title="{{ $fishItem->name }}"
                                aria-label="Equip {{ $fishItem->name }} in the selected badge slot"
                                class="h-full w-full disabled:cursor-not-allowed">
                            <img src="{{ asset('storage/' . $fishItem->image_path) }}"
                                 alt="{{ $fishItem->name }}"
                                 data-still
                                 data-unflip-on-error
                                 class="h-full w-full object-contain -scale-x-100">
                        </button>
                    </form>
                @else
                    <img src="{{ asset('images/fish/fish-question.png') }}"
                         alt="Undiscovered fish"
                         title="{{ $fishItem->requirement() }}"
                         class="h-full w-full bg-[#F4F4F6] object-contain p-3">
                @endif
            </li>
        @endforeach
    </ul>
</x-account.profile-layout>

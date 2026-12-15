<x-account.profile-layout :user="$user" active="fishdex" title="Fishdex | CleanSea">
    <h2 class="sr-only">Fishdex</h2>

    <p>Find all the fish you've collected here!</p>
    <p>Hover over a fish to see their name or hover over a fish you haven't unlocked yet to see the unlock requirements.</p>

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
            <li>
                <figure class="flex h-full flex-col gap-2">
                    <div class="aspect-square overflow-hidden rounded bg-aqua">
                        @if ($fishItem->collected)
                            <img src="{{ asset('storage/' . $fishItem->image_path) }}"
                                 alt=""
                                 class="h-full w-full object-cover">
                        @else
                            <img src="{{ asset('images/fish/fish-question.png') }}"
                                 alt=""
                                 class="h-full w-full bg-[#F4F4F6] object-contain p-3">
                        @endif
                    </div>
                    <figcaption class="text-sm leading-snug">
                        @if ($fishItem->collected)
                            <span class="font-semibold">{{ $fishItem->name }}</span>
                        @else
                            <span class="font-semibold">Undiscovered fish</span>
                            <span class="block">{{ $fishItem->requirement() }}</span>
                        @endif
                    </figcaption>
                </figure>
            </li>
        @endforeach
    </ul>

    <div class="mt-6 [&_a]:!bg-white [&_a]:!text-ink [&_span]:!bg-white [&_span]:!text-ink [&_p]:!text-mist [&_p_span]:!bg-transparent [&_p_span]:!text-mist [&_[aria-current]_span]:!bg-aqua">
        {{ $fish->links() }}
    </div>
</x-account.profile-layout>

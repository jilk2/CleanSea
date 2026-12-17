<x-account.profile-layout :user="$user" active="fishdex" title="Fishdex | CleanSea">
    <h2 class="sr-only">Fishdex</h2>

    <div class="flex items-start justify-between gap-4">
        <p class="font-semibold, text-lg">Find all the fish you've collected here!</p>
        <button type="button"
                x-data
                x-on:click="$dispatch('open-modal', 'fishdex-info')"
                aria-label="Show Fishdex information"
                aria-haspopup="dialog"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mist font-mono text-xl font-bold text-ink transition-colors hover:bg-ink hover:text-mist">
            <span aria-hidden="true">?</span>
        </button>
    </div>

    <ul class="mt-6 grid grid-cols-3 gap-3 sm:grid-cols-4 lg:grid-cols-6">
        @foreach ($fish as $fishItem)
            <li class="aspect-square overflow-hidden rounded bg-aqua">
                @if ($fishItem->collected)
                    {{-- Without a selected badge slot, fishdex-badges.js opens the details instead of submitting. --}}
                    <form method="POST"
                          action="{{ route('account.fishdex.badge', $fishItem) }}"
                          data-badge-fish-form
                          data-fish-name="{{ $fishItem->name }}"
                          data-fish-modal="fish-{{ $fishItem->id }}"
                          class="h-full">
                        @csrf
                        <input type="hidden" name="badge_slot" value="" data-badge-slot-input>

                        <button type="submit"
                                disabled
                                title="{{ $fishItem->name }}"
                                aria-label="Show details of {{ $fishItem->name }}"
                                aria-haspopup="dialog"
                                class="h-full w-full transition-transform hover:scale-105 disabled:cursor-not-allowed">
                            <img src="{{ asset('storage/' . $fishItem->image_path) }}"
                                 alt="{{ $fishItem->name }}"
                                 data-still
                                 data-unflip-on-error
                                 class="h-full w-full object-contain -scale-x-100">
                        </button>
                    </form>
                @else
                    <button type="button"
                            x-data
                            x-on:click="$dispatch('open-modal', 'fish-{{ $fishItem->id }}')"
                            title="{{ $fishItem->requirement() }}"
                            aria-label="Show how to unlock this undiscovered fish"
                            aria-haspopup="dialog"
                            class="h-full w-full bg-mist p-3 transition-transform hover:scale-105">
                        <img src="{{ asset('images/fish/fish-question.png') }}"
                             alt=""
                             class="h-full w-full object-contain">
                    </button>
                @endif
            </li>
        @endforeach
    </ul>

    <div class="mt-6">
        {{ $fish->links() }}
    </div>

    @foreach ($fish as $fishItem)
        <x-modal name="fish-{{ $fishItem->id }}" maxWidth="md" bare centered focusable>
            <div class="relative w-full overflow-hidden rounded bg-white text-ink shadow-xl">
                <div @class(['flex h-44 items-center justify-center p-4', 'bg-aqua' => $fishItem->collected, 'bg-mist' => ! $fishItem->collected])>
                    @if ($fishItem->collected)
                        <img src="{{ asset('storage/' . $fishItem->image_path) }}"
                             alt=""
                             data-still
                             data-unflip-on-error
                             class="h-full w-auto object-contain -scale-x-100">
                    @else
                        <img src="{{ asset('images/fish/fish-question.png') }}" alt="" class="h-24 w-24 object-contain">
                    @endif
                </div>

                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="absolute right-3 top-3 rounded bg-white/80 p-2 text-ink transition-colors hover:bg-ink hover:text-mist"
                        aria-label="Close">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                    </svg>
                </button>

                <div class="p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-mono text-2xl font-bold leading-tight">
                            {{ $fishItem->collected ? $fishItem->name : 'Undiscovered fish' }}
                        </h2>
                        <span @class([
                            'rounded px-2.5 py-1 text-sm font-semibold',
                            'bg-ocean text-mist' => $fishItem->collected,
                            'border border-ocean/30 text-ink-muted' => ! $fishItem->collected,
                        ])>
                            {{ $fishItem->collected ? 'Collected' : 'Not collected yet' }}
                        </span>
                    </div>

                    {{-- The description stays hidden until the fish is found, so it does not give the fish away. --}}
                    <p class="mt-4 whitespace-pre-line text-base leading-7">{{ $fishItem->collected ? $fishItem->description : 'Collect this fish to find out what it is and read more about it.' }}</p>

                    <p class="mt-5 border-l-4 border-aqua pl-3 text-base leading-7">
                        <span class="font-semibold">How to unlock:</span> {{ $fishItem->requirement() }}
                    </p>
                </div>
            </div>
        </x-modal>
    @endforeach

    <x-modal name="fishdex-info" maxWidth="md" bare centered focusable>
        <div class="relative w-full overflow-hidden rounded border-2 border-ink bg-ocean p-6 text-mist shadow-xl">
            <button type="button"
                    x-on:click="$dispatch('close')"
                    class="absolute right-3 top-3 shrink-0 rounded p-2 text-mist transition-colors hover:bg-white/10"
                    aria-label="Close">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 0 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 0 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                </svg>
            </button>

            <div class="pr-10">
                <h2 class="font-mono text-2xl font-bold leading-tight">Fishdex information</h2>
                <p class="mt-4 text-base leading-7">Press/Click on a fish to read more about it and see how to unlock it.</p>
                <p class="mt-3 text-base leading-7">To equip a fish as a badge, first choose a badge slot, then choose the fish you want to equip.</p>
            </div>
        </div>
    </x-modal>
</x-account.profile-layout>

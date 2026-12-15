<x-account.profile-layout :user="$user" active="fishdex" title="Fishdex | CleanSea">
    <h2 class="sr-only">Fishdex</h2>

    <p>Find all the fish you've collected here! Below every fish you haven't found yet, you can read how to unlock it.</p>

    {{-- The name and the unlock requirement are written out, so they don't depend on hovering with a mouse. --}}
    <ul class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        @foreach ($fish as $fishItem)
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

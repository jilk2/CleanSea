<x-account.profile-layout :user="$user" active="fishdex" title="Fishdex | CleanSea">
    <h2 class="sr-only">Fishdex</h2>

    <p>Find all the fish you've collected here!</p>
    <p>Hover over a fish for more info.</p>

    <ul class="mt-6 grid grid-cols-3 gap-3 sm:grid-cols-4 lg:grid-cols-6">
        @foreach ($fish as $fishItem)
            <li class="aspect-square overflow-hidden rounded bg-aqua">
                @if ($fishItem->collected)
                    <img src="{{ asset('storage/' . $fishItem->image_path) }}"
                         alt="{{ $fishItem->name }}"
                         title="{{ $fishItem->name }}"
                         class="h-full w-full object-cover">
                @else
                    <img src="{{ asset('images/fish/fish-question.png') }}"
                         alt="Undiscovered fish"
                         class="h-full w-full bg-[#F4F4F6] object-contain p-3">
                    <img src="{{ asset('storage/images/fish-question.png') }}" alt="Undiscovered fish"
                        title="{{ $fishItem->requirement() }}" class="h-full w-full object-cover">
                @endif
            </li>
        @endforeach
    </ul>
</x-account.profile-layout>

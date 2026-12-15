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
                         title="{{ $fishItem->requirement() }}"
                         class="h-full w-full bg-[#F4F4F6] object-contain p-3">
                @endif
            </li>
        @endforeach
    </ul>

    <div class="mt-6 [&_a]:!bg-white [&_a]:!text-ink [&_span]:!bg-white [&_span]:!text-ink [&_p]:!text-mist [&_p_span]:!bg-transparent [&_p_span]:!text-mist [&_[aria-current]_span]:!bg-aqua">
        {{ $fish->links() }}
    </div>
</x-account.profile-layout>

@props(['user', 'active' => 'info', 'title' => 'Profile | CleanSea'])

@php
    $tabs = [
        'info' => ['label' => 'Info', 'route' => 'account'],
        'fishdex' => ['label' => 'Fishdex', 'route' => 'account.fishdex'],
    ];
@endphp

{{-- The profile pages: the member's details on the left, and the Info and Fishdex tabs on the right. --}}
<x-layout :title="$title">
    <div class="page">
        <div class="mx-auto flex max-w-5xl flex-col gap-8 md:flex-row md:gap-12">
            <aside class="flex flex-col items-center gap-4 md:w-56 md:shrink-0" aria-label="Your profile">
                <div class="flex items-center gap-3">
                    <h1 class="font-mono text-2xl font-bold">{{ $user->display_name ?: $user->name }}</h1>
                </div>

                <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data">
                    @csrf
                    <label for="profile_image" class="group relative block cursor-pointer">
                        <img src="{{ $user->image_path
            ? asset('storage/' . $user->image_path)
            : asset('images/profile-placeholder.png') }}"
                             alt="{{ $user->display_name ?: $user->name }} profile picture"
                             class="h-44 w-44 rounded-full border-[3px] border-ink object-cover">

                        <span class="pointer-events-none absolute inset-0 flex items-center justify-center rounded-full bg-ink/75 px-4 text-center text-sm font-semibold text-mist opacity-0 transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">
            Click to choose a new profile picture
        </span>

                        <input id="profile_image"
                               name="profile_image"
                               type="file"
                               accept="image/jpeg,image/png,image/webp"
                               aria-label="Click to choose a new profile picture"
                               aria-describedby="profile_image-hint"
                               class="sr-only"
                               onchange="this.form.submit()">
                    </label>
                    {{-- Choosing a file uploads it at once, so say so beforehand (WCAG 3.2.2). --}}
                    <p class="mt-2 max-w-44 text-center text-sm text-ink-muted" id="profile_image-hint">
                        Click the picture to choose a new one. It is uploaded right away.
                    </p>
                    <x-input-error class="mt-2" :messages="$errors->get('profile_image')" />
                </form>

                <div class="flex gap-3" aria-label="Fish badges">
                    @foreach (range(1, 3) as $badgeSlot)
                        @php
                            $equippedFish = $user->fish->first(
                                fn ($fishItem) => (int) $fishItem->pivot->badge_slot === $badgeSlot
                            );
                        @endphp

                        @if ($active === 'fishdex')
                            <button type="button"
                                    aria-label="Select badge slot {{ $badgeSlot }}"
                                    aria-pressed="false"
                                    data-badge-slot="{{ $badgeSlot }}"
                                    class="h-10 w-10 overflow-hidden rounded-full border-2 border-ink-muted ring-2 ring-transparent">
                                @if ($equippedFish)
                                    <img src="{{ asset('storage/' . $equippedFish->image_path) }}"
                                         alt="{{ $equippedFish->name }} badge"
                                         data-still
                                         class="h-full w-full object-contain -scale-x-100">
                                @else
                                    <span class="sr-only">Empty badge slot {{ $badgeSlot }}</span>
                                @endif
                            </button>
                        @else
                            <span class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border-2 border-ink-muted">
                                @if ($equippedFish)
                                    <img src="{{ asset('storage/' . $equippedFish->image_path) }}"
                                         alt="{{ $equippedFish->name }} badge"
                                         data-still
                                         class="h-full w-full object-contain -scale-x-100">
                                @else
                                    <span class="sr-only">Empty badge slot {{ $badgeSlot }}</span>
                                @endif
                            </span>
                        @endif
                    @endforeach
                </div>

                <p class="text-base">Member since {{ $user->created_at->format('d-m-Y') }}</p>

                <a href="{{ route('profile.edit') }}" class="btn-primary">Edit profile information</a>
            </aside>

            <div class="min-w-0 flex-1">
                <nav class="relative z-10 -mb-0.5 flex gap-1" aria-label="Profile sections">
                    @foreach ($tabs as $key => $tab)
                        <a href="{{ route($tab['route']) }}"
                           @class([
                               'relative rounded-t border-2 border-ink px-8 py-2 font-mono text-base font-bold text-mist transition-colors',
                               'z-20 border-b-0 bg-ocean pb-[calc(0.5rem+2px)]' => $active === $key,
                               'bg-ocean-dark hover:bg-ocean' => $active !== $key,
                           ])
                           @if ($active === $key) aria-current="page" @endif>
                            {{ $tab['label'] }}
                        </a>
                    @endforeach
                </nav>

                <section class="on-dark rounded rounded-tl-none border-2 border-ink bg-ocean p-6 text-base text-mist">
                    {{ $slot }}
                </section>
            </div>
        </div>

        {{-- The fish this member has unlocked, swimming in their own tank. --}}
        <section class="on-dark relative mx-auto mt-8 h-48 max-w-5xl overflow-hidden rounded border-2 border-ink md:h-64" aria-label="Your fish tank"
                 x-data="pausableAnimation" x-bind:class="{ 'animations-paused': paused }">
            <img src="{{ asset('images/fish-ocean.gif') }}" alt="" class="absolute inset-0 h-full w-full object-cover" data-animated>

            <x-swimming-fish :fish="$user->fish" />

            <x-animation-toggle class="absolute right-3 top-3 z-10" />
        </section>
    </div>
</x-layout>

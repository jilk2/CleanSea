<x-layout>

    <x-slot name="title">
        {{ $article->title }} | CleanSea
    </x-slot>

    @php($donateUrl = route('donate.create', ['project' => $article->project_id, 'article' => $article->id]))

    <article class="bg-mist pb-16">
        <header>
            <img
                src="{{ asset($article->image_path) }}"
                alt=""
                class="h-56 w-full object-cover md:h-72"
            />

            <div class="relative z-10 mx-auto -mt-12 max-w-3xl px-4 md:-mt-16">
                <div class="card">
                    <div class="flex flex-col gap-4 border-b-[3px] border-ink pb-4 sm:flex-row sm:items-start">
                        <div class="flex flex-col items-start gap-3">
                            <p class="font-mono text-base font-bold leading-tight text-ocean">
                                {{ $article->project?->region }},
                                <br>
                                {{ $article->project?->country }}
                            </p>

                            @if ($unlockableFish->isNotEmpty())
                                <div class="w-fit max-w-56 rounded bg-white p-3">
                                    <p class="text-xs font-semibold uppercase tracking-wide text-ocean">Unlockable fish</p>

                                    <ul class="mt-2 flex flex-wrap gap-2">
                                        @foreach ($unlockableFish as $fish)
                                            <li class="group relative" tabindex="0">
                                                @if ($collectedFishIds->contains($fish->id))
                                                    <img src="{{ asset('storage/' . $fish->image_path) }}"
                                                         alt="{{ $fish->name }}"
                                                         class="h-[30px] w-[30px] roundedobject-cover">
                                                @else
                                                    <img src="{{ asset('images/fish/fish-question.png') }}"
                                                         alt="Undiscovered fish: {{ $fish->requirement() }}"
                                                         class="h-[30px] w-[30px] rounded bg-[#F4F4F6] object-contain p-0.5">
                                                @endif

                                                <span class="pointer-events-none absolute bottom-full left-0 z-20 mb-1 whitespace-nowrap rounded bg-ink px-2 py-1 text-xs font-semibold text-mist opacity-0 shadow-md transition-opacity group-hover:opacity-100 group-focus:opacity-100" aria-hidden="true">
                                                    {{ $collectedFishIds->contains($fish->id) ? $fish->name : $fish->requirement() }}
                                                </span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>

                        <time class="text-sm text-ink-muted" datetime="{{ $article->created_at->toDateString() }}">
                            {{ $article->created_at->format('d F Y') }}
                        </time>

                        <div class="sm:ml-auto sm:w-1/2">
                            <p class="text-sm" id="initiative-goal">
                                Initiative goal: {{ number_format($article->project?->target_amount ?? 0) }} kg
                            </p>

                            <div class="mt-1 flex items-center gap-2">
                                <progress
                                    value="{{ $article->project?->progress ?? 0 }}"
                                    max="100"
                                    aria-labelledby="initiative-goal"
                                    class="h-3 w-full overflow-hidden rounded border border-ocean
                                    [&::-webkit-progress-bar]:bg-white
                                    [&::-webkit-progress-value]:bg-ocean
                                    [&::-moz-progress-bar]:bg-ocean"
                                ></progress>

                                <span class="text-sm font-semibold">
                                    {{ $article->project?->progress ?? 0 }}%
                                </span>
                            </div>
                        </div>
                    </div>

                    <h1 class="mt-6 page-title text-2xl sm:text-3xl">{{ $article->title }}</h1>
                    <p class="mt-4 whitespace-pre-line text-lg leading-8">{{ $article->summary }}</p>

                    <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('updates.index') }}" class="btn-primary">
                            Back to updates
                        </a>

                        <x-donate-button :href="$donateUrl">Donate to this location</x-donate-button>
                    </div>
                </div>
            </div>
        </header>

        <section class="mx-auto mt-10 max-w-3xl px-4" aria-label="Article">
            <p class="whitespace-pre-line text-base leading-8">{{ $article->text }}</p>

            <div class="mt-12 flex flex-col items-center">
                <x-donate-button :href="$donateUrl">Donate to this location</x-donate-button>

                <h2 class="mt-10 mb-4 font-mono text-xl font-bold text-ink">Share this project</h2>
                <x-share-buttons :url="route('updates.show', $article)" :title="$article->title" />
            </div>
        </section>
    </article>
</x-layout>

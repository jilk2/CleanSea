<x-layout>

    <x-slot name="title">
        {{ $article->title }}
    </x-slot>

    <main class="min-h-screen bg-[#f4f4f4] pb-16 font-mono text-[#003a5c]">

        <header>

            <img
                src="{{ asset($article->image_path) }}"
                alt="{{ $article->title }}"
                class="h-44 w-full rounded-sm object-cover"
            />

            <div class="relative z-10 mx-auto -mt-10 max-w-xl bg-[#f4f4f4] px-6 pt-5 md:-mt-14">

                <div class="flex items-start gap-4 border-b border-[#003a5c]/40 pb-4">

                    <div class="shrink-0">
                        <p class="text-sm font-semibold leading-tight text-[#00c8e0]">
                            {{ 	$article->project?->region }},
                            <br>
                            {{ $article->project?->country }}
                        </p>
                    </div>

                    <time class="text-xs leading-tight">
                        {{ $article->created_at->format('d F Y') }}
                    </time>

                    <div class="ml-auto w-1/2">

                        <p class="text-[10px]">
                            Initiative Goal: {{ number_format($article->project?->target_amount ?? 0) }} kg
                        </p>

                        <div class="progress-container mt-1 flex items-center gap-2">

                            <progress
                                value="{{ $article->project?->progress ?? 0 }}"
                                max="100"
                                class="h-3 w-full overflow-hidden rounded-sm border border-[#003a5c]
                                [&::-webkit-progress-bar]:bg-white
                                [&::-webkit-progress-value]:bg-[#003a5c]
                                [&::-moz-progress-bar]:bg-[#003a5c]"
                            ></progress>

                            <span class="text-[10px]">
                                {{ $article->project?->progress ?? 0 }}%
                            </span>

                        </div>
                    </div>
                </div>

                <h1 class="mt-8 text-2xl font-bold leading-snug">{{ $article->title }}</h1>
                <p class="whitespace-pre-line text-xs leading-relaxed">{{ $article->summary }}</p>

                <div class="mt-8 flex items-center justify-between gap-3">

                    <a href="{{ route('updates.index') }}" class="inline-flex items-center gap-8 rounded-sm bg-[#003a5c] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#00507f]">
                        Back to Updates
                    </a>

                    <a href="{{ route('donate.create', ['project' => $article->project_id, 'article' => $article->id]) }}" class="inline-flex items-center gap-8 rounded-sm bg-[#00d4e8] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        Donate to this location
                    </a>

                </div>
            </div>
        </header>

        <section class="information-section mx-auto mt-14 max-w-xl px-6">

            <p class="whitespace-pre-line text-xs leading-relaxed">{{ $article->text }}</p>

            <div class="mt-16 text-center">

                <a href="{{ route('donate.create', ['project' => $article->project_id, 'article' => $article->id]) }}" class="inline-flex items-center gap-6 rounded-sm bg-[#00d4e8] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                    Donate to this location
                </a>

            </div>
        </section>
    </main>
</x-layout>

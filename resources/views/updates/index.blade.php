<x-layout title="Updates">
    <main class="min-h-screen bg-[#f4f4f4] px-4 py-6 font-mono text-[#003a5c]">
        <form action="{{ url()->current() }}" method="GET"
              class="mx-auto grid max-w-6xl gap-8 lg:grid-cols-[150px_1fr]">

            <aside class="space-y-5 text-xs lg:pt-28">
                <div>
                    <h2 class="border-b-2 border-[#003a5c] pb-1 text-sm font-bold">Countries</h2>
                    <ul class="mt-2 space-y-1">
                        @foreach ($countries as $country => $total)
                            <li>
                                <a href="{{ request()->fullUrlWithQuery(['country' => request('country') === $country ? null : $country, 'page' => null]) }}"
                                   class="underline hover:text-[#00a5b8] {{ request('country') === $country ? 'font-bold text-[#00a5b8]' : '' }}">
                                    {{ $country }} ({{ $total }})
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <input type="hidden" name="country" value="{{ request('country') }}">
                </div>

                @foreach (['region' => ['Region', $regions], 'status' => ['Status', $statuses]] as $field => [$label, $options])
                    <details open class="group">
                        <summary class="flex cursor-pointer list-none justify-between border-b-2 border-[#003a5c] pb-1 text-sm font-bold">
                            {{ $label }}
                            <span class="rotate-180 group-open:rotate-0">^</span>
                        </summary>

                        <div class="mt-3 space-y-3">
                            @foreach ($options as $option)
                                <label class="flex cursor-pointer items-center gap-2">
                                    <input type="checkbox" name="{{ $field }}[]" value="{{ $option }}"
                                           @checked(in_array($option, (array) request($field)))
                                           onchange="this.form.submit()"
                                           class="h-4 w-4 rounded border-[#003a5c] accent-[#003a5c]">
                                    {{ $option }}
                                </label>
                            @endforeach
                        </div>
                    </details>
                @endforeach

                <a href="{{ url()->current() }}" class="inline-block underline">Clear filters</a>
            </aside>

            <div>
                <h1 class="text-4xl font-bold uppercase md:text-5xl">Updates</h1>

                <div class="relative mt-4 max-w-56">
                    <label for="search" class="sr-only">Search updates</label>
                    <input type="search" id="search" name="search" value="{{ request('search') }}"
                           placeholder="Search..."
                           class="w-full rounded-xl bg-[#ece6f0] py-3 pl-4 pr-11 text-xs focus:outline-none focus:ring-1 focus:ring-[#003a5c]">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2" aria-label="Search">⌕</button>
                </div>

                <section class="mt-2 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 lg:gap-12">
                    @forelse ($articles as $article)

                        <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">

                            <header>
                                <img
                                    src="{{ asset('images/' . $article->image_path) }}"
                                    alt="{{ $article->title }}"
                                    class="h-44 w-full rounded-sm object-cover"
                                />

                                <h2 class="mt-4 px-1 text-base font-bold leading-snug">
                                    {{ $article->title }}
                                </h2>
                            </header>

                            <hr class="mx-1 my-4 border-white/60">

                            <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                                {{ Str::limit($article->summary, 180) }}
                            </p>

                            <a
                                href="{{ route('updates.show', $article->id) }}"
                                class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]"
                            >
                                More details

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-4 w-4"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="2">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M5 12h14m-6-7 7 7-7 7" />
                                </svg>
                            </a>

                        </article>
                    @empty
                        <p class="col-span-full text-sm">No projects found.</p>
                    @endforelse
                </section>

                <div class="mt-10">
                    {{ $articles->links() }}
                </div>
            </div>
        </form>
    </main>
</x-layout>

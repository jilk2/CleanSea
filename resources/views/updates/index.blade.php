<x-layout title="Updates | CleanSea">
    <div class="page">
        <div class="mx-auto max-w-6xl">
            <h1 class="page-title">Updates</h1>

            <form action="{{ url()->current() }}" method="GET" class="mt-8 grid gap-8 lg:grid-cols-[13rem_1fr]">

                <aside class="space-y-6" aria-label="Filters">
                    {{-- Ticking a box reloads the page, so say so beforehand (WCAG 3.2.2). --}}
                    <p class="form-hint">The list of updates changes as soon as you choose a filter.</p>

                    <div>
                        <h2 class="border-b-[3px] border-ink pb-1 font-mono text-lg font-bold">Countries</h2>
                        <ul class="mt-3 space-y-2">
                            @foreach ($countries as $country => $total)
                                @php($isActiveCountry = request('country') === $country)
                                <li>
                                    <a href="{{ request()->fullUrlWithQuery(['country' => $isActiveCountry ? null : $country, 'page' => null]) }}"
                                       @class(['text-base underline underline-offset-4 hover:text-ocean-dark', 'font-bold text-ocean' => $isActiveCountry, 'text-ink' => ! $isActiveCountry])
                                       @if ($isActiveCountry) aria-current="true" @endif>
                                        {{ $country }} ({{ $total }})
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <input type="hidden" name="country" value="{{ request('country') }}">
                    </div>

                    @foreach (['region' => ['Region', $regions], 'status' => ['Status', $statuses]] as $field => [$label, $options])
                        <details open class="group">
                            <summary class="flex cursor-pointer list-none items-center justify-between border-b-[3px] border-ink pb-1 font-mono text-lg font-bold">
                                {{ $label }}
                                <svg class="h-5 w-5 transition-transform group-open:rotate-180" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </summary>

                            <div class="mt-3 space-y-3">
                                @foreach ($options as $option)
                                    <label class="flex cursor-pointer items-center gap-3 text-base">
                                        <input type="checkbox" name="{{ $field }}[]" value="{{ $option }}"
                                               @checked(in_array($option, (array) request($field)))
                                               onchange="this.form.submit()"
                                               class="h-5 w-5 rounded border-ink/60 text-ocean focus:ring-ocean">
                                        {{ $option }}
                                    </label>
                                @endforeach
                            </div>
                        </details>
                    @endforeach

                    @auth
                        <div>
                            <h2 class="border-b-[3px] border-ink pb-1 font-mono text-lg font-bold">Favorites</h2>

                            <label class="mt-3 flex cursor-pointer items-center gap-3 text-base">
                                <input type="checkbox" name="favorites" value="1"
                                       @checked(request()->boolean('favorites'))
                                       onchange="this.form.submit()"
                                       class="h-5 w-5 rounded border-ink/60 text-ocean focus:ring-ocean">
                                Only my favorites
                            </label>
                        </div>
                    @endauth

                    <a href="{{ url()->current() }}" class="link inline-block">Clear filters</a>
                </aside>

                <div>
                    <div class="relative max-w-sm">
                        <label for="search" class="sr-only">Search updates</label>
                        <input type="search" id="search" name="search" value="{{ request('search') }}"
                               placeholder="Search updates..."
                               class="form-input pr-12">
                        <button type="submit" class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r text-ocean hover:text-ocean-dark" aria-label="Search">
                            <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>

                    <section class="mt-6 grid grid-cols-1 gap-8 sm:grid-cols-2 xl:grid-cols-3" aria-label="Articles">
                        @forelse ($articles as $article)
                            <article class="card-dark flex flex-col p-4 sm:p-4">
                                <img
                                    src="{{ asset($article->image_path) }}"
                                    alt=""
                                    class="h-44 w-full rounded object-cover"
                                />

                                <h2 class="mt-4 font-mono text-lg font-bold leading-snug">
                                    {{ $article->title }}
                                </h2>

                                <hr class="my-4 border-mist/60">

                                <p class="flex-1 text-base leading-relaxed">
                                    {{ Str::limit($article->summary, 180) }}
                                </p>

                                <a href="{{ route('updates.show', $article->id) }}" class="btn-light mt-5 justify-between">
                                    More details<span class="sr-only">: {{ $article->title }}</span>
                                    <x-arrow-icon />
                                </a>
                            </article>
                        @empty
                            <p class="col-span-full text-base">No projects found.</p>
                        @endforelse
                    </section>

                    <div class="mt-10">
                        {{ $articles->links() }}
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layout>

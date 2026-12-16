<x-layout>

    {{-- Hero --}}

    <section class="on-dark relative h-96 overflow-hidden md:h-[32rem]" x-data="pausableAnimation" x-bind:class="{ 'animations-paused': paused }">
        @guest
            <img src="{{ asset('images/fish-ocean.gif') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
        @endguest
        @auth
            <img src="{{ asset('images/fish-ocean.gif') }}" alt="" class="absolute inset-0 h-full w-full object-cover" data-animated>
        @endauth
        <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-ink/20 to-transparent"></div>

        <x-swimming-fish :fish="$unlockedFish" />

        @auth
            <x-animation-toggle class="absolute right-4 top-4 z-10" />
        @endauth

        <div class="on-dark relative mx-auto flex h-full max-w-6xl flex-col justify-end gap-5 px-5 pb-10">
            @guest
            <h1 class="max-w-2xl font-mono text-3xl font-bold leading-tight text-mist sm:text-5xl">
                Together we clean our oceans of plastic.
            </h1>
            @endguest

            @auth
                          <h1 class="max-w-2xl font-mono text-3xl font-bold leading-tight text-mist sm:text-5xl">
                CleanSea
            </h1>
            @endauth
            <x-donate-button :href="route('donate.create')" class="self-start">Donate to CleanSea</x-donate-button>
        </div>

        {{-- Fishdex teaser in the bottom right corner of the hero. --}}
        <aside class="absolute bottom-6 right-6 hidden h-64 w-48 flex-col rounded border-2 border-ink bg-mist/20 p-4 text-white shadow-md md:flex" aria-label="Fishdex">
            <h2 class="font-mono text-lg font-bold">Collect them all!</h2>
            @auth
                <p class="mt-1 text-sm ">Every step you take to clean the sea, attracts new fish to your CleanSea™.</p>
            @endauth
            @guest
                <p class="mt-1 text-sm">Make an account, help clean the ocean and collect fish in your own Fishdex.</p>
                <a href="{{ route('register') }}"
                   class="group mt-auto inline-flex items-center gap-1 self-start text-sm font-semibold text-white underline decoration-white/40 underline-offset-4 transition-colors hover:decoration-white focus-visible:decoration-white">
                    Create an account
                </a>
            @endguest
        </aside>
    </section>

    {{-- Ocean plastic statistics --}}
    <section class="border-b-2 border-ocean bg-[#f4f4f6] px-5 py-8 text-ink" aria-labelledby="statistics-heading">
        <div class="mx-auto max-w-6xl">
            <h2 id="statistics-heading" class="sr-only">Ocean plastic in numbers</h2>

            <dl class="flex flex-col text-center lg:flex-row">
                @foreach ([
                    ['70M+ kg', 'of trash removed from the environment so far'],
                    ['2-5%', 'of riverine plastic emissions stopped worldwide'],
                    ['~80%', 'of riverine plastic pollution comes from only 1,000 rivers'],
                    ['90%', 'of floating ocean plastic cleaned up by 2040: the goal'],
                ] as [$figure, $description])
                    <div class="flex flex-1 flex-col gap-1 px-6 py-4">
                        <dt class="order-2 text-base leading-6">{{ $description }}</dt>
                        <dd class="order-1 font-mono text-3xl font-bold text-ocean">{{ $figure }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- About us --}}
    <section class="bg-mist px-5 py-16 md:py-20" aria-labelledby="about-heading">
        <div class="mx-auto max-w-6xl">
            <h2 id="about-heading" class="section-title mb-10">About us</h2>

            <div class="grid gap-10 md:grid-cols-12 md:gap-12">
                <div class="relative aspect-[4/3] md:col-span-5 md:aspect-auto md:min-h-96">
                    <img src="{{ asset('images/about.png') }}" alt="Volunteers cleaning the beach" class="absolute inset-0 h-full w-full rounded object-cover">
                </div>

                <div class="flex flex-col justify-center md:col-span-7 lg:col-span-6 lg:col-start-7">
                    <p class="max-w-prose text-lg leading-8 text-ink">
                        CleanSea is a non-profit organization dedicated to reducing plastic pollution in oceans and rivers around the world. Founded with the mission of protecting marine ecosystems, CleanSea develops innovative technologies to collect plastic waste before it can cause further damage to the environment. The organization works together with volunteers, researchers and local communities to create cleaner waterways and protect marine wildlife. Its ultimate goal is to build a future where our oceans are free from plastic pollution and marine life can thrive in a healthy environment.
                    </p>

                    <div class="mt-10 flex flex-col gap-4 border-t border-ink/15 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="font-mono text-xl font-bold">Donate to CleanSea</h3>
                            <p class="text-base text-ink-muted">Support our projects</p>
                        </div>
                        <x-donate-button :href="route('donate.create')" class="self-start sm:self-auto">Donate</x-donate-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Latest projects --}}
    <section class="on-dark bg-ocean px-5 py-16 text-mist md:py-20" aria-labelledby="projects-heading">
        <div class="mx-auto max-w-6xl">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4 border-b-[3px] border-mist pb-3">
                <h2 id="projects-heading" class="font-mono text-2xl font-bold">
                    Latest projects
                </h2>

                <a href="{{ route('updates.index') }}" class="btn-light btn-sm">
                    All updates
                    <x-arrow-icon />
                </a>
            </div>

            @if ($latestProjects->isEmpty())
                <p class="text-base">New projects are coming soon.</p>
            @else
                <div
                    x-data="{ active: 0, total: {{ $latestProjects->count() }} }"
                    role="region"
                    aria-roledescription="carousel"
                    aria-label="Latest projects"
                    @keydown.arrow-left="active = (active - 1 + total) % total"
                    @keydown.arrow-right="active = (active + 1) % total"
                >
                    <div class="overflow-hidden">
                        <ul class="flex transition-transform duration-500 ease-in-out" :style="`transform: translateX(-${active * 100}%)`">
                            @foreach ($latestProjects as $project)
                                <li
                                    class="w-full shrink-0"
                                    aria-roledescription="slide"
                                    aria-label="{{ $loop->iteration }} of {{ $loop->count }}: {{ $project->name }}"
                                    :aria-hidden="(active !== {{ $loop->index }}).toString()"
                                    :inert="active !== {{ $loop->index }}"
                                >
                                    <div class="grid items-center gap-8 md:grid-cols-12 md:gap-12">
                                        <img src="{{ asset($project->latestArticle->image_path) }}" alt="" class="aspect-[4/3] w-full rounded object-cover md:col-span-6">

                                        <div class="flex flex-col gap-4 md:col-span-6 lg:col-span-5">
                                            <h3 class="font-mono text-2xl font-bold leading-tight sm:text-3xl">{{ $project->name }}</h3>
                                            <p class="text-base font-semibold text-aqua">
                                                {{ $project->country }} &middot; {{ $project->status }}
                                            </p>
                                            <p class="text-base leading-7 text-mist/85">{{ $project->latestArticle->summary }}</p>
                                            <a href="{{ route('updates.show', $project->latestArticle) }}" class="self-start font-semibold text-mist underline decoration-aqua decoration-2 underline-offset-[6px] hover:text-aqua">
                                                Read the latest update<span class="sr-only">: {{ $project->latestArticle->title }}</span>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($latestProjects->count() > 1)
                        <div class="mt-10 flex items-center justify-between gap-4 border-t border-mist/20 pt-5">
                            <div class="flex gap-5">
                                @foreach ($latestProjects as $project)
                                    <button
                                        type="button"
                                        class="flex min-h-11 min-w-8 items-end justify-center border-b-2 pb-2 font-mono text-sm transition-colors"
                                        :class="active === {{ $loop->index }} ? 'border-aqua text-mist' : 'border-transparent text-mist/60 hover:text-mist'"
                                        :aria-current="(active === {{ $loop->index }}).toString()"
                                        aria-label="Show {{ $project->name }}"
                                        @click="active = {{ $loop->index }}"
                                    >{{ $loop->iteration }}</button>
                                @endforeach
                            </div>

                            <div class="flex gap-2">
                                <button type="button" class="flex h-11 w-11 items-center justify-center rounded border border-mist/40 transition-colors hover:border-mist hover:bg-mist hover:text-ocean" aria-label="Previous project" @click="active = (active - 1 + total) % total">
                                    <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.832 10l3.938 3.71a.75.75 0 1 1-1.04 1.08l-4.5-4.25a.75.75 0 0 1 0-1.08l4.5-4.25a.75.75 0 0 1 1.06.02Z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <button type="button" class="flex h-11 w-11 items-center justify-center rounded border border-mist/40 transition-colors hover:border-mist hover:bg-mist hover:text-ocean" aria-label="Next project" @click="active = (active + 1) % total">
                                    <svg class="h-6 w-6" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>

    {{-- Latest donors and their badges --}}
    <section class="on-dark border-t border-mist/30 bg-ocean-dark px-5 py-10 text-mist" aria-labelledby="latest-donors-heading">
        <h2 id="latest-donors-heading" class="mb-5 text-center font-mono text-xl font-bold">
            Latest donors
        </h2>

        <ul class="mx-auto flex max-w-5xl flex-col items-stretch justify-around gap-2 md:flex-row">
            @forelse ($latestDonors as $donor)
                <li class="flex w-full flex-col items-center gap-1 md:flex-1">
                    <div class="grid w-full grid-cols-[1fr_auto_1fr] items-center gap-2 text-center text-lg">
                        <span class="h-2 w-2 justify-self-end rounded-full bg-aqua" aria-hidden="true"></span>
                        <span>{{ $donor->name }} {{ $donor->surname }}</span>
                        <span class="h-2 w-2" aria-hidden="true"></span>
                    </div>

                    <div class="flex gap-2" role="group" aria-label="Fish badges for {{ $donor->name }} {{ $donor->surname }}">
                        @foreach (range(1, 3) as $badgeSlot)
                            @php
                                $equippedFish = $donor->fish->first(
                                    fn ($fishItem) => (int) $fishItem->pivot->badge_slot === $badgeSlot
                                );
                            @endphp

                            <span class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border-2 border-mist bg-aqua">
                                @if ($equippedFish)
                                    <img src="{{ asset('storage/' . $equippedFish->image_path) }}"
                                         alt="{{ $equippedFish->name }} badge"
                                         data-still
                                         class="h-full w-full object-contain -scale-x-100 ">
                                @else
                                    <span class="sr-only">Empty badge slot {{ $badgeSlot }}</span>
                                @endif
                            </span>
                        @endforeach
                    </div>
                </li>
            @empty
                <li>Be the first to donate!</li>
            @endforelse
        </ul>
    </section>


    {{-- Employee quote, a random one on every page load --}}
    @if ($quote)
        <section class="bg-mist px-5 py-12" aria-labelledby="employee-quote-heading">
            <h2 id="employee-quote-heading" class="mb-6 text-center font-mono text-xl font-bold text-ocean">
                From the team
            </h2>

            <figure class="mx-auto grid max-w-4xl justify-items-center gap-x-6 gap-y-3 text-center md:grid-cols-[8rem_1fr] md:justify-items-start md:text-left">
                <img src="{{ $quote->imageUrl() }}" alt="" class="h-32 w-32 rounded object-cover md:row-span-2">
                <blockquote class="self-end text-lg leading-8">
                    "{{ $quote->quote }}"
                </blockquote>
                <figcaption>
                    <span class="font-bold">- {{ $quote->name }}</span>
                </figcaption>
            </figure>
        </section>
    @endif

</x-layout>

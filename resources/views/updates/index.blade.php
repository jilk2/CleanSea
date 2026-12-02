<x-layout title="Updates">
    <main class="min-h-screen bg-[#f4f4f4] px-4 py-10 font-mono text-[#003a5c]">
        <div class="mx-auto max-w-5xl">

            <h1 class="text-4xl font-bold uppercase tracking-tight md:text-5xl">UPDATES</h1>

            <form action="" method="GET" class="search-bar relative mt-5 max-w-xs">
                <label for="search" class="sr-only">Search updates:</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search..."
                    class="w-full rounded-sm border border-[#003a5c]/40 bg-white py-3 pl-4 pr-11 text-xs text-[#003a5c] placeholder-[#003a5c]/60 focus:border-[#003a5c] focus:outline-none focus:ring-1 focus:ring-[#003a5c]"
                >
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#003a5c] hover:text-[#00a5b8]">
                    <span class="sr-only">Search</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </button>
            </form>

            <section class="articles-container mt-8 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header1.png') }}" alt="Mangrove Restoration Project" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">Mangrove Restoration Project Underway in the Philippines</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        We've reached an incredible milestone: 2.5 million kilograms of plastic removed from our oceans and coastlines.
                        But this is only the beginning. Discover how we're working towards a cleaner ocean and what comes next in our mission.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header2.png') }}" alt="Bangkok Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">Bangkok Launches New Initiative to Fight River Plastic Pollution</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        For Sophie de Vries, working to protect our oceans is more than just a career. Growing up near the coast,
                        she witnessed the effects of plastic pollution firsthand.
                        Today, she's fighting to make sure future generations can experience the oceans the way she once did.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header3.png') }}" alt="Guatemala Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">Coastal Cleanup Project Begins in Guatemala</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        The city of Bangkok is taking a new step towards a cleaner ocean.
                        Every year, large amounts of plastic waste end up in Bangkok's waterways, eventually flowing into the sea.
                        The pollution threatens marine wildlife, damages coastal ecosystems and creates problems for local communities.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header4.png') }}" alt="Indonesia Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">CleanSea Removes Tons of Plastic from Indonesian Rivers</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        CleanSea has launched a large cleanup operation along polluted rivers in Indonesia.
                        Local teams are using floating barriers to collect plastic waste before it reaches the ocean.
                        The project aims to reduce marine pollution and protect nearby ecosystems.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header5.png') }}" alt="Guatemala Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">Coastal Cleanup Project Begins in Guatemala</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        CleanSea teams have started a major cleanup project along the coast of Guatemala.
                        Volunteers are removing plastic waste from beaches and mangrove forests to protect wildlife and restore natural coastal habitats.
                        Local communities are joining the effort to keep their coastlines clean.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header6.png') }}" alt="Mediterranean Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">CleanSea Removes Abandoned Fishing Nets from the Mediterranean</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        CleanSea divers are working to remove abandoned fishing nets from vulnerable areas of the Mediterranean Sea.
                        These ghost nets pose a serious threat to marine animals, which can become trapped in them.
                        The operation focuses on restoring underwater habitats and protecting marine life.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header7.png') }}" alt="Philippines Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">Mangrove Restoration Project Underway in the Philippines</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        CleanSea is cleaning polluted mangrove forests in the Philippines, where plastic waste accumulates between tree roots.
                        Teams are removing rubbish to help restore these important ecosystems.
                        Healthy mangroves provide shelter for marine species and help protect coastlines from erosion.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header8.png') }}" alt="Bangkok Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">New River Barriers Stop Plastic in Bangkok</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        CleanSea has installed new floating waste barriers in Bangkok to prevent plastic from flowing into the ocean.
                        The barriers collect floating rubbish, which is then removed, sorted and recycled where possible.
                        The initiative aims to reduce ocean pollution at its source.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

                <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">
                    <header>
                        <img src="{{ asset('images/update-header9.png') }}" alt="South Africa Update" class="h-44 w-full rounded-sm object-cover" />
                        <h2 class="mt-4 px-1 text-base font-bold leading-snug">CleanSea Restores Polluted Coastline in South Africa</h2>
                        <time datetime="2026-11-18" class="sr-only">18 November 2026</time>
                    </header>

                    <hr class="mx-1 my-4 border-white/60">

                    <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                        CleanSea has organized a large-scale cleanup along polluted coastlines in South Africa.
                        Teams are collecting plastic packaging, bottles and abandoned fishing equipment washed ashore.
                        The project aims to create cleaner beaches and improve habitats for seabirds and other marine wildlife.
                    </p>
                    <a href="/updatedetails" class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        More details
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </article>

            </section>
        </div>
    </main>
</x-layout>

<x-layout>
    <x-slot name="title">
        Update Details
    </x-slot>

    <main class="min-h-screen bg-[#f4f4f4] pb-16 font-mono text-[#003a5c]">

        <header>
            <img
                src="{{ asset('images/bangkok-update-header.png') }}"
                alt="Bangkok Update"
                class="h-64 w-full object-cover md:h-96"
            />

            {{-- Info card overlapping the hero --}}
            <div class="relative z-10 mx-auto -mt-10 max-w-xl bg-[#f4f4f4] px-6 pt-5 md:-mt-14">
                <div class="flex items-start gap-4 border-b border-[#003a5c]/40 pb-4">
                    <div class="shrink-0">
                        <p class="text-sm font-semibold leading-tight text-[#00c8e0]">Bangkok,<br>Thailand</p>
                    </div>
                    <time datetime="2026-11-18" class="text-xs leading-tight">18 November 2026</time>

                    <div class="ml-auto w-1/2">
                        <p class="text-[10px]">Initiative Goal: Clean 50kg of trash.</p>
                        <div class="progress-container mt-1 flex items-center gap-2">
                            <progress
                                value="30"
                                max="100"
                                class="h-3 w-full overflow-hidden rounded-sm border border-[#003a5c]
                                       [&::-webkit-progress-bar]:bg-white
                                       [&::-webkit-progress-value]:bg-[#003a5c]
                                       [&::-moz-progress-bar]:bg-[#003a5c]"
                            ></progress>
                            <span class="text-[10px]">30%</span>
                        </div>
                    </div>
                </div>

                <h1 class="mt-8 text-2xl font-bold leading-snug">
                    Bangkok Launches New Initiative to Fight River Plastic Pollution
                </h1>

                <div class="mt-8 flex items-center justify-between gap-3">
                    <a href="/updates"
                       class="inline-flex items-center gap-8 rounded-sm bg-[#003a5c] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#00507f]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-7-7 7 7 7" />
                        </svg>
                        Back to Updates
                    </a>
                    <a href="/donate"
                       class="inline-flex items-center gap-8 rounded-sm bg-[#00d4e8] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                        Donate to this location
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        <section class="information-section mx-auto mt-14 max-w-xl px-6">
            <h2 class="text-base font-bold leading-snug">
                CleanSea is introducing innovative technology to remove plastic waste from Bangkok's waterways before it reaches the ocean.
            </h2>

            <p class="mt-4 whitespace-pre-line text-xs leading-relaxed">The city of Bangkok is taking a new step towards a cleaner ocean. An environmental organisation called CleanSea has announced a major initiative to reduce plastic pollution in the city's rivers and waterways.
                Every year, large amounts of plastic waste end up in Bangkok's waterways, eventually flowing into the sea. The pollution threatens marine wildlife, damages coastal ecosystems and creates problems for local communities.</p>

            <a href="/donate" class="mt-6 inline-block text-xs font-bold underline underline-offset-2 hover:text-[#00a5b8]">
                Curious how to help? Go to the donation page.
            </a>

            <figure class="mt-8">
                <img
                    src="{{ asset('images/bangkok-update-information.png') }}"
                    alt="Plastic pollution along the river in Bangkok, Thailand"
                    class="h-44 w-full rounded-sm object-cover"
                />
                <figcaption class="mt-2 text-[10px]">Plastic pollution along the river in Bangkok, Thailand.</figcaption>
            </figure>

            <h2 class="mt-12 text-sm font-bold">New Technology Targets Plastic Waste</h2>
            <p class="mt-3 whitespace-pre-line text-xs leading-relaxed">CleanSea plans to install specially designed floating collection systems in several of Bangkok's most polluted waterways. These systems are designed to capture plastic bottles, packaging and other floating waste before it reaches the sea.
                The first phase of the project will focus on three locations along the Chao Phraya River. If successful, CleanSea hopes to expand the initiative to other waterways across the city.
                The organisation estimates that its technology could collect up to 2,000 tonnes of plastic waste annually once all planned systems are operational.</p>

            <h2 class="mt-8 text-sm font-bold">Local Communities Join the Mission</h2>
            <p class="mt-3 whitespace-pre-line text-xs leading-relaxed">CleanSea is also working with local residents, schools and environmental volunteers. Community clean-up events and educational programmes will encourage people to reduce plastic use and dispose of waste responsibly.
                Local volunteers will help monitor pollution levels and report areas where plastic waste is accumulating.</p>

            <h2 class="mt-8 text-sm font-bold">Looking Towards a Cleaner Future</h2>
            <p class="mt-3 whitespace-pre-line text-xs leading-relaxed">The initiative represents an important opportunity for Bangkok to improve its relationship with the surrounding environment.
                CleanSea hopes that its project will inspire other coastal cities to introduce similar solutions. Its long-term ambition is to create cleaner rivers, healthier marine ecosystems and more sustainable communities.</p>

            <div class="mt-16 text-center">
                <a href="/donate"
                   class="inline-flex items-center gap-6 rounded-sm bg-[#00d4e8] px-5 py-3 text-xs font-semibold text-white transition hover:bg-[#00b8cc]">
                    Donate to this location
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-7 7 7-7 7" />
                    </svg>
                </a>
            </div>
        </section>
    </main>
</x-layout>

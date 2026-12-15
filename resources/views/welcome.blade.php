<x-layout>

    {{-- Hero --}}

    <section class="relative h-96 overflow-hidden md:h-[32rem]">
        @guest
            <img src="{{ asset('images/FishTank.png') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
        @endguest
        @auth
            <img src="{{ asset('images/fish-ocean.gif') }}" alt="" class="absolute inset-0 h-full w-full object-cover">
        @endauth
        <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-ink/20 to-transparent"></div>

        <x-swimming-fish :fish="$unlockedFish" />

        <div class="on-dark relative mx-auto flex h-full max-w-6xl flex-col justify-end gap-5 px-5 pb-10">
            <h1 class="max-w-2xl font-mono text-3xl font-bold leading-tight text-mist sm:text-5xl">
                Together we clean our oceans of plastic.
            </h1>
            <x-donate-button :href="route('donate.create')" class="self-start">Donate to CleanSea</x-donate-button>
        </div>
    </section>

    {{-- Latest donors --}}
    <section class="on-dark bg-ocean px-5 py-6 text-mist" aria-labelledby="latest-donors-heading">
        <h2 id="latest-donors-heading" class="mb-3 text-center font-mono text-xl font-bold">
            Latest donors
        </h2>

        <ul class="mx-auto flex max-w-5xl flex-col items-center justify-around gap-2 md:flex-row">
            @forelse ($latestDonors as $donor)
                <li class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-aqua" aria-hidden="true"></span>
                    {{ $donor->name }} {{ $donor->surname }}
                </li>
            @empty
                <li>Be the first to donate!</li>
            @endforelse
        </ul>
    </section>

    {{-- About us --}}
    <section class="bg-mist px-5 py-12" aria-labelledby="about-heading">
        <div class="mx-auto max-w-6xl">
            <h2 id="about-heading" class="section-title mb-8">About us</h2>

            <div class="flex flex-col items-stretch gap-6 md:flex-row">
                <img src="{{ asset('images/about.png') }}" alt="Volunteers cleaning the beach"
                    class="w-full rounded object-cover md:w-1/3">

                <p class="card-dark w-full text-base leading-7 md:w-2/5">
                    CleanSea is a non-profit organization dedicated to reducing plastic pollution in oceans and rivers
                    around the world. Founded with the mission of protecting marine ecosystems, CleanSea develops
                    innovative technologies to collect plastic waste before it can cause further damage to the
                    environment. The organization works together with volunteers, researchers and local communities to
                    create cleaner waterways and protect marine wildlife. Its ultimate goal is to build a future where
                    our oceans are free from plastic pollution and marine life can thrive in a healthy environment.
                </p>

                <div class="card-dark flex w-full flex-col justify-center gap-4 text-center md:w-1/4">
                    <h3 class="font-mono text-xl font-bold">Donate to CleanSea</h3>
                    <p class="text-base">Support our projects</p>
                    <x-donate-button :href="route('donate.create')" class="w-full">Donate</x-donate-button>
                </div>
            </div>
        </div>
    </section>

    {{-- Active countries --}}
    <section class="on-dark bg-ocean px-5 py-12 text-mist" aria-labelledby="countries-heading">
        <div class="mx-auto max-w-6xl">
            <h2 id="countries-heading" class="mb-8 border-b-[3px] border-mist pb-2 font-mono text-2xl font-bold">
                Active countries
            </h2>

            <div class="flex flex-col items-center gap-6 md:flex-row md:justify-around">
                <div class="flex min-h-64 w-full items-center rounded bg-mist p-6 text-ink md:w-2/5">
                    <p class="text-base leading-7">
                        In Los Angeles, CleanSea works to reduce plastic
                        pollution and keep the rivers and ocean clean.
                        Together with local volunteers, we remove plastic
                        waste and raise awareness about the importance
                        of protecting marine life.
                    </p>
                </div>

                <img src="{{ asset('images/country.png') }}" alt="CleanSea ocean cleanup"
                    class="h-64 w-full rounded object-cover md:w-2/5">
            </div>

            <div class="mt-8 flex justify-center">
                <a href="{{ route('updates.index') }}" class="btn-light">
                    Read more
                    <img src="{{ asset('images/icons/arrow-dark.svg') }}" alt="" aria-hidden="true">
                </a>
            </div>
        </div>
    </section>

    {{-- Testimonial --}}
    <section class="bg-mist px-5 py-12" aria-label="Testimonial">
        <figure
            class="mx-auto grid max-w-4xl justify-items-center gap-x-6 gap-y-3 text-center md:grid-cols-[8rem_1fr] md:justify-items-start md:text-left">
            <img src="{{ asset('images/maria.png') }}" alt="Maria" class="h-32 w-32 rounded object-cover md:row-span-2">
            <blockquote class="self-end text-lg leading-8">
                "Seeing so much plastic waste on our beautiful rivers
                was heartbreaking. It made me realize how badly our ocean
                needs help and how important it is to take action."
            </blockquote>
            <figcaption class="font-bold">- Maria, 23</figcaption>
        </figure>
    </section>

</x-layout>
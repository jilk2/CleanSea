<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CleanSea</title>
    @vite(["resources/css/app.css", "resources/js/app.js"])
</head>

<body class="bg-gray-100 text-gray-900">

<!-- NAVBAR -->
<header class="flex h-16 items-center justify-between border-b border-blue-950 bg-white px-2">

    <!-- Logo en Updates -->
    <div class="flex h-full items-center">

        <!-- Logo met verticale streep -->
        <a href="/" class="flex h-full items-center border-r border-blue-950 pr-2 ">
            <img src="{{ asset('images/logo.png') }}" alt="CleanSea logo" class="h-12 w-auto">
        </a>

        <!-- Updates direct rechts van de streep -->
        <a href="#updates"
           class="ml-3 bg-[#003b55] px-8 py-2 text-[16px] uppercase text-white rounded">
            Updates
        </a>

    </div>

    <!-- Donate en Profile -->
    <div class="flex items-center gap-2">

        <a href="#donate"
           class="bg-[#003b55] px-6 py-2 text-[16px] uppercase text-white rounded">
            Donate Now
        </a>

        <a href="{{ route('login') }}"
           class="bg-[#003b55] px-4 py-2 text-[16px] uppercase text-white rounded">
            ◉ Profile ▾
        </a>

    </div>

</header>

<!-- HERO -->
<section class="relative h-96 overflow-hidden md:h-[32rem]">

    <img
        src="images/FishTank.png"
        alt="Underwater ocean"
        class="absolute inset-0 h-full w-full object-cover"
    >

    <div class="absolute inset-0 bg-black/20"></div>



</section>


<!-- LATEST DONORS -->
<section class="bg-[#003b55] px-4 py-3 text-white">

    <h2 class="mb-2 text-center text-lg font-bold">
        Latest donors
    </h2>

    <div class="flex flex-col items-center justify-around gap-2
                    md:flex-row md:gap-0">

        <p>● Patrick Jane</p>
        <p>● Dexter Morgan</p>
        <p>● Simon Baker</p>

    </div>

</section>


<!-- ABOUT US -->
<section class="bg-gray-100 px-5 py-8">

    <h2 class="mb-5 text-center text-xl font-bold">
        About us
    </h2>

    <div class="flex flex-col items-center gap-5 md:flex-row">

        <img
            src="images/about.png"
            alt="Volunteers cleaning the beach"
            class="w-full rounded-md object-cover md:w-1/3"
        >

        <p class="w-full rounded-md bg-[#003b55] p-4 text-sm
                      leading-relaxed text-white md:w-2/5">

            CleanSea is a non-profit organization dedicated to reducing plastic pollution in oceans and rivers around the world. Founded with the mission of protecting marine ecosystems, CleanSea develops innovative technologies to collect plastic waste before it can cause further damage to the environment. The organization works together with volunteers, researchers and local communities to create cleaner waterways and protect marine wildlife. Its ultimate goal is to build a future where our oceans are free from plastic pollution and marine life can thrive in a healthy environment.

        </p>

        <div class="w-full rounded-md bg-[#003b55] p-5
                        text-center text-white md:w-1/4">

            <h3 class="mb-2 font-bold">
                Donate to CleanSea
            </h3>

            <p class="mb-4 text-sm">
                Support our projects
            </p>

            <button class="w-full rounded-sm bg-cyan-400 px-4 py-2
                               text-sm font-bold text-[#003b55]
                               hover:bg-cyan-300">
                DONATE
            </button>

        </div>

    </div>

</section>


<!-- ACTIVE COUNTRIES -->
<section class="bg-[#003b55] px-5 py-8 text-white">

    <h2 class="mb-6 text-center text-xl font-bold">
        Active Countries
    </h2>

    <div class="mx-auto flex max-w-5xl flex-col items-center
                    gap-6 md:flex-row md:justify-around">

        <div class="flex min-h-64 w-full items-center
                        rounded-md bg-gray-100 p-6 text-gray-900
                        md:w-2/5">

            <p class="leading-relaxed">

                In Los Angeles, CleanSea works to reduce plastic
                pollution and keep the beaches and ocean clean.
                Together with local volunteers, we remove plastic
                waste and raise awareness about the importance
                of protecting marine life.

            </p>

        </div>

        <img
            src="images/country.png"
            alt="CleanSea ocean cleanup"
            class="h-64 w-full rounded-md object-cover md:w-2/5"
        >

    </div>

    <div class="mt-5 flex justify-center gap-4">

        <button class="h-3 w-3 rounded-full bg-white"></button>
        <button class="h-3 w-3 rounded-full bg-gray-500"></button>

    </div>

    <div class="mt-4 flex justify-center">

        <button class="bg-cyan-400 px-5 py-2 text-xs font-bold
                           uppercase text-[#003b55] hover:bg-cyan-300">
            Read more →
        </button>

    </div>

</section>


<!-- TESTIMONIAL -->
<section class="flex flex-col items-center justify-center gap-6
                    bg-gray-100 px-5 py-10 md:flex-row">

    <img
        src="images/maria.png"
        alt="Maria"
        class="h-32 w-32 rounded-md object-cover"
    >

    <blockquote class="max-w-2xl text-center text-sm leading-relaxed">

        "Seeing so much plastic waste on our beautiful beaches
        was heartbreaking. It made me realize how badly our ocean
        needs help and how important it is to take action."

        <br>

        <span class="font-bold">
                - Maria, 23
            </span>

    </blockquote>

</section>

</body>
</html>

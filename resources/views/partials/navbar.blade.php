<nav class="flex h-16 items-center justify-between border-b border-blue-950 bg-white px-2">

    <!-- Logo en Updates -->
    <div class="flex h-full items-center">

        <!-- Logo met verticale streep -->
        <a href="/" class="flex h-full items-center border-r border-blue-950 pr-2 ">
            <img src="{{ asset('images/logo.png') }}" alt="CleanSea logo" class="h-12 w-auto">
        </a>

        <!-- Updates direct rechts van de streep -->
        <a href="{{ route('updates.index') }}"
           class="ml-3 bg-[#003b55] px-8 py-2 text-[16px] uppercase text-white rounded">
            Updates
        </a>
        @auth
            
        <a href="{{ route('profile.donations.history') }}"
   class="ml-3 bg-[#003b55] px-8 py-2 text-[16px] uppercase text-white rounded">
    your donations
</a>
        @endauth

    </div>

    <!-- Donate en Profile -->
    <div class="flex items-center gap-2">

        <a href="{{ route('donate.create') }}"
           class="bg-[#003b55] px-6 py-2 text-[16px] uppercase text-white rounded">
            Donate Now
        </a>

        @auth
            <a href="{{ route('profile.edit') }}"
               class="rounded bg-[#003b55] px-4 py-2 text-[16px] uppercase text-white">
                ◉ Profile
            </a>
        @else
            <a href="{{ route('login') }}"
               class="rounded bg-[#003b55] px-4 py-2 text-[16px] uppercase text-white">
                Log In
            </a>
        @endauth

    </div>
</nav>

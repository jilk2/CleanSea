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

    </div>

    <!-- Donate en Profile -->
    <div class="flex items-center gap-2">

        <a href="{{ route('donate.create') }}"
           class="bg-[#003b55] px-6 py-2 text-[16px] uppercase text-white rounded">
            Donate Now
        </a>

        @auth
            <a href="{{ route('account') }}"
               class="bg-[#003b55] px-4 py-2 text-[16px] uppercase text-white rounded">
                ◉ Profile ▾
            </a>
        @else
            {{-- Guests log in or register in a modal on the current page; the link is the no-JavaScript fallback. --}}
            <a href="{{ route('login') }}"
               x-data
               x-on:click.prevent="$dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')"
               class="bg-[#003b55] px-4 py-2 text-[16px] uppercase text-white rounded">
                ◉ Profile ▾
            </a>
        @endauth

    </div>
</nav>

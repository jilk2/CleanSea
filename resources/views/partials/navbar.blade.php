<nav class="relative border-b border-blue-950 bg-white" x-data="{ open: false }">
    <div class="flex h-16 items-center justify-between px-2">

        <!-- Logo en Updates -->
        <div class="flex h-full items-center">

            <!-- Logo met verticale streep -->
            <a href="/" class="flex h-full items-center border-r border-blue-950 pr-2">
                <img src="{{ asset('images/logo.png') }}" alt="CleanSea logo" class="h-10 w-auto sm:h-12">
            </a>

            <!-- Updates direct rechts van de streep -->
            <a href="{{ route('updates.index') }}"
               class="ml-3 hidden rounded bg-[#003b55] px-8 py-2 text-[16px] uppercase text-white md:block">
                Updates
            </a>
            <a href="{{ route('faq') }}"
               class="ml-3 hidden rounded bg-[#003b55] px-8 py-2 text-[16px] uppercase text-white md:block">
                FAQ
            </a>

        </div>

        <!-- Donate en Profile (desktop) -->
        <div class="hidden items-center gap-2 md:flex">

            <a href="{{ route('donate.create') }}"
               class="rounded bg-[#003b55] px-6 py-2 text-[16px] uppercase text-white">
                Donate Now
            </a>

            @auth
                <div class="relative" x-data="{ profileOpen: false }" x-on:click.outside="profileOpen = false" x-on:keydown.escape="profileOpen = false">
                    <button type="button"
                            class="rounded bg-[#003b55] px-4 py-2 text-[16px] uppercase text-white"
                            x-on:click="profileOpen = ! profileOpen"
                            x-bind:aria-expanded="profileOpen.toString()"
                            aria-controls="profile-menu">
                        Profile <span class="inline-block transition-transform duration-150" x-bind:class="profileOpen ? 'rotate-180' : ''">▾</span>
                    </button>

                    <div id="profile-menu"
                         class="absolute right-0 top-full z-30 mt-2 w-60 overflow-hidden rounded border border-blue-950 bg-white shadow-lg"
                         x-show="profileOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <a href="{{ route('account') }}"
                           class="block border-b border-blue-950/20 px-4 py-3 text-[14px] uppercase text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white">
                             Profile
                        </a>
                        <a href="{{ url('/account/fishdex') }}"
                           class="block border-b border-blue-950/20 px-4 py-3 text-[14px] uppercase text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white">
                            Fishdex
                        </a>
                        <a href="{{ route('account.donations.history') }}"
                           class="block border-b border-blue-950/20 px-4 py-3 text-[14px] uppercase text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white">
                            Donation history
                        </a>
                        <a href="{{ route('account.donations.monthly') }}"
                           class="block border-b border-blue-950 px-4 py-3 text-[14px] uppercase text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white">
                            Manage donations
                        </a>
                        <a href="{{ route('tickets.index') }}"
                           class="block border-b border-blue-950 px-4 py-3 text-[14px] uppercase text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white">
                            Support tickets
                        </a>
                        <a href="{{ route('profile.edit') }}"
                           class="block border-b border-blue-950 px-4 py-3 text-[14px] uppercase text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white">
                            Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="block w-full px-4 py-3 text-left text-[14px] uppercase text-[#003b55] transition-colors hover:bg-[#003b55] hover:text-white">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                {{-- Guests log in or register in a modal on the current page; the link is the no-JavaScript fallback. --}}
                <a href="{{ route('login') }}"
                   x-on:click.prevent="$dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')"
                   class="rounded bg-[#003b55] px-4 py-2 text-[16px] uppercase text-white">
                    Login
                </a>
            @endauth

        </div>

        <!-- Donate Now + menu toggle (mobile) -->
        <div class="flex items-center gap-2 md:hidden">
            <a href="{{ route('donate.create') }}"
               class="rounded bg-[#003b55] px-3 py-2 text-sm uppercase text-white">
                Donate
            </a>
            <button type="button"
                    class="rounded p-2 text-[#003b55] focus-visible:outline focus-visible:outline-2 focus-visible:outline-cyan-600"
                    x-on:click="open = ! open"
                    x-bind:aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    aria-label="Toggle menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path x-show="! open" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="absolute inset-x-0 top-full z-30 grid gap-2 border-b border-blue-950 bg-white p-3 shadow-lg md:hidden" x-show="open" x-cloak>
        <a href="{{ route('updates.index') }}"
           class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
            Updates
        </a>
        <a href="{{ route('faq') }}"
           class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
            FAQ
        </a>

        @auth
            <a href="{{ route('account') }}"
               class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
             Profile
            </a>
            <a href="{{ url('/account/fishdex') }}"
               class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
                Fishdex
            </a>
            <a href="{{ route('account.donations.history') }}"
               class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
                Donation history
            </a>
            <a href="{{ route('account.donations.monthly') }}"
               class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
                Manage donations
            </a>
            <a href="{{ route('tickets.index') }}"
               class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
                Support tickets
            </a>
            <a href="{{ route('profile.edit') }}"
               class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
                Settings
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full rounded border border-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-[#003b55]">
                    Log out
                </button>
            </form>
        @else
            <a href="{{ route('login') }}"
               x-on:click.prevent="open = false; $dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')"
               class="rounded bg-[#003b55] px-4 py-3 text-center text-[16px] uppercase text-white">
             Login
            </a>
        @endauth
    </div>
</nav>

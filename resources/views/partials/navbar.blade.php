<nav class="sticky top-0 z-40 border-b border-ocean/20 bg-white shadow-sm" x-data="{ open: false }" aria-label="Main">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4">

        <div class="flex h-full items-center gap-4">
            <a href="{{ route('home') }}" class="flex h-full items-center border-r border-ocean/20 pr-4">
                <img src="{{ asset('images/logo.png') }}" alt="CleanSea home" class="h-10 w-auto sm:h-12">
            </a>

            <a href="{{ route('updates.index') }}" @class(['btn-primary hidden md:inline-flex', 'bg-ocean-dark' => request()->routeIs('updates.*')])
               @if (request()->routeIs('updates.*')) aria-current="page" @endif>
                Updates
            </a>
            <a href="{{ route('faq') }}"
               class="ml-3 hidden rounded bg-[#003b55] px-8 py-2 text-[16px] uppercase text-white md:block">
                Support
            </a>

        </div>

        <div class="hidden items-center gap-3 md:flex">
            <x-donate-button :href="route('donate.create')">Donate now</x-donate-button>

            @auth
                <div class="relative" x-data="{ profileOpen: false }" x-on:click.outside="profileOpen = false" x-on:keydown.escape="profileOpen = false">
                    <button type="button"
                            class="btn-primary"
                            x-on:click="profileOpen = ! profileOpen"
                            x-bind:aria-expanded="profileOpen.toString()"
                            aria-expanded="false"
                            aria-controls="profile-menu">
                        Profile
                        <svg class="h-4 w-4 transition-transform duration-150" x-bind:class="profileOpen ? 'rotate-180' : ''" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div id="profile-menu"
                         class="absolute right-0 top-full z-30 mt-2 w-60 overflow-hidden rounded border border-ocean/20 bg-white py-1 shadow-lg"
                         x-show="profileOpen" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 -translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        @can('access-admin')
                            <a href="{{ route('admin.dashboard') }}" class="block border-b border-ocean/20 px-4 py-3 text-base text-ink transition-colors hover:bg-ocean hover:text-mist">
                                Dashboard
                            </a>
                        @endcan
                        @cannot('access-admin') 
                        <a href="{{ route('account') }}" class="block px-4 py-3 text-base text-ink transition-colors hover:bg-ocean hover:text-mist">
                            Profile
                        </a>
                        @endcannot
                        <a href="{{ route('account.fishdex') }}" class="block px-4 py-3 text-base text-ink transition-colors hover:bg-ocean hover:text-mist">
                            Fishdex
                        </a>
                        <a href="{{ route('profile.edit') }}" @class(['block px-4 py-3 text-base text-ink transition-colors hover:bg-ocean hover:text-mist', 'border-b border-ocean/20' => Gate::denies('access-admin')])>
                            Settings
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-3 text-left text-base text-ink transition-colors hover:bg-ocean hover:text-mist">
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            @else
                {{-- Guests log in or register in a modal on the current page; the link is the no-JavaScript fallback. --}}
                <a href="{{ route('login') }}"
                   x-on:click.prevent="$dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')"
                   class="btn-primary">
                    Login
                </a>
            @endauth

        </div>

        <!-- Donate Now + menu toggle (mobile) -->
        <div class="flex items-center gap-2 md:hidden">
            <x-donate-button :href="route('donate.create')" class="btn-sm">Donate</x-donate-button>
            <button type="button"
                    class="btn-primary btn-sm px-2"
                    x-on:click="open = ! open"
                    x-bind:aria-expanded="open.toString()"
                    aria-expanded="false"
                    aria-controls="mobile-menu"
                    aria-label="Menu">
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
            Support
        </a>

        @auth
            @can('access-admin')
                <a href="{{ route('admin.dashboard') }}" class="btn-primary">Dashboard</a>
            @endcan
            @cannot('access-admin')
            <a href="{{ route('account') }}" class="btn-primary">Profile</a>
            @endcannot
            <a href="{{ route('account.fishdex') }}" class="btn-primary">Fishdex</a>
            <a href="{{ route('profile.edit') }}" class="btn-primary">Settings</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-outline w-full">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}"
               x-on:click.prevent="open = false; $dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')"
               class="btn-primary">
                Login
            </a>
        @endauth
    </div>
</nav>

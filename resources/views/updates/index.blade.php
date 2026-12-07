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

                @forelse ($projects as $project)

                    <article class="flex flex-col rounded-sm bg-[#003a5c] p-3 pb-5 text-white shadow-md">

                        <header>
                            <img
                                src="{{ asset('storage/' . $project->image_path) }}"
                                alt="{{ $project->name }}"
                                class="h-44 w-full rounded-sm object-cover"
                            />

                            <h2 class="mt-4 px-1 text-base font-bold leading-snug">
                                {{ $project->name }}
                            </h2>
                        </header>

                        <hr class="mx-1 my-4 border-white/60">

                        <p class="flex-1 px-1 text-xs leading-relaxed text-white/90">
                            {{ Str::limit($project->text, 180) }}
                        </p>

                        <a
                            href="{{ route('updates.show', $project->id) }}"
                            class="button mx-1 mt-5 inline-flex items-center justify-between gap-6 rounded-sm bg-[#00d4e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#00b8cc]"
                        >
                            More details

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="h-4 w-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M5 12h14m-6-7 7 7-7 7" />
                            </svg>
                        </a>

                    </article>

                @empty

                    <p class="text-sm">No projects found.</p>

                @endforelse

            </section>
        </div>
    </main>
</x-layout>

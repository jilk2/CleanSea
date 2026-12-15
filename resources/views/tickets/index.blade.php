<x-layout title="Support tickets">
    <main
        class="min-h-screen bg-[#f4f4f4] px-5 py-10 font-mono text-[#003a5c]"
        x-data="{ createTicketOpen: @js($errors->any()) }"
        x-on:keydown.escape.window="createTicketOpen = false"
    >
        <div class="mx-auto max-w-5xl">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-700">
                        CleanSea support
                    </p>
                    <h1 class="mt-2 text-4xl font-bold uppercase">My tickets</h1>
                </div>
                <button type="button"
                        x-on:click="createTicketOpen = true"
                        class="inline-flex min-h-11 items-center justify-center rounded-sm bg-cyan-400 px-5 py-3 text-sm font-bold uppercase text-[#003b55] hover:bg-cyan-300">
                    Create ticket
                </button>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-sm border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <section class="mt-6">
                <div class="space-y-4">
                    @forelse ($tickets as $ticket)
                        <article class="rounded-sm border border-[#003a5c]/20 bg-white p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="font-bold">{{ $ticket->subject }}</h3>
                                <span class="shrink-0 rounded-sm bg-[#003b55] px-3 py-1 text-xs font-bold uppercase text-white">
                                    {{ $ticket->status }}
                                </span>
                            </div>
                            <p class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $ticket->message }}</p>
                            <p class="mt-4 text-xs text-slate-500">
                                Submitted {{ $ticket->created_at->format('d-m-Y') }}
                            </p>

                            @foreach ($ticket->replies as $reply)
                                <div class="mt-4 rounded-sm border-l-4 border-cyan-400 bg-[#f4f4f4] p-4">
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-cyan-700">
                                        CleanSea support &middot; {{ $reply->created_at->format('d-m-Y') }}
                                    </p>
                                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $reply->message }}</p>
                                </div>
                            @endforeach
                        </article>
                    @empty
                        <div class="rounded-sm border border-[#003a5c]/20 bg-white px-5 py-8 text-sm text-slate-600">
                            You have not submitted any support tickets yet.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <div
            x-show="createTicketOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4 py-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="create-ticket-title"
        >
            <div
                class="absolute inset-0 bg-gray-900/75"
                x-on:click="createTicketOpen = false"
            ></div>

            <div class="relative w-full max-w-lg rounded-sm bg-[#003b55] p-6 text-white shadow-xl sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-300">
                            CleanSea support
                        </p>
                        <h2 id="create-ticket-title" class="mt-2 text-2xl font-bold uppercase">Create a ticket</h2>
                    </div>
                    <button type="button"
                            x-on:click="createTicketOpen = false"
                            class="rounded-sm p-1 transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-cyan-400"
                            aria-label="Close">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                        </svg>
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mt-5 rounded-sm border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tickets.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="subject" class="text-sm font-bold">Subject</label>
                        <input
                            id="subject"
                            name="subject"
                            type="text"
                            value="{{ old('subject') }}"
                            maxlength="120"
                            required
                            class="mt-2 w-full rounded-sm border-white/20 bg-white text-[#003a5c] focus:border-cyan-400 focus:ring-cyan-400"
                        >
                    </div>

                    <div>
                        <label for="message" class="text-sm font-bold">Message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="7"
                            maxlength="2000"
                            required
                            class="mt-2 w-full rounded-sm border-white/20 bg-white text-[#003a5c] focus:border-cyan-400 focus:ring-cyan-400"
                        >{{ old('message') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full rounded-sm bg-cyan-400 px-5 py-3 text-sm font-bold uppercase text-[#003b55] hover:bg-cyan-300">
                        Submit ticket
                    </button>
                </form>
            </div>
        </div>
    </main>
</x-layout>

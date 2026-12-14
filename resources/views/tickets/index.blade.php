<x-layout title="Support tickets">
    <main class="min-h-screen bg-[#f4f4f4] px-5 py-10 font-mono text-[#003a5c]">
        <div class="mx-auto grid max-w-5xl gap-8 md:grid-cols-[380px_1fr]">
            <section class="h-fit rounded-sm border border-[#003a5c]/20 bg-white p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-700">
                    CleanSea support
                </p>
                <h1 class="mt-2 text-3xl font-bold uppercase">Submit a ticket</h1>

                @if (session('status'))
                    <div class="mt-5 rounded-sm border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">
                        {{ session('status') }}
                    </div>
                @endif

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
                            class="mt-2 w-full rounded-sm border-[#003a5c]/30 text-sm focus:border-cyan-600 focus:ring-cyan-600"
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
                            class="mt-2 w-full rounded-sm border-[#003a5c]/30 text-sm focus:border-cyan-600 focus:ring-cyan-600"
                        >{{ old('message') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full rounded-sm bg-[#003b55] px-5 py-3 text-sm font-bold uppercase text-white hover:bg-cyan-700">
                        Submit ticket
                    </button>
                </form>
            </section>

            <section>
                <h2 class="text-2xl font-bold uppercase">My tickets</h2>

                <div class="mt-4 space-y-4">
                    @forelse ($tickets as $ticket)
                        <article class="rounded-sm border border-[#003a5c]/20 bg-white p-5 shadow-sm">
                            <div class="flex items-start justify-between gap-4">
                                <h3 class="font-bold">{{ $ticket->subject }}</h3>
                                <span class="shrink-0 rounded-sm bg-[#003b55] px-3 py-1 text-xs font-bold uppercase text-white">
                                    {{ $ticket->status }}
                                </span>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-700">{{ $ticket->message }}</p>
                            <p class="mt-4 text-xs text-slate-500">
                                Submitted {{ $ticket->created_at->format('d-m-Y') }}
                            </p>
                        </article>
                    @empty
                        <div class="rounded-sm border border-[#003a5c]/20 bg-white px-5 py-8 text-sm text-slate-600">
                            You have not submitted any support tickets yet.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</x-layout>

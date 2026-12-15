@use('App\Models\Faq')

<x-layout title="FAQ | CleanSea">
    <div
        class="min-h-screen bg-[#f4f4f4] font-mono text-[#003a5c]"
    >
        <section class="bg-[#003b55] px-5 py-12 text-white sm:py-16">
            <div class="mx-auto max-w-5xl">
                <p class="text-xs font-bold uppercase tracking-[0.24em] text-cyan-300">
                    CleanSea help center
                </p>
                <h1 class="mt-3 text-4xl font-bold uppercase sm:text-5xl">
                    Frequently asked questions
                </h1>
                <p class="mt-5 max-w-2xl text-sm leading-7 text-white/80 sm:text-base">
                    Answers to the questions we hear most often about CleanSea, donations, projects and account updates.
                </p>
            </div>
        </section>

        {{-- The questions come from the admin dashboard. Archived questions and topics without questions are left out. --}}
        @php($topics = collect(Faq::TOPICS)->filter(fn (string $label, string $topic): bool => $faqsByTopic->has($topic)))

        <section class="px-5 py-10 sm:py-14">
            <div class="mx-auto grid max-w-5xl gap-8 md:grid-cols-[240px_1fr]">
                <aside class="h-fit rounded-sm bg-white p-5 shadow-sm md:sticky md:top-6">
                    <h2 class="border-b-2 border-[#003a5c] pb-2 text-sm font-bold uppercase">
                        Topics
                    </h2>
                    <nav class="mt-4 flex flex-wrap gap-2 md:flex-col md:gap-3" aria-label="FAQ topics">
                        @foreach ($topics as $topic => $topicLabel)
                            <a href="#{{ $topic }}" class="text-sm underline underline-offset-4 hover:text-cyan-700">
                                {{ $topicLabel }}
                            </a>
                        @endforeach
                    </nav>
                </aside>

                <div class="space-y-10">
                    @foreach ($topics as $topic => $topicLabel)
                        @php($isFirstTopic = $loop->first)

                        <section id="{{ $topic }}" class="scroll-mt-6">
                            <h2 class="mb-4 text-2xl font-bold uppercase">{{ $topicLabel }}</h2>
                            <div class="space-y-3">
                                @foreach ($faqsByTopic[$topic] as $faq)
                                    <details class="group rounded-sm border border-[#003a5c]/20 bg-white shadow-sm" @if ($isFirstTopic && $loop->first) open @endif>
                                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-bold">
                                            {{ $faq->question }}
                                            <span class="text-xl leading-none transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                                        </summary>
                                        <div class="whitespace-pre-line border-t border-[#003a5c]/10 px-5 py-4 text-sm leading-7 text-slate-700">{{ $faq->answer }}</div>
                                    </details>
                                @endforeach
                            </div>
                        </section>
                    @endforeach

                    <section class="on-dark rounded-sm bg-[#003b55] px-6 py-7 text-white">
                        <h2 class="text-xl font-bold uppercase">Still have a question?</h2>
                        <p class="mt-3 text-sm leading-7 text-white/80">
                            If your question is not listed here, submit a support ticket and our team will help.
                        </p>
                        @auth
                            <a href="{{ route('tickets.index') }}"
                               class="mt-5 inline-block rounded-sm bg-cyan-400 px-5 py-2 text-xs font-bold uppercase text-[#003b55] hover:bg-cyan-300">
                                Go to tickets
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               x-on:click.prevent="$dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')"
                               class="mt-5 inline-block rounded-sm bg-cyan-400 px-5 py-2 text-xs font-bold uppercase text-[#003b55] hover:bg-cyan-300">
                                Log in to submit a ticket
                            </a>
                        @endauth
                    </section>
                </div>
            </div>
        </section>

    </div>
</x-layout>

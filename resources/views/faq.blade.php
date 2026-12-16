@use('App\Models\Faq')

<x-layout title="FAQ | CleanSea">
    <div class="page">
        <div class="mx-auto max-w-6xl">
            <h1 class="page-title">Frequently asked questions</h1>
            <p class="mt-4 max-w-2xl text-lg leading-8 text-ink-muted">
                Answers to the questions we hear most often about CleanSea, donations, projects and account updates.
            </p>

            {{-- The questions come from the admin dashboard. Archived questions and topics without questions are left out. --}}
            @php($topics = collect(Faq::TOPICS)->filter(fn (string $label, string $topic): bool => $faqsByTopic->has($topic)))

            <div class="mt-10 grid gap-8 lg:grid-cols-[13rem_1fr]">
                <aside class="h-fit lg:sticky lg:top-24">
                    <h2 class="border-b-[3px] border-ink pb-1 font-mono text-lg font-bold">Topics</h2>
                    <nav class="mt-3" aria-label="FAQ topics">
                        <ul class="flex flex-wrap gap-x-5 gap-y-2 lg:flex-col">
                            @foreach ($topics as $topic => $topicLabel)
                                <li>
                                    <a href="#{{ $topic }}" class="text-base text-ink underline underline-offset-4 hover:text-ocean-dark">
                                        {{ $topicLabel }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                </aside>

                <div class="space-y-10">
                    @foreach ($topics as $topic => $topicLabel)
                        @php($isFirstTopic = $loop->first)

                        <section id="{{ $topic }}" class="scroll-mt-24">
                            <h2 class="section-title">{{ $topicLabel }}</h2>
                            <div class="mt-5 space-y-3">
                                @foreach ($faqsByTopic[$topic] as $faq)
                                    <details class="group rounded border border-ocean/15 bg-white shadow-md" @if ($isFirstTopic && $loop->first) open @endif>
                                        <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-base font-semibold text-ink hover:text-ocean">
                                            {{ $faq->question }}
                                            <svg class="h-5 w-5 shrink-0 text-ocean transition-transform group-open:rotate-180" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.032l-4.25 4.51a.75.75 0 0 1-1.09 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                                            </svg>
                                        </summary>
                                        <div class="whitespace-pre-line border-t border-ocean/15 px-5 py-4 text-base leading-7 text-ink-muted">{{ $faq->answer }}</div>
                                    </details>
                                @endforeach
                            </div>
                        </section>
                    @endforeach

                    <section class="card-dark" aria-labelledby="faq-ticket-heading">
                        <h2 class="font-mono text-2xl font-bold" id="faq-ticket-heading">Still have a question?</h2>
                        <p class="mt-3 max-w-xl text-base leading-7">
                            If your question is not listed here, submit a support ticket and our team will help.
                        </p>
                        @auth
                            <a href="{{ route('tickets.index') }}" class="btn-light mt-6">
                                Go to tickets
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               x-on:click.prevent="$dispatch('auth-tab', 'login'); $dispatch('open-modal', 'auth')"
                               class="btn-light mt-6">
                                Log in to submit a ticket
                            </a>
                        @endauth
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-layout>

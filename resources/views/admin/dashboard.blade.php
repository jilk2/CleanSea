<x-admin-layout title="Admin dashboard | CleanSea">
    <h1 class="page-title">
        Admin dashboard
    </h1>

    <div class="grid gap-6 sm:grid-cols-2">
        <section class="card flex flex-col gap-4" aria-labelledby="articles-overview-heading">
            <h2 class="section-title" id="articles-overview-heading">Articles</h2>
            <p class="text-base">
                <span class="font-mono text-4xl font-bold text-ocean">{{ $articleCount }}</span>
                {{ Str::plural('article', $articleCount) }} published
            </p>
            <p class="text-sm text-ink-muted">{{ $archivedArticleCount }} archived</p>
            <div class="mt-auto flex flex-wrap gap-3">
                <a href="{{ route('admin.articles.create') }}" class="btn-primary">New article</a>
                <a href="{{ route('admin.articles.index') }}" class="btn-outline">Manage articles</a>
            </div>
        </section>

        <section class="card flex flex-col gap-4" aria-labelledby="faqs-overview-heading">
            <h2 class="section-title" id="faqs-overview-heading">FAQ articles</h2>
            <p class="text-base">
                <span class="font-mono text-4xl font-bold text-ocean">{{ $faqCount }}</span>
                {{ Str::plural('question', $faqCount) }} answered
            </p>
            <p class="text-sm text-ink-muted">{{ $archivedFaqCount }} archived</p>
            <div class="mt-auto flex flex-wrap gap-3">
                <a href="{{ route('admin.faqs.create') }}" class="btn-primary">New FAQ article</a>
                <a href="{{ route('admin.faqs.index') }}" class="btn-outline">Manage FAQ articles</a>
            </div>
        </section>

        <section class="card flex flex-col gap-4" aria-labelledby="projects-overview-heading">
            <h2 class="section-title" id="projects-overview-heading">Projects</h2>
            <p class="text-base">
                <span class="font-mono text-4xl font-bold text-ocean">{{ $activeProjectCount }}</span>
                {{ Str::plural('project', $activeProjectCount) }} in progress
            </p>
            <p class="text-sm text-ink-muted">{{ $completedProjectCount }} completed</p>
            <div class="mt-auto flex flex-wrap gap-3">
                <a href="{{ route('admin.projects.create') }}" class="btn-primary">New project</a>
                <a href="{{ route('admin.projects.index') }}" class="btn-outline">Manage projects</a>
            </div>
        </section>

        <section class="card flex flex-col gap-4" aria-labelledby="fish-overview-heading">
            <h2 class="section-title" id="fish-overview-heading">Fishdex</h2>
            <p class="text-base">
                <span class="font-mono text-4xl font-bold text-ocean">{{ $fishCount }}</span>
                fish to collect
            </p>
            <div class="mt-auto flex flex-wrap gap-3">
                <a href="{{ route('admin.fish.create') }}" class="btn-primary">New fish</a>
                <a href="{{ route('admin.fish.index') }}" class="btn-outline">Manage fishdex</a>
            </div>
        </section>

        <section class="card flex flex-col gap-4" aria-labelledby="quotes-overview-heading">
            <h2 class="section-title" id="quotes-overview-heading">Quotes</h2>
            <p class="text-base">
                <span class="font-mono text-4xl font-bold text-ocean">{{ $quoteCount }}</span>
                {{ Str::plural('quote', $quoteCount) }} on the homepage
            </p>
            <p class="text-sm text-ink-muted">{{ $archivedQuoteCount }} archived</p>
            <div class="mt-auto flex flex-wrap gap-3">
                <a href="{{ route('admin.quotes.create') }}" class="btn-primary">New quote</a>
                <a href="{{ route('admin.quotes.index') }}" class="btn-outline">Manage quotes</a>
            </div>
        </section>

        <section class="card flex flex-col gap-4" aria-labelledby="tickets-overview-heading">
            <h2 class="section-title" id="tickets-overview-heading">Support tickets</h2>
            <p class="text-base">
                <span class="font-mono text-4xl font-bold text-ocean">{{ $openTicketCount }}</span>
                open {{ Str::plural('ticket', $openTicketCount) }}
            </p>
            <p class="text-sm text-ink-muted">{{ $inProgressTicketCount }} in progress</p>
            <div class="mt-auto flex flex-wrap gap-3">
                <a href="{{ route('admin.tickets.index', ['status' => \App\Models\SupportTicket::STATUS_OPEN]) }}" class="btn-primary">Answer open tickets</a>
                <a href="{{ route('admin.tickets.index') }}" class="btn-outline">All tickets</a>
            </div>
        </section>
    </div>

    <section class="card" aria-labelledby="latest-articles-heading">
        <h2 class="section-title" id="latest-articles-heading">Latest articles</h2>

        @if ($latestArticles->isEmpty())
            <p class="mt-4 text-base">No articles have been published yet.</p>
        @else
            <ul class="mt-4 divide-y divide-ocean/15">
                @foreach ($latestArticles as $article)
                    <li class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-ink">
                                {{ $article->title }}
                                @if ($article->isArchived())
                                    <x-admin.archive-status :archived="true" class="ml-2 align-middle" />
                                @endif
                            </p>
                            <p class="text-sm text-ink-muted">{{ $article->created_at->format('d F Y') }}</p>
                        </div>
                        <a href="{{ route('admin.articles.edit', $article) }}" class="link text-sm">Edit</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-admin-layout>

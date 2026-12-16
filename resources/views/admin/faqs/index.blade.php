<x-admin-layout title="FAQ articles | Admin | CleanSea">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">FAQ articles</h1>
        <a href="{{ route('admin.faqs.create') }}" class="btn-primary">New FAQ article</a>
    </div>

    @if ($faqs->isEmpty())
        <p class="card text-base">No FAQ articles have been written yet.</p>
    @else
        <ul class="grid gap-4" aria-label="FAQ articles">
            @foreach ($faqs as $faq)
                <li @class(['card flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between', 'bg-mist text-ink-muted' => $faq->isArchived()])>
                    <div class="min-w-0">
                        <h2 class="font-mono text-lg font-bold text-ink">{{ $faq->question }}</h2>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <x-admin.archive-status :archived="$faq->isArchived()" />
                            <span class="text-sm font-semibold text-ocean">{{ $faq->topicLabel() }}</span>
                        </div>
                        <p class="mt-2 line-clamp-3 whitespace-pre-line text-base">{{ $faq->answer }}</p>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn-outline btn-sm">
                            Edit<span class="sr-only"> {{ $faq->question }}</span>
                        </a>
                        <x-admin.archive-button
                            :archived="$faq->isArchived()"
                            :archive-url="route('admin.faqs.archive', $faq)"
                            :unarchive-url="route('admin.faqs.unarchive', $faq)"
                            :label="$faq->question" />
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}"
                              x-data x-on:submit="if (! confirm(@js('Delete the FAQ article "'.$faq->question.'"?'))) $event.preventDefault()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-outline btn-sm">
                                Delete<span class="sr-only"> {{ $faq->question }}</span>
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    {{ $faqs->links() }}
</x-admin-layout>

<x-admin-layout title="Quotes | Admin | CleanSea">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">Quotes</h1>
        <a href="{{ route('admin.quotes.create') }}" class="btn-primary">New quote</a>
    </div>

    @if ($quotes->isEmpty())
        <p class="card text-base">No quotes have been added yet.</p>
    @else
        <ul class="grid gap-4" aria-label="Quotes">
            @foreach ($quotes as $quote)
                <li @class(['card flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between', 'bg-mist text-ink-muted' => $quote->isArchived()])>
                    <div class="flex min-w-0 gap-4">
                        <img src="{{ $quote->imageUrl() }}" alt="" class="h-16 w-16 shrink-0 rounded border border-ocean/15 bg-white object-cover object-top">
                        <div class="min-w-0">
                            <div class="mb-2 flex flex-wrap items-center gap-2">
                                <x-admin.archive-status :archived="$quote->isArchived()" />
                                <h2 class="font-mono text-lg font-bold text-ink">{{ $quote->name }}</h2>
                            </div>
                            <p class="line-clamp-3 text-base">"{{ $quote->quote }}"</p>
                        </div>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.quotes.edit', $quote) }}" class="btn-outline btn-sm">
                            Edit<span class="sr-only"> quote by {{ $quote->name }}</span>
                        </a>
                        <x-admin.archive-button
                            :archived="$quote->isArchived()"
                            :archive-url="route('admin.quotes.archive', $quote)"
                            :unarchive-url="route('admin.quotes.unarchive', $quote)"
                            :label="'quote by '.$quote->name" />
                        <form method="POST" action="{{ route('admin.quotes.destroy', $quote) }}"
                              x-data x-on:submit="if (! confirm(@js('Delete the quote by '.$quote->name.'?'))) $event.preventDefault()">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger-outline btn-sm">
                                Delete<span class="sr-only"> quote by {{ $quote->name }}</span>
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    {{ $quotes->links() }}
</x-admin-layout>

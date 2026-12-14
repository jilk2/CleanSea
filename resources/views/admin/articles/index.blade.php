<x-admin-layout title="Articles | Admin | CleanSea">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">Articles</h1>
        <a href="{{ route('admin.articles.create') }}" class="btn-primary">New article</a>
    </div>

    <section class="card overflow-x-auto p-0 sm:p-0" aria-label="Articles">
        @if ($articles->isEmpty())
            <p class="p-6 text-base">No articles have been published yet.</p>
        @else
            <table class="w-full text-left text-base">
                <thead class="border-b-[3px] border-ink font-mono text-sm uppercase tracking-wide text-ink">
                    <tr>
                        <th scope="col" class="px-4 py-3">Title</th>
                        <th scope="col" class="px-4 py-3">Project</th>
                        <th scope="col" class="px-4 py-3">Published</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean/15">
                    @foreach ($articles as $article)
                        <tr @class(['bg-mist text-ink-muted' => $article->isArchived()])>
                            <td class="px-4 py-3 font-semibold">
                                @if ($article->isArchived())
                                    {{ $article->title }}
                                @else
                                    <a href="{{ route('updates.show', $article) }}" class="link">{{ $article->title }}</a>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $article->project?->country }} - {{ $article->project?->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d/m/Y') }}</time>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <x-admin.archive-status :archived="$article->isArchived()" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn-outline btn-sm">
                                        Edit<span class="sr-only"> {{ $article->title }}</span>
                                    </a>
                                    <x-admin.archive-button
                                        :archived="$article->isArchived()"
                                        :archive-url="route('admin.articles.archive', $article)"
                                        :unarchive-url="route('admin.articles.unarchive', $article)"
                                        :label="$article->title" />
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                                          x-data x-on:submit="if (! confirm(@js('Delete the article "'.$article->title.'"?'))) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-outline btn-sm">
                                            Delete<span class="sr-only"> {{ $article->title }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    {{ $articles->links() }}
</x-admin-layout>

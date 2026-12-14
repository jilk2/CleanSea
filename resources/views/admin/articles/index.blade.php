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
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean/15">
                    @foreach ($articles as $article)
                        <tr>
                            <td class="px-4 py-3 font-semibold">
                                <a href="{{ route('updates.show', $article) }}" class="link">{{ $article->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $article->project?->country }} - {{ $article->project?->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('d/m/Y') }}</time>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn-outline btn-sm">
                                        Edit<span class="sr-only"> {{ $article->title }}</span>
                                    </a>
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

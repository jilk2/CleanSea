<x-admin-layout title="Projects | Admin | CleanSea">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">Projects</h1>
        <a href="{{ route('admin.projects.create') }}" class="btn-primary">New project</a>
    </div>

    <section class="card overflow-x-auto p-0 sm:p-0" aria-label="Projects">
        @if ($projects->isEmpty())
            <p class="p-6 text-base">No projects have been added yet.</p>
        @else
            <table class="w-full text-left text-base">
                <thead class="border-b-[3px] border-ink font-mono text-sm uppercase tracking-wide text-ink">
                    <tr>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Location</th>
                        <th scope="col" class="px-4 py-3">Goal</th>
                        <th scope="col" class="px-4 py-3">Progress</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean/15">
                    @foreach ($projects as $project)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $project->name }}</p>
                                <p class="text-sm text-ink-muted">
                                    {{ $project->articles_count }} {{ Str::plural('article', $project->articles_count) }},
                                    {{ $project->donations_count }} {{ Str::plural('donation', $project->donations_count) }}
                                </p>
                            </td>
                            <td class="px-4 py-3">{{ $project->country }} ({{ $project->region }})</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format($project->target_amount) }} kg</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $project->progress }}%</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $project->status }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn-outline btn-sm">
                                        Edit<span class="sr-only"> {{ $project->name }}</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                                          x-data x-on:submit="if (! confirm(@js('Delete the project "'.$project->name.'" and its '.$project->articles_count.' '.Str::plural('article', $project->articles_count).'?'))) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-outline btn-sm">
                                            Delete<span class="sr-only"> {{ $project->name }}</span>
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

    {{ $projects->links() }}
</x-admin-layout>

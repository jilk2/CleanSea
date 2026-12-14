<x-admin-layout title="Fishdex | Admin | CleanSea">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="page-title">Fishdex</h1>
        <a href="{{ route('admin.fish.create') }}" class="btn-primary">New fish</a>
    </div>

    <section class="card overflow-x-auto p-0 sm:p-0" aria-label="Fish">
        @if ($fish->isEmpty())
            <p class="p-6 text-base">No fish have been added to the fishdex yet.</p>
        @else
            <table class="w-full text-left text-base">
                <thead class="border-b-[3px] border-ink font-mono text-sm uppercase tracking-wide text-ink">
                    <tr>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Icon</span></th>
                        <th scope="col" class="px-4 py-3">Name</th>
                        <th scope="col" class="px-4 py-3">Region</th>
                        <th scope="col" class="px-4 py-3">How to unlock</th>
                        <th scope="col" class="px-4 py-3">Collected by</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean/15">
                    @foreach ($fish as $fishItem)
                        <tr>
                            <td class="px-4 py-3">
                                <img src="{{ asset('storage/'.$fishItem->icon_path) }}" alt="" class="h-10 w-10 rounded object-cover">
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $fishItem->name }}</td>
                            <td class="px-4 py-3">{{ $fishItem->region }}</td>
                            <td class="px-4 py-3">{{ $fishItem->requirement() }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $fishItem->users_count }} {{ Str::plural('user', $fishItem->users_count) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.fish.edit', $fishItem) }}" class="btn-outline btn-sm">
                                        Edit<span class="sr-only"> {{ $fishItem->name }}</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.fish.destroy', $fishItem) }}"
                                          x-data x-on:submit="if (! confirm(@js('Delete the fish "'.$fishItem->name.'"? It also disappears from the fishdex of the '.$fishItem->users_count.' '.Str::plural('user', $fishItem->users_count).' who collected it.'))) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-outline btn-sm">
                                            Delete<span class="sr-only"> {{ $fishItem->name }}</span>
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

    {{ $fish->links() }}
</x-admin-layout>

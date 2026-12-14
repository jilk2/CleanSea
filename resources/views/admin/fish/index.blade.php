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
                        <th scope="col" class="px-4 py-3">Unlock criteria</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ocean/15">
                    @foreach ($fish as $singleFish)
                        <tr>
                            <td class="px-4 py-3">
                                <img src="{{ asset($singleFish->icon_path) }}" alt="" class="h-10 w-10 object-contain">
                            </td>
                            <td class="px-4 py-3 font-semibold">{{ $singleFish->name }}</td>
                            <td class="px-4 py-3">{{ $singleFish->region }}</td>
                            <td class="px-4 py-3">{{ $singleFish->criteria }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.fish.edit', $singleFish->id) }}" class="btn-outline btn-sm">
                                        Edit<span class="sr-only"> {{ $singleFish->name }}</span>
                                    </a>
                                    <form method="POST" action="{{ route('admin.fish.destroy', $singleFish->id) }}"
                                          x-data x-on:submit="if (! confirm(@js('Delete the fish "'.$singleFish->name.'" from the fishdex?'))) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-outline btn-sm">
                                            Delete<span class="sr-only"> {{ $singleFish->name }}</span>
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

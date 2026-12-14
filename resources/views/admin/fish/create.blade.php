<x-admin-layout title="New fish | Admin | CleanSea">
    <h1 class="page-title">New fish</h1>

    <form class="card" method="POST" action="{{ route('admin.fish.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.fish.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Add fish</button>
            <a href="{{ route('admin.fish.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

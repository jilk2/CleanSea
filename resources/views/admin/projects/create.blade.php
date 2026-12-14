<x-admin-layout title="New project | Admin | CleanSea">
    <h1 class="page-title">New project</h1>

    <form class="card" method="POST" action="{{ route('admin.projects.store') }}">
        @csrf

        @include('admin.projects.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Add project</button>
            <a href="{{ route('admin.projects.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

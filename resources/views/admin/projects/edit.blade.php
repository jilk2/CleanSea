<x-admin-layout title="Edit project | Admin | CleanSea">
    <h1 class="page-title">Edit project</h1>

    <form class="card" method="POST" action="{{ route('admin.projects.update', $project) }}">
        @csrf
        @method('PUT')

        @include('admin.projects.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Save changes</button>
            <a href="{{ route('admin.projects.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

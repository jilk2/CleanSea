<x-admin-layout title="Edit fish | Admin | CleanSea">
    <h1 class="page-title">Edit fish</h1>

    <form class="card" method="POST" action="{{ route('admin.fish.update', $fish->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.fish.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Save changes</button>
            <a href="{{ route('admin.fish.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

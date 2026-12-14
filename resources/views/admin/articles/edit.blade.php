<x-admin-layout title="Edit article | Admin | CleanSea">
    <h1 class="page-title">Edit article</h1>

    <form class="card" method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.articles.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Save changes</button>
            <a href="{{ route('admin.articles.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

<x-admin-layout title="New article | Admin | CleanSea">
    <h1 class="page-title">New article</h1>

    <form class="card" method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.articles.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Publish article</button>
            <a href="{{ route('admin.articles.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

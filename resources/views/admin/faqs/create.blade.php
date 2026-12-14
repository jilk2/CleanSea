<x-admin-layout title="New FAQ article | Admin | CleanSea">
    <h1 class="page-title">New FAQ article</h1>

    <form class="card" method="POST" action="{{ route('admin.faqs.store') }}">
        @csrf

        @include('admin.faqs.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Add FAQ article</button>
            <a href="{{ route('admin.faqs.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

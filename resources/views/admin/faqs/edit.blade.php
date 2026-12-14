<x-admin-layout title="Edit FAQ article | Admin | CleanSea">
    <h1 class="page-title">Edit FAQ article</h1>

    <form class="card" method="POST" action="{{ route('admin.faqs.update', $faq) }}">
        @csrf
        @method('PUT')

        @include('admin.faqs.form')

        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="btn-primary">Save changes</button>
            <a href="{{ route('admin.faqs.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

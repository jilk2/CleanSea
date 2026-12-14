@props([
    'title',
    'action',
    'submitLabel',
    'cancelUrl',
    'method' => 'POST',
    'withFiles' => false,
])

{{-- The page shell shared by every admin create and edit form: title, error summary, the fields and the actions. --}}
<x-admin-layout :title="$title.' | Admin | CleanSea'">
    <h1 class="page-title">{{ $title }}</h1>

    <form class="card grid gap-10" method="POST" action="{{ $action }}" @if ($withFiles) enctype="multipart/form-data" @endif novalidate>
        @csrf
        @unless (strtoupper($method) === 'POST')
            @method($method)
        @endunless

        @if ($errors->any())
            <p class="alert-error" role="alert">
                {{ trans_choice('{1} One field needs your attention.|[2,*] :count fields need your attention.', $errors->count()) }}
            </p>
        @endif

        {{ $slot }}

        <div class="flex flex-wrap gap-3 border-t border-ocean/15 pt-6">
            <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
            <a href="{{ $cancelUrl }}" class="btn-outline">Cancel</a>
        </div>
    </form>
</x-admin-layout>

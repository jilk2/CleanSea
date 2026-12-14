@props(['title', 'description' => null])

{{-- A titled group of fields in an admin form. --}}
<section class="grid gap-6">
    <header class="grid gap-2">
        <h2 class="section-title text-xl">{{ $title }}</h2>
        @if ($description)
            <p class="form-hint">{{ $description }}</p>
        @endif
    </header>

    {{ $slot }}
</section>

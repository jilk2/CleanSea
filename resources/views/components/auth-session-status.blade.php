@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert-status']) }} role="status">
        {{ $status }}
    </div>
@endif

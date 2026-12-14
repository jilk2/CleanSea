@props(['href' => null])

{{-- The donate call to action: aqua with an arrow, so it stands out from every other button. Renders a link, or a button without href. --}}
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['btn-donate']) }}>
        <span>{{ $slot }}</span>
        <img src="{{ asset('images/icons/arrow-dark.svg') }}" alt="" aria-hidden="true">
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class(['btn-donate']) }}>
        <span>{{ $slot }}</span>
        <img src="{{ asset('images/icons/arrow-dark.svg') }}" alt="" aria-hidden="true">
    </button>
@endif

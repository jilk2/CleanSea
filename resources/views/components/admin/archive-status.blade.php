@props(['archived'])

{{-- Shows administrators whether visitors can see a piece of content. --}}
@if ($archived)
    <span {{ $attributes->class('inline-block rounded border border-ink/40 bg-white px-2 py-0.5 text-sm font-semibold text-ink-muted') }}>Archived</span>
@else
    <span {{ $attributes->class('inline-block rounded border border-ocean bg-ocean/10 px-2 py-0.5 text-sm font-semibold text-ocean') }}>Visible</span>
@endif

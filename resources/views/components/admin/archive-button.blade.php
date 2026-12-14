@props(['archived', 'archiveUrl', 'unarchiveUrl', 'label'])

{{-- Archives content to hide it from visitors, or restores archived content so visitors can see it again. --}}
<form method="POST" action="{{ $archived ? $unarchiveUrl : $archiveUrl }}">
    @csrf
    @if ($archived)
        @method('DELETE')
    @endif
    <button type="submit" class="btn-outline btn-sm">
        {{ $archived ? 'Restore' : 'Archive' }}<span class="sr-only"> {{ $label }}</span>
    </button>
</form>

@props(['status'])

{{-- A label with the status of a support ticket, coloured so open tickets stand out. --}}
<span {{ $attributes->class([
    'inline-flex shrink-0 items-center rounded px-2 py-0.5 font-mono text-xs font-bold uppercase tracking-wide',
    'bg-aqua text-ink' => $status === \App\Models\SupportTicket::STATUS_OPEN,
    'bg-ocean text-mist' => $status === \App\Models\SupportTicket::STATUS_IN_PROGRESS,
    'border border-ocean/30 bg-mist text-ink-muted' => $status === \App\Models\SupportTicket::STATUS_RESOLVED,
]) }}>
    {{ $status }}
</span>

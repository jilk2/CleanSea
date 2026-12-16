<x-admin-layout title="Support tickets | Admin | CleanSea">
    <h1 class="page-title">Support tickets</h1>

    <nav class="flex flex-wrap gap-2" aria-label="Filter tickets by status">
        <a href="{{ route('admin.tickets.index') }}"
           @class(['btn-sm', 'btn-primary' => $selectedStatus === null, 'btn-outline' => $selectedStatus !== null])
           @if ($selectedStatus === null) aria-current="page" @endif>
            All
        </a>
        @foreach ($statuses as $status)
            <a href="{{ route('admin.tickets.index', ['status' => $status]) }}"
               @class(['btn-sm', 'btn-primary' => $selectedStatus === $status, 'btn-outline' => $selectedStatus !== $status])
               @if ($selectedStatus === $status) aria-current="page" @endif>
                {{ $status }}
            </a>
        @endforeach
    </nav>

    @if ($tickets->isEmpty())
        <p class="card text-base">There are no support tickets{{ $selectedStatus ? ' with this status' : '' }}.</p>
    @else
        <ul class="grid gap-4" aria-label="Support tickets">
            @foreach ($tickets as $ticket)
                <li @class(['card flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between', 'bg-mist text-ink-muted' => $ticket->status === \App\Models\SupportTicket::STATUS_RESOLVED])>
                    <div class="min-w-0">
                        <div class="mb-2 flex flex-wrap items-center gap-2">
                            <x-admin.ticket-status :status="$ticket->status" />
                            <h2 class="font-mono text-lg font-bold text-ink">
                                #{{ $ticket->id }} {{ $ticket->subject }}
                            </h2>
                        </div>
                        <p class="line-clamp-2 text-base">{{ $ticket->message }}</p>
                        <p class="mt-2 text-sm text-ink-muted">
                            @if ($ticket->category)
                                {{ $ticket->category->label() }} &middot;
                            @endif
                            {{ $ticket->user->name }} {{ $ticket->user->surname }} &middot; {{ $ticket->created_at->format('d F Y H:i') }}
                            &middot; {{ $ticket->replies_count }} {{ Str::plural('reply', $ticket->replies_count) }}
                        </p>
                    </div>

                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn-outline btn-sm shrink-0">
                        {{ $ticket->replies_count === 0 ? 'View & reply' : 'View' }}<span class="sr-only"> ticket #{{ $ticket->id }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    {{ $tickets->links() }}
</x-admin-layout>

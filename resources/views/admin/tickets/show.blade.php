<x-admin-layout :title="'Ticket #'.$ticket->id.' | Admin | CleanSea'">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.tickets.index') }}" class="link text-sm">&larr; All support tickets</a>
        <x-admin.ticket-status :status="$ticket->status" />
    </div>

    <h1 class="page-title">#{{ $ticket->id }} {{ $ticket->subject }}</h1>

    <section class="card flex flex-col gap-4" aria-labelledby="ticket-question-heading">
        <h2 class="section-title" id="ticket-question-heading">Question</h2>
        <dl class="grid gap-x-6 gap-y-1 text-sm sm:grid-cols-[auto_1fr]">
            <dt class="font-semibold text-ink">From</dt>
            <dd>{{ $ticket->user->name }} {{ $ticket->user->surname }} &lt;<a href="mailto:{{ $ticket->user->email }}" class="link">{{ $ticket->user->email }}</a>&gt;</dd>
            <dt class="font-semibold text-ink">Topic</dt>
            <dd>{{ $ticket->category?->label() ?? 'Not chosen' }}</dd>
            <dt class="font-semibold text-ink">Submitted</dt>
            <dd>{{ $ticket->created_at->format('d F Y H:i') }}</dd>
        </dl>
        <p class="panel whitespace-pre-line text-base">{{ $ticket->message }}</p>
    </section>

    <section class="card flex flex-col gap-4" aria-labelledby="ticket-replies-heading">
        <h2 class="section-title" id="ticket-replies-heading">Replies</h2>

        @forelse ($ticket->replies as $reply)
            <article class="rounded border-l-4 border-ocean bg-mist p-4">
                <p class="text-sm text-ink-muted">
                    <span class="font-semibold text-ink">{{ $reply->author?->name ?? 'A former administrator' }}</span>
                    &middot; {{ $reply->created_at->format('d F Y H:i') }}
                </p>
                <p class="mt-2 whitespace-pre-line text-base">{{ $reply->message }}</p>
            </article>
        @empty
            <p class="text-base">This ticket has not been answered yet.</p>
        @endforelse
    </section>

    <form class="card grid gap-6" method="POST" action="{{ route('admin.tickets.replies.store', $ticket) }}" novalidate
          aria-labelledby="reply-heading">
        @csrf
        <h2 class="section-title" id="reply-heading">Reply</h2>

        @if ($errors->any())
            <p class="alert-error" role="alert">
                {{ trans_choice('{1} One field needs your attention.|[2,*] :count fields need your attention.', $errors->count()) }}
            </p>
        @endif

        <x-admin.field name="message" label="Your reply" as="textarea" rows="8" maxlength="5000"
            :hint="'The reply is emailed to '.$ticket->user->email.' together with the original question.'" />

        <x-admin.field name="status" label="Status after replying" as="select"
            :options="array_combine($statuses, $statuses)"
            :value="\App\Models\SupportTicket::STATUS_RESOLVED" />

        <div class="flex flex-wrap gap-3 border-t border-ocean/15 pt-6">
            <button type="submit" class="btn-primary">Send reply</button>
        </div>
    </form>

    <form class="card flex flex-col gap-4 sm:flex-row sm:items-end" method="POST" action="{{ route('admin.tickets.update', $ticket) }}">
        @csrf
        @method('PATCH')
        <label class="form-label flex-1" for="ticket-status">
            Change status without replying
            <select id="ticket-status" name="status" class="form-input">
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($ticket->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit" class="btn-outline">Update status</button>
    </form>
</x-admin-layout>

<x-mail::message>
# Hi {{ $ticket->user->display_name ?: $ticket->user->name }},

Thank you for contacting CleanSea support. We have replied to your ticket **#{{ $ticket->id }}**.

## Our response

{!! nl2br(e($reply->message)) !!}

<x-mail::panel>
**Your question: {{ $ticket->subject }}**<br>
<small>Submitted on {{ $ticket->created_at->format('d/m/Y') }}</small>

{!! nl2br(e($ticket->message)) !!}
</x-mail::panel>

<x-mail::table>
| Your ticket | |
|:--|:--|
| **Ticket** | #{{ $ticket->id }} |
@if ($ticket->category)
| **Topic** | {{ $ticket->category->label() }} |
@endif
| **Status** | {{ $ticket->status }} |
| **Answered by** | {{ ($reply->author?->display_name ?: $reply->author?->name) ?? 'CleanSea support' }} |
</x-mail::table>

<x-mail::button :url="route('tickets.index')">
View your tickets
</x-mail::button>

Need more help? Submit a new ticket from your account and we will get back to you.

{{ $organisation['name'] }}<br>
{{ $organisation['address'] }}<br>
{{ $organisation['email'] }}
</x-mail::message>

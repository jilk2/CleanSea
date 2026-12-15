<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SupportTicketReplyRequest;
use App\Mail\SupportTicketReplied;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

/**
 * Lets administrators answer a support ticket. The user receives the answer by email.
 */
class SupportTicketReplyController extends Controller
{
    public function store(SupportTicketReplyRequest $request, SupportTicket $ticket): RedirectResponse
    {
        $reply = $ticket->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $request->validated('message'),
        ]);

        $ticket->update(['status' => $request->validated('status')]);

        Mail::to($ticket->user)->send(new SupportTicketReplied($ticket, $reply));

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('status', __('Your reply has been sent to :email.', ['email' => $ticket->user->email]));
    }
}

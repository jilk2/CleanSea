<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Lets administrators read the support tickets users submit and keep track of their status.
 */
class SupportTicketController extends Controller
{
    /**
     * List the tickets, optionally only those with one status. Tickets that still need attention come first.
     */
    public function index(Request $request): View
    {
        $selectedStatus = in_array($request->query('status'), SupportTicket::statuses(), true)
            ? $request->query('status')
            : null;

        $tickets = SupportTicket::query()
            ->with('user')
            ->withCount('replies')
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus))
            ->orderByRaw('case when status = ? then 1 else 0 end', [SupportTicket::STATUS_RESOLVED])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'statuses' => SupportTicket::statuses(),
            'selectedStatus' => $selectedStatus,
        ]);
    }

    public function show(SupportTicket $ticket): View
    {
        $ticket->load(['user', 'replies.author']);

        return view('admin.tickets.show', [
            'ticket' => $ticket,
            'statuses' => SupportTicket::statuses(),
        ]);
    }

    /**
     * Change the status of the ticket without replying to it.
     */
    public function update(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(SupportTicket::statuses())],
        ]);

        $ticket->update($validated);

        return redirect()
            ->route('admin.tickets.show', $ticket)
            ->with('status', __('The ticket is now marked as :status.', ['status' => $ticket->status]));
    }
}

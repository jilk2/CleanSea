<?php

namespace App\Http\Controllers;

use App\Enums\SupportTicketCategory;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = $request->user()
            ->supportTickets()
            ->with('replies')
            ->latest()
            ->get();

        return view('tickets.index', compact('tickets'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::enum(SupportTicketCategory::class)],
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'category.required' => 'Choose what your question is about.',
            'category.enum' => 'Choose one of the topics in the list.',
            'subject.required' => 'Give your question a short subject.',
            'message.required' => 'Describe your question so we can help you.',
        ]);

        $request->user()->supportTickets()->create([
            ...$validated,
            'status' => SupportTicket::STATUS_OPEN,
        ]);

        return redirect()
            ->route('tickets.index')
            ->with('status', 'Your support ticket has been submitted.');
    }
}

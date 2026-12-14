<?php

namespace App\Http\Controllers;

use App\Mail\MonthlyDonationStopped;
use App\Models\Donate;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MonthlyDonationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $donations = Donate::query()
            ->where('user_id', $request->user()->id)
            ->where('monthly', true)
            ->where('status', Donate::STATUS_FULFILLED)
            ->whereNull('stopped_at')
            ->with('project')
            ->orderBy('next_payment')
            ->get();

        return view('account.donations.monthly', compact('donations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show() {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $donation): View
    {
        $donation = Donate::query()
            ->where('user_id', $request->user()->id)
            ->where('monthly', true)
            ->where('status', Donate::STATUS_FULFILLED)
            ->whereNull('stopped_at')
            ->with('project')
            ->findOrFail($donation);

        $projectsByCountry = Project::query()
            ->orderBy('country')
            ->orderBy('name')
            ->get()
            ->groupBy('country');

        return view('account.donations.edit', compact('donation', 'projectsByCountry'));

    }

    /**
     * Update the project (and country), the amount, or both of a monthly donation.
     */
    public function update(Request $request, string $donation): RedirectResponse
    {
        $donation = Donate::query()
            ->where('user_id', $request->user()->id)
            ->where('monthly', true)
            ->where('status', Donate::STATUS_FULFILLED)
            ->whereNull('stopped_at')
            ->findOrFail($donation);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.5', 'max:99999'],
            'country' => ['required', 'string', Rule::exists('projects', 'country')],
            'project_id' => ['required', 'integer', Rule::exists('projects', 'id')->where('country', $request->input('country'))],
        ]);

        $donation->update([
            'project_id' => $validated['project_id'],
            'amount' => round($validated['amount'] * 100),
        ]);

        return redirect()->route('account.donations.monthly');
    }

    /**
     * Pause a monthly donation, or resume it when it is already paused.
     */
    public function pause(Request $request, string $donation): RedirectResponse
    {
        $donation = Donate::query()
            ->where('user_id', $request->user()->id)
            ->where('monthly', true)
            ->where('status', Donate::STATUS_FULFILLED)
            ->whereNull('stopped_at')
            ->findOrFail($donation);

        if ($donation->paused_at) {
            $donation->update([
                'paused_at' => null,
                'next_payment' => Donate::nextPaymentDate(now())->toDateString(),
            ]);
        } else {
            $donation->update([
                'paused_at' => now(),
            ]);
        }

        return redirect()->route('account.donations.monthly');
    }

    /**
     * Stop a monthly donation. It stays in the database for the history, but won't be paid again.
     */
    public function stop(Request $request, string $donation): RedirectResponse
    {
        $donation = Donate::query()
            ->where('user_id', $request->user()->id)
            ->where('monthly', true)
            ->where('status', Donate::STATUS_FULFILLED)
            ->whereNull('stopped_at')
            ->findOrFail($donation);

        $donation->update([
            'stopped_at' => now(),
            'next_payment' => null,
        ]);

        Mail::to($request->user())->send(new MonthlyDonationStopped($donation));

        return redirect()
            ->route('account.donations.monthly')
            ->with('status', __('Your monthly donation has been cancelled. No further payments will be taken, and we have emailed you a confirmation.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

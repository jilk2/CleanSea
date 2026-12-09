<?php

namespace App\Http\Controllers;

use App\Models\Donate;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DonationHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $donations = Donate::query()
        ->where('user_id', $request->user()->id)
        ->where('status', Donate::STATUS_FULFILLED)
        ->with('project')
        ->latest()
        ->get();

        $years = [];
        foreach ($donations as $donation) {
            $year = $donation->created_at->format('Y');
            if (! in_array($year, $years)) {
                $years[] = $year;
            }
        }

        return view("account.donations.index", compact('donations', 'years'));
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
    public function show()
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {

        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Download the receipt of one donation.
     */
    public function download(Request $request, string $donation)
    {
        $donation = Donate::query()
        ->where('user_id', $request->user()->id)
        ->where('status', Donate::STATUS_FULFILLED)
        ->with('project')
        ->findOrFail($donation);

        $user = $request->user();
        $months = [
            $donation->created_at->format('F Y') => [$donation],
        ];

        return Pdf::loadView('account.donations.pdf', compact('months', 'user'))
        ->setPaper("a4", 'portrait')
        ->download('donation-' . $donation->created_at->format('d-m-Y') . '.pdf');
    }

    /**
     * Download the receipts of one year in one PDF.
     */
    public function downloadYear(Request $request)
    {
        $request->validate([
            'year' => ['required', 'integer'],
        ]);

        $year = $request->input('year');

        $donations = Donate::query()
        ->where('user_id', $request->user()->id)
        ->where('status', Donate::STATUS_FULFILLED)
        ->whereYear('created_at', $year)
        ->with('project')
        ->oldest()
        ->get();

        if ($donations->isEmpty()) {
            return redirect()->route('account.donations.history');
        }

        $user = $request->user();

        // Group the donations per month, every month gets its own page in the PDF.
        $months = [];
        foreach ($donations as $donation) {
            $month = $donation->created_at->format('F Y');
            $months[$month][] = $donation;
        }

        return Pdf::loadView('account.donations.pdf', compact('months', 'user'))
        ->setPaper("a4", 'portrait')
        ->download('donations-' . $year . '.pdf');
    }
}

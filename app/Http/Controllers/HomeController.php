<?php

namespace App\Http\Controllers;

use App\Models\Donate;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Number of donors shown in the "Latest donors" bar.
     */
    private const LATEST_DONORS_LIMIT = 3;

    /**
     * Show the homepage with the donors who most recently completed a donation.
     */
    public function index(): View
    {
        $onlyFulfilled = fn (Builder $query) => $query->where('status', Donate::STATUS_FULFILLED);

        $latestDonors = User::query()
            ->whereHas('donations', $onlyFulfilled)
            ->withMax(['donations as latest_donation_at' => $onlyFulfilled], 'created_at')
            ->orderByDesc('latest_donation_at')
            ->limit(self::LATEST_DONORS_LIMIT)
            ->get(['id', 'name', 'surname']);

            $unlockedFish = auth()->user()?->fish ?? collect();

        return view('welcome', compact('latestDonors', 'unlockedFish'));
    }
}

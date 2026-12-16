<?php

namespace App\Http\Controllers;

use App\Enums\FishCriterion;
use App\Models\Fish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * Show the account info tab: the streak, the donations and the impact, with a bar towards the next donation fish.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $user->refreshStreak();

        $totalDonations = DB::table('donations')
            ->where('user_id', $user->id)
            ->where('status', 'Fulfilled')
            ->count();

        $latestDonation = DB::table('donations')
            ->where('user_id', $user->id)
            ->where('status', 'Fulfilled')
            ->orderBy('created_at', 'desc')
            ->first();

        $totalImpact = DB::table('donations')
            ->where('user_id', $user->id)
            ->where('status', 'Fulfilled')
            ->sum('amount') / 100 * 53.1;

        // The next fish to unlock by donating a total amount: the cheapest one the user does not have yet.
        $nextImpactFish = Fish::query()
            ->where('criteria', FishCriterion::DonationTotal->value)
            ->whereNotIn('id', $user->fish()->pluck('fish.id'))
            ->get()
            ->sortBy(fn (Fish $fish) => (int) $fish->criteria_value)
            ->first();

        if ($nextImpactFish) {
            // The fish's amount is in cents, the same way the impact is worked out above.
            $impactGoal = (int) $nextImpactFish->criteria_value / 100 * 53.1;
            $impactProgress = min(100, $totalImpact / $impactGoal * 100);
        } else {
            $impactGoal = null;
            $impactProgress = 100;
        }

        return view('account.info', compact('user', 'totalDonations', 'latestDonation', 'totalImpact', 'nextImpactFish', 'impactGoal', 'impactProgress'));
    }
}

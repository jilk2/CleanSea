<?php

namespace App\Http\Controllers;

use App\Models\Donate;
use App\Models\Project;
use App\Models\Quote;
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
     * Number of projects shown in the "Latest projects" carousel.
     */
    private const LATEST_PROJECTS_LIMIT = 5;

    /**
     * Show the homepage with the latest projects, the donors who most recently completed a donation and a random employee quote.
     */
    public function index(): View
    {
        $onlyFulfilled = fn (Builder $query) => $query->where('status', Donate::STATUS_FULFILLED);

        $latestDonors = User::query()
            ->whereHas('donations', $onlyFulfilled)
            ->withMax(['donations as latest_donation_at' => $onlyFulfilled], 'created_at')
            ->orderByDesc('latest_donation_at')
            ->with('fish')
            ->limit(self::LATEST_DONORS_LIMIT)
            ->get(['id', 'name', 'surname']);

                    $latestProjects = Project::query()
            ->whereHas('articles', fn (Builder $query) => $query->unarchived())
            ->with('latestArticle')
            ->latest()
            ->limit(self::LATEST_PROJECTS_LIMIT)
            ->get();

            $unlockedFish = auth()->user()?->fish ?? collect();

        $quote = Quote::query()->unarchived()->inRandomOrder()->first();

        return view('welcome', compact('latestDonors', 'latestProjects', 'unlockedFish', 'quote'));
    }
}

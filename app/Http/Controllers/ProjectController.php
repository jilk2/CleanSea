<?php

namespace App\Http\Controllers;

use App\Enums\FishCriterion;
use App\Models\Article;
use App\Models\Fish;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::query()
            ->unarchived()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', "%{$request->search}%")
                        ->orWhere('text', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('country'), fn ($query) => $query->whereHas('project', fn ($q) => $q->where('country', $request->country)))
            ->when($request->filled('region'), fn ($query) => $query->whereHas('project', fn ($q) => $q->whereIn('region', (array) $request->region)))
            ->when($request->filled('status'), fn ($query) => $query->whereHas('project', fn ($q) => $q->whereIn('status', (array) $request->status)))
            ->when($request->boolean('favorites') && auth()->check(), fn ($query) => $query->whereHas('favoritedBy', fn ($q) => $q->where('users.id', auth()->id())))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $countries = Article::query()
            ->unarchived()
            ->join('projects', 'projects.id', '=', 'articles.project_id')
            ->selectRaw('projects.country, COUNT(*) as total')
            ->groupBy('projects.country')
            ->orderBy('projects.country')
            ->pluck('total', 'country');

        $regions = Project::whereHas('articles', fn ($query) => $query->unarchived())->distinct()->orderBy('region')->pluck('region');
        $statuses = Project::whereHas('articles', fn ($query) => $query->unarchived())->distinct()->orderBy('status')->pluck('status');

        return view('updates.index', compact('articles', 'countries', 'regions', 'statuses'));
    }

    /**
     * Show an article. Archived articles are hidden from visitors.
     */
    public function show(Article $article)
    {
        abort_if($article->isArchived(), 404);
        $country = $article->project?->country;

        $unlockableFish = $country ? Fish::query()
            ->where('criteria', FishCriterion::DonatedToCountry->value)
            ->where('criteria_value', $country)
            ->get() : collect();
        $collectedFishIds = auth()->user()?->fish->pluck('id') ?? collect();

        $article->load('project');

        $isFavorite = auth()->check()
            && auth()->user()->favoriteArticles()->whereKey($article->id)->exists();

        return view('updates.show', compact('article', 'isFavorite', 'unlockableFish', 'collectedFishIds'));
    }
}

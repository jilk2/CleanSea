<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->search}%")
                        ->orWhere('text', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('country'), fn ($q) => $q->where('country', $request->country))
            ->when($request->filled('region'), fn ($q) => $q->whereIn('region', (array) $request->region))
            ->when($request->filled('status'), fn ($q) => $q->whereIn('status', (array) $request->status))
            ->paginate(9)
            ->withQueryString();

        $countries = Project::selectRaw('country, COUNT(*) as total')
            ->groupBy('country')
            ->orderByDesc('total')
            ->orderBy('country')
            ->pluck('total', 'country');

        $regions = Project::distinct()->orderBy('region')->pluck('region');
        $statuses = Project::distinct()->orderBy('status')->pluck('status');

        return view('updates.index', compact('projects', 'countries', 'regions', 'statuses')); // use your view name
    }

    public function show(Project $project)
    {
        return view('updates.show', compact('project'));
    }
}

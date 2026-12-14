<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * List every project, sorted by country and name.
     */
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()
                ->withCount(['articles', 'donations'])
                ->orderBy('country')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create', [
            'project' => new Project(['status' => Project::STATUS_IN_PROGRESS, 'progress' => 0]),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = Project::query()->create($request->validated());

        return redirect()
            ->route('admin.projects.index')
            ->with('status', __('The project ":name" has been added.', ['name' => $project->name]));
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', ['project' => $project]);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()
            ->route('admin.projects.index')
            ->with('status', __('The project ":name" has been updated.', ['name' => $project->name]));
    }

    /**
     * Delete the project together with its articles. A project that received donations is kept,
     * because deleting it would also delete the donation history of its donors.
     */
    public function destroy(Project $project): RedirectResponse
    {
        if ($project->donations()->exists()) {
            return redirect()
                ->route('admin.projects.index')
                ->with('status', __('The project ":name" has received donations and cannot be deleted. Mark it as completed instead.', ['name' => $project->name]));
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', __('The project ":name" has been deleted.', ['name' => $project->name]));
    }
}

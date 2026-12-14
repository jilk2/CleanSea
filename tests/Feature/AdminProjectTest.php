<?php

use App\Models\Article;
use App\Models\Donate;
use App\Models\Project;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

/**
 * @return array<string, mixed>
 */
function validProjectInput(array $overrides = []): array
{
    return [
        'name' => 'Lagos Lagoon Cleanup',
        'region' => 'Africa',
        'country' => 'Nigeria',
        'target_amount' => 30000,
        'progress' => 15,
        'status' => Project::STATUS_IN_PROGRESS,
        ...$overrides,
    ];
}

it('refuses users who are not administrators', function () {
    $this
        ->actingAs(User::factory()->create())
        ->post(route('admin.projects.store'), validProjectInput())
        ->assertForbidden();

    expect(Project::query()->count())->toBe(0);
});

it('lists every project', function () {
    $projects = Project::factory()->count(2)->create();

    $this
        ->actingAs($this->admin)
        ->get(route('admin.projects.index'))
        ->assertOk()
        ->assertSee($projects[0]->name)
        ->assertSee($projects[1]->name);
});

it('shows the project forms', function () {
    $project = Project::factory()->create();

    $this->actingAs($this->admin)->get(route('admin.projects.create'))->assertOk();
    $this->actingAs($this->admin)->get(route('admin.projects.edit', $project))->assertOk()->assertSee($project->name);
});

it('adds a project', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.projects.store'), validProjectInput())
        ->assertRedirect(route('admin.projects.index'))
        ->assertSessionHas('status', 'The project "Lagos Lagoon Cleanup" has been added.');

    expect(Project::query()->sole())
        ->name->toBe('Lagos Lagoon Cleanup')
        ->region->toBe('Africa')
        ->country->toBe('Nigeria')
        ->target_amount->toBe(30000)
        ->progress->toBe(15)
        ->status->toBe(Project::STATUS_IN_PROGRESS);
});

it('requires every project field', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.projects.store'), [])
        ->assertSessionHasErrors([
            'name' => 'The name field is required.',
            'region' => 'The region field is required.',
            'country' => 'The country field is required.',
            'target_amount' => 'The goal field is required.',
            'progress' => 'The progress field is required.',
            'status' => 'The status field is required.',
        ]);

    expect(Project::query()->count())->toBe(0);
});

it('rejects a progress outside 0 to 100 percent', function (int $progress) {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.projects.store'), validProjectInput(['progress' => $progress]))
        ->assertSessionHasErrors(['progress' => 'The progress field must be between 0 and 100.']);

    expect(Project::query()->count())->toBe(0);
})->with([-1, 101]);

it('rejects a status the projects table does not allow', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.projects.store'), validProjectInput(['status' => 'Cancelled']))
        ->assertSessionHasErrors(['status' => 'The selected status is invalid.']);

    expect(Project::query()->count())->toBe(0);
});

it('updates a project', function () {
    $project = Project::factory()->create(['status' => Project::STATUS_IN_PROGRESS]);

    $this
        ->actingAs($this->admin)
        ->put(route('admin.projects.update', $project), validProjectInput([
            'progress' => 100,
            'status' => Project::STATUS_COMPLETED,
        ]))
        ->assertRedirect(route('admin.projects.index'));

    expect($project->fresh())
        ->name->toBe('Lagos Lagoon Cleanup')
        ->progress->toBe(100)
        ->status->toBe(Project::STATUS_COMPLETED);
});

it('deletes a project together with its articles', function () {
    $project = Project::factory()->create();
    $article = Article::factory()->for($project)->create();

    $this
        ->actingAs($this->admin)
        ->delete(route('admin.projects.destroy', $project))
        ->assertRedirect(route('admin.projects.index'))
        ->assertSessionHas('status', 'The project "'.$project->name.'" has been deleted.');

    $this->assertModelMissing($project);
    $this->assertModelMissing($article);
});

it('keeps a project that received donations', function () {
    $project = Project::factory()->create();
    Donate::query()->create([
        'user_id' => User::factory()->create()->id,
        'project_id' => $project->id,
        'amount' => 2500,
        'status' => Donate::STATUS_FULFILLED,
        'monthly' => false,
    ]);

    $this
        ->actingAs($this->admin)
        ->delete(route('admin.projects.destroy', $project))
        ->assertRedirect(route('admin.projects.index'))
        ->assertSessionHas('status', 'The project "'.$project->name.'" has received donations and cannot be deleted. Mark it as completed instead.');

    $this->assertModelExists($project);
});

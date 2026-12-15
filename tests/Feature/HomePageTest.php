<?php

use App\Models\Article;
use App\Models\Donate;
use App\Models\Project;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Support\Facades\DB;

function createHomeProject(): int
{
    return DB::table('projects')->insertGetId([
        'name' => 'Bangkok River Cleanup',
        'target_amount' => 50000,
        'progress' => 0,
        'region' => 'Asia',
        'country' => 'Thailand',
        'status' => 'In Progress',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

function donateAt(User $user, int $projectId, string $status, string $createdAt): void
{
    $donation = Donate::create([
        'user_id' => $user->id,
        'project_id' => $projectId,
        'amount' => 1000,
        'status' => $status,
        'monthly' => false,
    ]);

    $donation->forceFill(['created_at' => $createdAt])->save();
}

it('shows the three most recent donors with a paid donation, each once', function () {
    $projectId = createHomeProject();

    $oldest = User::factory()->create(['name' => 'Oldest', 'surname' => 'Donor']);
    $repeat = User::factory()->create(['name' => 'Repeat', 'surname' => 'Donor']);
    $middle = User::factory()->create(['name' => 'Middle', 'surname' => 'Donor']);
    $unpaid = User::factory()->create(['name' => 'Unpaid', 'surname' => 'Donor']);

    donateAt($oldest, $projectId, Donate::STATUS_FULFILLED, '2026-01-01 10:00:00');
    donateAt($repeat, $projectId, Donate::STATUS_FULFILLED, '2026-01-02 10:00:00');
    donateAt($middle, $projectId, Donate::STATUS_FULFILLED, '2026-01-03 10:00:00');
    donateAt($repeat, $projectId, Donate::STATUS_FULFILLED, '2026-01-04 10:00:00');
    donateAt($unpaid, $projectId, Donate::STATUS_PENDING, '2026-01-05 10:00:00');

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Repeat Donor', 'Middle Donor', 'Oldest Donor'])
        ->assertDontSee('Unpaid Donor');
});

it('invites visitors to donate when nobody has donated yet', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Be the first to donate!');
});

it('shows the latest projects with the summary of their latest published article', function () {
    $older = Project::factory()->create(['name' => 'Older Project', 'created_at' => '2026-01-01 10:00:00']);
    $newer = Project::factory()->create(['name' => 'Newer Project', 'created_at' => '2026-02-01 10:00:00']);
    Project::factory()->create(['name' => 'Silent Project']);

    Article::factory()->for($older)->create(['summary' => 'Older project summary']);
    Article::factory()->for($newer)->create(['summary' => 'Outdated summary', 'created_at' => '2026-02-02 10:00:00']);
    Article::factory()->for($newer)->create(['summary' => 'Current summary', 'created_at' => '2026-02-03 10:00:00']);
    Article::factory()->for($newer)->archived()->create(['summary' => 'Archived summary', 'created_at' => '2026-02-04 10:00:00']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Newer Project', 'Current summary', 'Older Project', 'Older project summary'])
        ->assertDontSee('Outdated summary')
        ->assertDontSee('Archived summary')
        ->assertDontSee('Silent Project');
});

it('shows an employee quote from the database', function () {
    Quote::factory()->create([
        'quote' => 'Every river we clean is a step closer to a clean ocean.',
        'name' => 'Sofia',
        'image_path' => 'images/employees/maria.png',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Every river we clean is a step closer to a clean ocean.')
        ->assertSeeText('Sofia, CleanSea employee')
        ->assertSee(asset('images/employees/maria.png'));
});

it('shows the placeholder photo when the employee photo is missing', function () {
    Quote::factory()->create(['image_path' => 'images/employees/does-not-exist.png']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee(asset(Quote::PLACEHOLDER_IMAGE))
        ->assertDontSee('images/employees/does-not-exist.png');
});

it('leaves out the quote section when there are no quotes', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('From the CleanSea team');
});

it('never shows an archived quote', function () {
    Quote::factory()->archived()->create(['quote' => 'This quote is archived.']);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('This quote is archived.')
        ->assertDontSee('From the CleanSea team');
});

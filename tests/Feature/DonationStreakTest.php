<?php

use App\Models\Donate;
use App\Models\Project;
use App\Models\User;

function streakProject(): Project
{
    return Project::query()->create([
        'name' => 'Bangkok River Cleanup',
        'target_amount' => 50000,
        'progress' => 0,
        'region' => 'Asia',
        'country' => 'Thailand',
        'status' => 'In Progress',
    ]);
}

function streakMonthlyDonation(User $user, array $overrides = []): Donate
{
    return Donate::query()->create([
        'user_id' => $user->id,
        'project_id' => streakProject()->id,
        'amount' => 1000,
        'status' => Donate::STATUS_FULFILLED,
        'monthly' => true,
        ...$overrides,
    ]);
}

it('counts a paid donation towards the streak', function () {
    $this->travelTo('2026-03-15');
    $projectId = streakProject()->id;
    $user = User::factory()->create(['streak' => 2, 'streak_month' => '2026-02-01']);

    $this
        ->actingAs($user)
        ->withSession(['pending_donation' => [
            'amount' => 25,
            'currency' => 'EUR',
            'frequency' => 'one_time',
            'country' => 'Thailand',
            'project_id' => $projectId,
        ]])
        ->post(route('donate.confirmation.store'), ['name' => 'Alex', 'surname' => 'Morgan', 'email' => $user->email]);

    $this
        ->post(route('donate.payment.store'), [
            'card_number' => '1234567812345678',
            'expiry_month' => '12',
            'expiry_year' => '30',
            'cvc' => '123',
        ])
        ->assertRedirect(route('donate.thank-you'));

    expect($user->refresh()->streak)->toBe(3)
        ->and($user->streak_month->toDateString())->toBe('2026-03-01');
});

it('updates the streak for a donation', function (?string $lastStreakMonth, int $streakBefore, int $expectedStreak) {
    $this->travelTo('2026-03-15');
    $user = User::factory()->create(['streak' => $streakBefore, 'streak_month' => $lastStreakMonth]);

    $user->recordDonationForStreak();

    expect($user->refresh()->streak)->toBe($expectedStreak)
        ->and($user->streak_month->toDateString())->toBe('2026-03-01');
})->with([
    'first donation starts the streak' => [null, 0, 1],
    'a donation last month continues it' => ['2026-02-01', 4, 5],
    'a second donation this month changes nothing' => ['2026-03-01', 4, 4],
    'a missed month starts over' => ['2026-01-01', 4, 1],
]);

it('continues a December streak in January', function () {
    $this->travelTo('2026-01-05');
    $user = User::factory()->create(['streak' => 4, 'streak_month' => '2025-12-01']);

    $user->recordDonationForStreak();

    expect($user->refresh()->streak)->toBe(5);
});

it('checks whether the streak is still valid', function (string $lastStreakMonth, int $expectedStreak) {
    $this->travelTo('2026-03-15');
    $user = User::factory()->create(['streak' => 4, 'streak_month' => $lastStreakMonth]);

    $user->refreshStreak();

    expect($user->refresh()->streak)->toBe($expectedStreak);
})->with([
    'donated this month' => ['2026-03-01', 4],
    'donated last month, still time this month' => ['2026-02-01', 4],
    'missed last month' => ['2026-01-01', 0],
]);

it('keeps the streak going while a monthly donation is running', function () {
    $this->travelTo('2026-01-10');
    $user = User::factory()->create(['streak' => 1, 'streak_month' => '2026-01-01']);
    streakMonthlyDonation($user);

    $this->travelTo('2026-04-02');
    $user->refreshStreak();

    expect($user->refresh()->streak)->toBe(4)
        ->and($user->streak_month->toDateString())->toBe('2026-04-01');
});

it('ends the streak when the monthly donation is paused or stopped', function (string $attribute) {
    $this->travelTo('2026-01-10');
    $user = User::factory()->create(['streak' => 1, 'streak_month' => '2026-01-01']);
    streakMonthlyDonation($user, [$attribute => now()]);

    $this->travelTo('2026-04-02');
    $user->refreshStreak();

    expect($user->refresh()->streak)->toBe(0)
        ->and($user->streak_month)->toBeNull();
})->with(['paused_at', 'stopped_at']);

it('shows the checked streak on the profile page', function () {
    $this->travelTo('2026-03-15');
    $user = User::factory()->create(['streak' => 4, 'streak_month' => '2026-01-01']);

    $this->actingAs($user)->get(route('account'))->assertOk()->assertSee('0 months');

    expect($user->refresh()->streak)->toBe(0);
});

it('resets expired streaks with the scheduled command', function () {
    $this->travelTo('2026-03-01');
    $expired = User::factory()->create(['streak' => 4, 'streak_month' => '2026-01-01']);
    $valid = User::factory()->create(['streak' => 2, 'streak_month' => '2026-02-01']);

    $this->artisan('app:refresh-donation-streaks')->assertSuccessful();

    expect($expired->refresh()->streak)->toBe(0)
        ->and($valid->refresh()->streak)->toBe(2);
});

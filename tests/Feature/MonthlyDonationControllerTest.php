<?php

use App\Mail\MonthlyDonationStopped;
use App\Models\Donate;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

function activeMonthlyDonation(User $user): Donate
{
    $project = Project::query()->create([
        'name' => 'Bangkok River Cleanup',
        'target_amount' => 50000,
        'progress' => 0,
        'region' => 'Asia',
        'country' => 'Thailand',
        'status' => 'In Progress',
    ]);

    return Donate::query()->create([
        'user_id' => $user->id,
        'project_id' => $project->id,
        'amount' => 1000,
        'next_payment' => now()->addDays(30)->toDateString(),
        'status' => Donate::STATUS_FULFILLED,
        'monthly' => true,
    ]);
}

it('offers a cancel button for each monthly donation on the overview', function () {
    $user = User::factory()->create();
    $donation = activeMonthlyDonation($user);

    $this
        ->actingAs($user)
        ->get(route('account.donations.monthly'))
        ->assertOk()
        ->assertSee("confirm-stop-donation-{$donation->id}", false)
        ->assertSee(route('account.donations.monthly.stop', $donation), false);
});

it('cancels a monthly donation and emails the donor a confirmation', function () {
    Mail::fake();
    $user = User::factory()->create();
    $donation = activeMonthlyDonation($user);

    $this
        ->actingAs($user)
        ->patch(route('account.donations.monthly.stop', $donation))
        ->assertRedirect(route('account.donations.monthly'))
        ->assertSessionHas('status');

    expect($donation->refresh()->stopped_at)->not->toBeNull()
        ->and($donation->next_payment)->toBeNull();

    Mail::assertSent(MonthlyDonationStopped::class, fn (MonthlyDonationStopped $mail): bool => $mail->hasTo($user->email));

    (new MonthlyDonationStopped($donation))
        ->assertSeeInHtml('€10,00')
        ->assertSeeInHtml('No further payments will be taken');
});

it('does not let a donor cancel someone else\'s monthly donation', function () {
    Mail::fake();
    $donation = activeMonthlyDonation(User::factory()->create());

    $this
        ->actingAs(User::factory()->create())
        ->patch(route('account.donations.monthly.stop', $donation))
        ->assertNotFound();

    expect($donation->refresh()->stopped_at)->toBeNull();
    Mail::assertNothingSent();
});

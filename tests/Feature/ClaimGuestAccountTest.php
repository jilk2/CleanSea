<?php

use App\Mail\ClaimGuestAccount;
use App\Mail\DonationConfirmed;
use App\Models\Donate;
use App\Models\Fish;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

function createPaidDonationFor(User $user): Donate
{
    return Donate::query()->create([
        'user_id' => $user->id,
        'project_id' => Project::factory()->create()->id,
        'amount' => 2500,
        'status' => Donate::STATUS_FULFILLED,
        'monthly' => false,
    ]);
}

/**
 * @return array{name: string, surname: string, password: string, password_confirmation: string}
 */
function claimDetails(array $overrides = []): array
{
    return [
        'name' => 'Alex',
        'surname' => 'Morgan',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
        ...$overrides,
    ];
}

it('puts a link to claim the account in the donation confirmation of a guest donor', function () {
    $guest = User::factory()->guest()->create();

    $content = (new DonationConfirmed(createPaidDonationFor($guest)))->render();

    expect($content)
        ->toContain('Create my account')
        ->toContain('/account/claim/'.$guest->id.'?expires=');
});

it('leaves the claim link out of the donation confirmation of an account holder', function () {
    $user = User::factory()->create();

    $content = (new DonationConfirmed(createPaidDonationFor($user)))->render();

    expect($content)
        ->not->toContain('/account/claim/')
        ->toContain('See your fishdex');
});

it('tells a guest donor on the thank-you page that an account link was emailed', function () {
    $this
        ->withSession(['completed_donation' => [
            'donation' => ['frequency' => 'one_time', 'amount' => 25, 'currency' => 'EUR', 'country' => 'Thailand', 'project_id' => 1],
            'contact' => ['name' => 'Alex Morgan', 'email' => 'alex@example.com', 'companyName' => null],
            'projectName' => 'Bangkok River Cleanup',
            'nextPaymentDate' => null,
            'accountEmail' => 'alex@example.com',
            'donatedAsGuest' => true,
        ]])
        ->get(route('donate.thank-you'))
        ->assertOk()
        ->assertSeeText('We have emailed a link to alex@example.com. Use it to create a free account');
});

it('shows the claim form for a valid link', function () {
    $guest = User::factory()->guest()->create(['email' => 'alex@example.com']);
    createPaidDonationFor($guest);

    $this
        ->get($guest->claimUrl())
        ->assertOk()
        ->assertSeeText('You have made 1 donation with alex@example.com.');
});

it('refuses a claim link without a valid signature', function () {
    $guest = User::factory()->guest()->create();

    $this->get(route('guest-account.claim', $guest))->assertForbidden();
    $this->post(route('guest-account.claim.store', $guest), claimDetails())->assertForbidden();

    expect($guest->refresh()->guest)->toBeTrue();
});

it('refuses an expired claim link', function () {
    $guest = User::factory()->guest()->create();
    $claimUrl = $guest->claimUrl();

    $this->travel(User::CLAIM_LINK_LIFETIME_DAYS + 1)->days();

    $this->get($claimUrl)->assertForbidden();
});

it('turns the guest account into a real account that keeps its donations', function () {
    $guest = User::factory()->guest()->create();
    $donation = createPaidDonationFor($guest);

    $this
        ->post($guest->claimUrl(), claimDetails(['name' => 'Alexandra']))
        ->assertRedirect(route('account.donations.history'))
        ->assertSessionHas('status', 'Your account is ready. Your earlier donations are saved in it.');

    $guest->refresh();

    $this->assertAuthenticatedAs($guest);
    expect($guest->guest)->toBeFalse()
        ->and($guest->name)->toBe('Alexandra')
        ->and($guest->email_verified_at)->not->toBeNull()
        ->and(Hash::check('new-password', $guest->password))->toBeTrue()
        ->and($donation->refresh()->user_id)->toBe($guest->id);
});

it('awards the account fish when the guest account is claimed, not before', function () {
    $accountFish = Fish::factory()->create();
    $guest = User::factory()->guest()->create();

    $guest->awardFish();
    expect($guest->fish()->exists())->toBeFalse();

    $this->post($guest->claimUrl(), claimDetails());

    expect($guest->fish()->pluck('fish.id')->all())->toBe([$accountFish->id]);
});

it('keeps the guest account unclaimed when the passwords do not match', function () {
    $guest = User::factory()->guest()->create();

    $this
        ->post($guest->claimUrl(), claimDetails(['password_confirmation' => 'something-else']))
        ->assertSessionHasErrors(['password' => 'The password field confirmation does not match.']);

    $this->assertGuest();
    expect($guest->refresh()->guest)->toBeTrue();
});

it('sends an already claimed account to the login instead of changing its password', function () {
    $user = User::factory()->create();
    $claimUrl = URL::temporarySignedRoute('guest-account.claim.store', now()->addDay(), ['user' => $user->id]);

    $this
        ->post($claimUrl, claimDetails())
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'This account has already been created. Log in with your password.');

    $this->assertGuest();
    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

it('emails a claim link instead of registering when the email has a guest account', function () {
    Mail::fake();
    $guest = User::factory()->guest()->create(['email' => 'alex@example.com']);

    $this
        ->from(route('donate.create'))
        ->post('/register', [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertRedirect(route('donate.create'))
        ->assertSessionHas('status', 'Check your inbox: we have sent a link to alex@example.com to finish creating your account.');

    Mail::assertSent(ClaimGuestAccount::class, fn (ClaimGuestAccount $mail): bool => $mail->hasTo('alex@example.com'));
    $this->assertGuest();
    expect(User::query()->count())->toBe(1)
        ->and($guest->refresh()->guest)->toBeTrue();
});

it('still refuses to register an email that belongs to a claimed account', function () {
    Mail::fake();
    User::factory()->create(['email' => 'alex@example.com']);

    $this
        ->post('/register', [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])
        ->assertSessionHasErrors(['email' => 'The email has already been taken.']);

    Mail::assertNothingSent();
});

it('claims the guest account when its owner resets the password', function () {
    Notification::fake();
    $guest = User::factory()->guest()->create();

    $this->post('/forgot-password', ['email' => $guest->email]);

    Notification::assertSentTo($guest, ResetPassword::class, function (ResetPassword $notification) use ($guest): bool {
        $this
            ->post('/reset-password', [
                'token' => $notification->token,
                'email' => $guest->email,
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])
            ->assertSessionHasNoErrors();

        return true;
    });

    expect($guest->refresh()->guest)->toBeFalse()
        ->and($guest->email_verified_at)->not->toBeNull();
});

it('escapes the name of the guest in the claim email', function () {
    $guest = User::factory()->guest()->make(['name' => "<script>alert('x')</script>"]);
    $guest->id = 1;

    $content = (new ClaimGuestAccount($guest))->render();

    expect($content)
        ->toContain('&lt;script&gt;')
        ->not->toContain("<script>alert('x')</script>");
});

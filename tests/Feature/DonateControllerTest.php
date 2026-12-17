<?php

use App\Enums\FishCriterion;
use App\Mail\DonationConfirmed;
use App\Mail\MonthlyDonationStarted;
use App\Models\Donate;
use App\Models\Fish;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

function createDonationProject(string $name = 'Bangkok River Cleanup', string $country = 'Thailand'): int
{
    return DB::table('projects')->insertGetId([
        'name' => $name,
        'target_amount' => 50000,
        'progress' => 0,
        'region' => 'Asia',
        'country' => $country,
        'status' => 'In Progress',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

/**
 * @return array{amount: int|float, currency: string, frequency: string, country: string, project_id: int}
 */
function pendingDonation(int $projectId, array $overrides = []): array
{
    return [
        'amount' => 25,
        'currency' => 'EUR',
        'frequency' => 'one_time',
        'country' => 'Thailand',
        'project_id' => $projectId,
        ...$overrides,
    ];
}

/**
 * @return array{card_number: string, expiry_month: string, expiry_year: string, cvc: string}
 */
function mockCardDetails(): array
{
    return [
        'card_number' => '1234567812345678',
        'expiry_month' => '12',
        'expiry_year' => '30',
        'cvc' => '123',
    ];
}

it('requires a project before continuing to the confirmation page', function () {
    $this
        ->post(route('donate.store'), [
            'frequency' => 'one_time',
            'amount' => '10',
            'currency' => 'EUR',
        ])
        ->assertSessionHasErrors(['country', 'project_id'])
        ->assertSessionMissing('pending_donation');
});

it('saves a confirmed guest donation as pending in cents for a new donor account', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId, ['amount' => 12.5])])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'Alex@Example.com',
        ])
        ->assertRedirect(route('donate.confirmation'));

    $donor = User::query()->where('email', 'alex@example.com')->sole();

    expect($donor->name)->toBe('Alex')
        ->and($donor->surname)->toBe('Morgan')
        ->and($donor->guest)->toBeTrue();

    $this->assertDatabaseHas('donations', [
        'user_id' => $donor->id,
        'project_id' => $projectId,
        'amount' => 1250,
        'next_payment' => null,
        'status' => 'Pending',
        'monthly' => false,
    ]);
});

it('saves the business details of a business donation and shows them after payment', function () {
    Mail::fake();
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'is_business' => '1',
            'company_name' => 'Morgan Shipping B.V.',
            'kvk_number' => '1234 5678',
            'vat_number' => 'nl 1234.56789.b01',
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('donations', [
        'company_name' => 'Morgan Shipping B.V.',
        'kvk_number' => '12345678',
        'vat_number' => 'NL123456789B01',
    ]);

    $this->post(route('donate.payment.store'), mockCardDetails());

    $this->get(route('donate.thank-you'))
        ->assertSeeInOrder(['Morgan Shipping B.V.', 'KvK number', '12345678', 'VAT number', 'NL123456789B01']);

    Mail::assertSent(DonationConfirmed::class, fn (DonationConfirmed $mail): bool => str_contains($mail->render(), 'Morgan Shipping B.V.')
        && str_contains($mail->render(), '12345678')
        && str_contains($mail->render(), 'NL123456789B01'));
});

it('accepts a business donation with only a VAT number', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'is_business' => '1',
            'company_name' => 'Morgan Shipping GmbH',
            'vat_number' => 'DE123456789',
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('donations', ['kvk_number' => null, 'vat_number' => 'DE123456789']);
});

it('rejects invalid business details for a business donation', function (array $businessDetails, array $invalidFields) {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'is_business' => '1',
            ...$businessDetails,
        ])
        ->assertSessionHasErrors($invalidFields);

    $this->assertDatabaseCount('donations', 0);
})->with([
    'no company name' => [['kvk_number' => '12345678'], ['company_name']],
    'no KvK or VAT number' => [['company_name' => 'Morgan Shipping B.V.'], ['kvk_number', 'vat_number']],
    'KvK number with 7 digits' => [['company_name' => 'Morgan Shipping B.V.', 'kvk_number' => '1234567'], ['kvk_number']],
    'VAT number without country code' => [['company_name' => 'Morgan Shipping B.V.', 'vat_number' => '123456789B01'], ['vat_number']],
]);

it('ignores business details when the donation is not a business donation', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'company_name' => 'Morgan Shipping B.V.',
            'kvk_number' => 'not a number',
        ])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('donations', ['company_name' => null, 'kvk_number' => null, 'vat_number' => null]);
});

it('links a guest donation to the existing account with the same email', function () {
    $projectId = createDonationProject();
    $existingUser = User::factory()->create(['email' => 'alex@example.com']);

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ])
        ->assertRedirect(route('donate.confirmation'));

    expect(User::query()->count())->toBe(1)
        ->and($existingUser->refresh()->guest)->toBeFalse();
    $this->assertDatabaseHas('donations', ['user_id' => $existingUser->id, 'amount' => 2500]);
});

it('saves a monthly donation for the logged in user', function () {
    $projectId = createDonationProject();
    $user = User::factory()->create();

    $this
        ->actingAs($user)
        ->withSession(['pending_donation' => pendingDonation($projectId, ['amount' => 10, 'frequency' => 'monthly'])])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Someone',
            'surname' => 'Else',
            'email' => 'someone-else@example.com',
            'accept_terms' => '1',
        ])
        ->assertRedirect(route('donate.confirmation'));

    expect(User::query()->count())->toBe(1);
    $this->assertDatabaseHas('donations', [
        'user_id' => $user->id,
        'amount' => 1000,
        'monthly' => true,
    ]);
});

it('does not save a monthly donation for a guest', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId, ['frequency' => 'monthly'])])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ])
        ->assertRedirect(route('donate.confirmation'));

    $this->assertDatabaseCount('donations', 0);
});

/**
 * @return array{frequency: string, amount: string, currency: string, country: string, project_id: int}
 */
function monthlyDonationForm(int $projectId): array
{
    return [
        'frequency' => 'monthly',
        'amount' => '15',
        'currency' => 'USD',
        'country' => 'Thailand',
        'project_id' => $projectId,
    ];
}

it('asks a guest to log in or register in a modal on the donate page for a monthly donation', function () {
    $projectId = createDonationProject();

    $this
        ->post(route('donate.store'), monthlyDonationForm($projectId))
        ->assertRedirect(route('donate.create'))
        ->assertSessionHas('open_auth_modal', 'register')
        ->assertSessionHas('auth_return_to', route('donate.confirmation'));

    $this
        ->get(route('donate.create'))
        ->assertOk()
        ->assertViewHas('formDefaults', fn (array $defaults): bool => $defaults['frequency'] === 'monthly'
            && $defaults['amount'] === '15'
            && $defaults['currency'] === 'USD')
        ->assertSee('show: true', escape: false)
        ->assertSee('id="auth-panel-register"', escape: false)
        ->assertSee('name="return_to" value="'.route('donate.confirmation').'"', escape: false);
});

it('links a logged in donor to their Fishdex and tells a guest to sign up for one', function () {
    $this
        ->get(route('donate.create'))
        ->assertOk()
        ->assertSeeText('You get your first one just for signing up.')
        ->assertSeeText('you need to log in to see your Fishdex, your donation history and your receipts.')
        ->assertDontSee(route('account.fishdex'));

    $this
        ->actingAs(User::factory()->create())
        ->get(route('donate.create'))
        ->assertOk()
        ->assertSee(route('account.fishdex'))
        ->assertDontSeeText('You get your first one just for signing up.')
        ->assertDontSeeText('you need to log in to see your Fishdex');
});

it('tells a logged out donor on the details step that they need to log in to see their donation', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->get(route('donate.confirmation'))
        ->assertOk()
        ->assertSeeText('You are donating without being logged in.');

    $this
        ->actingAs(User::factory()->create())
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->get(route('donate.confirmation'))
        ->assertOk()
        ->assertDontSeeText('You are donating without being logged in.');
});

it('asks a logged out donor whose email has an account to log in after paying', function () {
    $projectId = createDonationProject();
    User::factory()->create(['email' => 'alex@example.com']);

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);
    $this->post(route('donate.payment.store'), mockCardDetails());

    $this
        ->get(route('donate.thank-you'))
        ->assertOk()
        ->assertSeeText('Log in to see this donation in your account')
        ->assertDontSeeText('Create an account to see your Fishdex and donations');
});

it('tells a guest donor after paying that they need an account to see their Fishdex', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);
    $this->post(route('donate.payment.store'), mockCardDetails());

    $this
        ->get(route('donate.thank-you'))
        ->assertOk()
        ->assertSeeText('Create an account to see your Fishdex and donations')
        ->assertSeeText('so you cannot see your Fishdex, your donation history or your receipts yet.');
});

it('tells the donate page script to open the account modal for a monthly guest donation', function () {
    $projectId = createDonationProject();

    $this
        ->postJson(route('donate.store'), monthlyDonationForm($projectId))
        ->assertOk()
        ->assertExactJson(['requires_account' => true, 'return_to' => route('donate.confirmation')]);

    $this->assertDatabaseCount('donations', 0);
});

it('sends a monthly guest from the confirmation page back to the account modal', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId, ['frequency' => 'monthly'])])
        ->get(route('donate.confirmation'))
        ->assertRedirect(route('donate.create'))
        ->assertSessionHas('open_auth_modal', 'register');
});

it('reopens the account modal with errors when logging in from the donate page fails', function () {
    $projectId = createDonationProject();

    $this->post(route('donate.store'), monthlyDonationForm($projectId));

    $this
        ->from(route('donate.create'))
        ->post(route('login'), [
            'auth_form' => 'login',
            'email' => 'nobody@example.com',
            'password' => 'wrong-password',
            'return_to' => route('donate.confirmation'),
        ])
        ->assertRedirect(route('donate.create'));

    $this
        ->get(route('donate.create'))
        ->assertSee('show: true', escape: false)
        ->assertSee('name="return_to" value="'.route('donate.confirmation').'"', escape: false);

    $this->assertGuest();
});

it('takes a monthly donor to the confirmation page after registering from the modal', function () {
    $projectId = createDonationProject();

    $this->post(route('donate.store'), monthlyDonationForm($projectId));

    $this
        ->post(route('register'), [
            'auth_form' => 'register',
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'return_to' => route('donate.confirmation'),
        ])
        ->assertRedirect(route('donate.confirmation'));

    $this->assertAuthenticated();

    $this
        ->get(route('donate.confirmation'))
        ->assertViewHas('step', 'details')
        ->assertViewHas('details', ['name' => 'Alex', 'surname' => 'Morgan', 'email' => 'alex@example.com']);
});

it('requires contact details before saving the donation', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'))
        ->assertSessionHasErrors(['name', 'surname', 'email']);

    $this->assertDatabaseCount('donations', 0);
});

it('updates the unpaid donation instead of adding another when the donor confirms again', function () {
    $projectId = createDonationProject();
    $contact = ['name' => 'Alex', 'surname' => 'Morgan', 'email' => 'alex@example.com'];

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), $contact);

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId, ['amount' => 50])])
        ->post(route('donate.confirmation.store'), $contact)
        ->assertRedirect(route('donate.confirmation'));

    $this->assertDatabaseCount('donations', 1);
    $this->assertDatabaseHas('donations', ['amount' => 5000, 'status' => 'Pending']);
});

it('switches the confirmation page to the payment step once the donation is saved', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->get(route('donate.confirmation'))
        ->assertViewHas('step', 'details');

    $this->post(route('donate.confirmation.store'), [
        'name' => 'Alex',
        'surname' => 'Morgan',
        'email' => 'alex@example.com',
    ]);

    $this
        ->get(route('donate.confirmation'))
        ->assertOk()
        ->assertViewHas('step', 'payment')
        ->assertSee('Card number')
        ->assertSee('Pay EUR 25.00');
});

it('goes through the details step again after continuing from the donate page', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);

    $this->post(route('donate.store'), [
        'frequency' => 'one_time',
        'amount' => '50',
        'currency' => 'EUR',
        'country' => 'Thailand',
        'project_id' => $projectId,
    ]);

    $this
        ->get(route('donate.confirmation'))
        ->assertViewHas('step', 'details');

    $this
        ->post(route('donate.payment.store'), mockCardDetails())
        ->assertRedirect(route('donate.confirmation'));

    $this->assertDatabaseHas('donations', ['amount' => 2500, 'status' => 'Pending']);
});

it('returns to the prefilled details step from the payment step', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);

    $this
        ->get(route('donate.confirmation', ['step' => 'details']))
        ->assertOk()
        ->assertViewHas('step', 'details')
        ->assertSee('value="alex@example.com"', escape: false);
});

it('redirects to the donation page when there is no donation to pay', function () {
    $this->post(route('donate.payment.store'), mockCardDetails())->assertRedirect(route('donate.create'));
});

it('fulfils the donation after mock payment and shows the thank-you page', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);

    $this
        ->post(route('donate.payment.store'), mockCardDetails())
        ->assertRedirect(route('donate.thank-you'))
        ->assertSessionMissing('pending_donation')
        ->assertSessionMissing('pending_payment');

    $this->assertDatabaseHas('donations', ['amount' => 2500, 'status' => 'Fulfilled', 'next_payment' => null]);

    $this
        ->get(route('donate.thank-you'))
        ->assertOk()
        ->assertSee('Thank you, Alex Morgan!')
        ->assertSee('EUR 25.00')
        ->assertSee('One-time')
        ->assertSee('Bangkok River Cleanup')
        ->assertSee('alex@example.com');
});

it('schedules the next payment 30 days after a monthly donation is made', function (string $donatedOn, string $expectedNextPayment) {
    $this->travelTo($donatedOn);

    $projectId = createDonationProject();

    $this
        ->actingAs(User::factory()->create())
        ->withSession(['pending_donation' => pendingDonation($projectId, ['frequency' => 'monthly'])])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'accept_terms' => '1',
        ]);

    $this->assertDatabaseHas('donations', ['status' => 'Pending', 'next_payment' => null]);

    $this
        ->post(route('donate.payment.store'), mockCardDetails())
        ->assertRedirect(route('donate.thank-you'));

    $donation = Donate::query()->sole();

    expect($donation->status)->toBe(Donate::STATUS_FULFILLED)
        ->and($donation->next_payment->toDateString())->toBe($expectedNextPayment);
})->with([
    '30 days later' => ['2026-01-10', '2026-02-09'],
    'across a short February' => ['2026-01-31', '2026-03-02'],
    'landing on the 28th stays' => ['2026-01-29 18:30', '2026-02-28'],
    'landing on the 29th moves to the 1st' => ['2025-12-30', '2026-02-01'],
    'landing on the 31st moves to the 1st' => ['2026-01-01', '2026-02-01'],
]);

it('keeps the donation pending when the card details are invalid', function () {
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);

    $this
        ->post(route('donate.payment.store'), [
            'card_number' => '1234-abcd',
            'expiry_month' => '13',
            'expiry_year' => '2030',
            'cvc' => '12',
        ])
        ->assertSessionHasErrors(['card_number', 'expiry_month', 'expiry_year', 'cvc']);

    $this->assertDatabaseHas('donations', ['status' => 'Pending']);
});

it('redirects to the donation page when no completed donation exists', function () {
    $this->get(route('donate.thank-you'))->assertRedirect(route('donate.create'));
});

it('renders continue and back controls on the confirmation page', function () {
    $projectId = createDonationProject();

    $response = $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->get(route('donate.confirmation'));

    $response
        ->assertOk()
        ->assertSee('Continue to payment')
        ->assertSee('Go back')
        ->assertSee('Back to donation page');
});

it('renders seeded countries and project choices in the nested selector', function () {
    $this->seed();

    $response = $this->get(route('donate.create'));

    $response->assertOk();

    $content = $response->getContent();

    expect($content)
        ->toContain('id="donation-project-picker-toggle"')
        ->toContain('aria-controls="donation-project-menu"')
        ->toContain('data-country-option')
        ->toContain('data-project-option')
        ->toContain('Select a country')
        ->toContain('Thailand')
        ->toContain('India')
        ->toContain('Indonesia')
        ->toContain('Bangkok River Cleanup')
        ->toContain('Mumbai Mangrove Revival')
        ->toContain('Bali Beach Plastic Recovery');
});

it('only offers projects that have not reached their goal yet, with the fish of their country', function () {
    createDonationProject();
    $completedProjectId = createDonationProject('Watamu Coral Reef Restoration', 'Kenya');
    Project::query()->whereKey($completedProjectId)->update(['status' => Project::STATUS_COMPLETED]);
    Fish::factory()->create(['criteria' => FishCriterion::DonatedToCountry, 'criteria_value' => 'Thailand']);
    Fish::factory()->create(['criteria' => FishCriterion::DonatedToCountry, 'criteria_value' => 'Kenya']);

    $this->get(route('donate.create', ['project' => $completedProjectId]))
        ->assertOk()
        ->assertSee('Bangkok River Cleanup')
        ->assertSee('Unlock by donating to Thailand')
        ->assertDontSee('Watamu Coral Reef Restoration')
        ->assertDontSee('Unlock by donating to Kenya')
        ->assertSee('id="donation-project" name="project_id" value=""', false);
});

it('does not accept a donation to a project that has reached its goal', function () {
    $projectId = createDonationProject();
    Project::query()->whereKey($projectId)->update(['status' => Project::STATUS_COMPLETED]);

    $this
        ->post(route('donate.store'), pendingDonation($projectId))
        ->assertSessionHasErrors(['country', 'project_id'])
        ->assertSessionMissing('pending_donation');
});

it('does not save a donation to a project that reached its goal after it was chosen', function () {
    $projectId = createDonationProject();

    $this->post(route('donate.store'), pendingDonation($projectId))->assertSessionHasNoErrors();
    Project::query()->whereKey($projectId)->update(['status' => Project::STATUS_COMPLETED]);

    $this
        ->post(route('donate.confirmation.store'), ['name' => 'Sam', 'surname' => 'Sailor', 'email' => 'sam@example.com'])
        ->assertRedirect(route('donate.create'))
        ->assertSessionHasErrors(['project_id' => 'The selected project is no longer available. Please choose another project.']);

    expect(Donate::query()->count())->toBe(0);
});

/**
 * @param  array<string, mixed>  $overrides
 */
function createProjectArticle(int $projectId, array $overrides = []): int
{
    return DB::table('articles')->insertGetId([
        'user_id' => User::factory()->create()->id,
        'project_id' => $projectId,
        'title' => 'River barriers installed',
        'summary' => 'New barriers catch plastic before it reaches the sea.',
        'text' => 'Full article text.',
        'image_path' => 'images/article.jpg',
        'created_at' => now(),
        'updated_at' => now(),
        ...$overrides,
    ]);
}

it('preselects the project of the article the donor came from', function () {
    createDonationProject();
    $projectId = createDonationProject('Manila Bay Cleanup', 'Philippines');

    $this->get(route('donate.create', ['project' => $projectId]))
        ->assertOk()
        ->assertSee('id="donation-country" name="country" value="Philippines"', false)
        ->assertSee('id="donation-project" name="project_id" value="'.$projectId.'"', false);
});

it('ignores an unknown linked project', function () {
    $this->get(route('donate.create', ['project' => 999]))
        ->assertOk()
        ->assertSee('id="donation-project" name="project_id" value=""', false);
});

it('shows the linked article for its project and the latest article for other projects', function () {
    $projectId = createDonationProject();
    $otherProjectId = createDonationProject('Manila Bay Cleanup', 'Philippines');
    $linkedArticleId = createProjectArticle($projectId, ['title' => 'Linked update', 'created_at' => now()->subWeek()]);
    createProjectArticle($projectId, ['title' => 'Newest update']);
    createProjectArticle($otherProjectId, ['title' => 'Older Manila update', 'created_at' => now()->subWeek()]);
    createProjectArticle($otherProjectId, ['title' => 'Latest Manila update']);

    $this->get(route('donate.create', ['project' => $projectId, 'article' => $linkedArticleId]))
        ->assertOk()
        ->assertSee('Linked update')
        ->assertDontSee('Newest update')
        ->assertSee('Latest Manila update')
        ->assertDontSee('Older Manila update')
        ->assertSee('New barriers catch plastic before it reaches the sea.');
});

it('fills in the details of a logged in donor making a one-time donation', function () {
    $projectId = createDonationProject();
    $user = User::factory()->create(['name' => 'Alex', 'surname' => 'Morgan', 'email' => 'alex@example.com']);

    $this
        ->actingAs($user)
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->get(route('donate.confirmation'))
        ->assertOk()
        ->assertViewHas('details', ['name' => 'Alex', 'surname' => 'Morgan', 'email' => 'alex@example.com'])
        ->assertDontSee('name="accept_terms"', false);
});

it('asks the donor to agree to the terms and conditions before a monthly donation is confirmed', function () {
    $projectId = createDonationProject();

    $this
        ->actingAs(User::factory()->create())
        ->withSession(['pending_donation' => pendingDonation($projectId, ['frequency' => 'monthly'])])
        ->get(route('donate.confirmation'))
        ->assertOk()
        ->assertSee('name="accept_terms"', false)
        ->assertSee('href="'.route('donate.terms').'"', false)
        ->assertSee('now and every month');
});

it('shows the monthly donation terms and conditions page', function () {
    $this->get(route('donate.terms'))
        ->assertOk()
        ->assertSee('Terms and conditions')
        ->assertSee('every 30 days')
        ->assertSee('no minimum term')
        ->assertSee(config('donations.organisation.name'))
        ->assertSee(config('donations.organisation.chamber_of_commerce_number'))
        ->assertSee(config('donations.terms_version'));
});

it('requires the donor to agree to the monthly donation terms', function () {
    $projectId = createDonationProject();

    $this
        ->actingAs(User::factory()->create())
        ->withSession(['pending_donation' => pendingDonation($projectId, ['frequency' => 'monthly'])])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ])
        ->assertSessionHasErrors('accept_terms');

    expect(Donate::query()->count())->toBe(0);
});

it('records when and which terms the donor agreed to for a monthly donation only', function (string $frequency, bool $isMonthly) {
    $this->freezeTime();
    $projectId = createDonationProject();

    $this
        ->actingAs(User::factory()->create())
        ->withSession(['pending_donation' => pendingDonation($projectId, ['frequency' => $frequency])])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'accept_terms' => '1',
        ])
        ->assertSessionHasNoErrors();

    $donation = Donate::query()->sole();

    expect($donation->terms_accepted_at?->toDateTimeString())->toBe($isMonthly ? now()->toDateTimeString() : null)
        ->and($donation->terms_version)->toBe($isMonthly ? config('donations.terms_version') : null);
})->with([
    'monthly' => ['monthly', true],
    'one-time' => ['one_time', false],
]);

it('emails the terms to the donor after the first monthly payment', function () {
    Mail::fake();
    $projectId = createDonationProject();
    $user = User::factory()->create();

    $this
        ->actingAs($user)
        ->withSession(['pending_donation' => pendingDonation($projectId, ['frequency' => 'monthly'])])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
            'accept_terms' => '1',
        ]);

    $this->post(route('donate.payment.store'), mockCardDetails());

    Mail::assertSent(MonthlyDonationStarted::class, fn (MonthlyDonationStarted $mail): bool => $mail->hasTo($user->email));
    $donation = Donate::query()->sole();
    expect($donation->confirmation_sent_at)->not->toBeNull();

    (new MonthlyDonationStarted($donation))
        ->assertSeeInHtml('€25,00 per month')
        ->assertSeeInHtml($donation->next_payment->format('d/m/Y'))
        ->assertSeeInHtml(config('donations.terms_version'))
        ->assertSeeInHtml(route('account.donations.monthly'));

    $this
        ->get(route('donate.thank-you'))
        ->assertSee('emailed a confirmation of your monthly donation')
        ->assertSee(route('account.donations.monthly'));
});

it('does not email subscription terms for a one-time donation', function () {
    Mail::fake();
    $projectId = createDonationProject();

    $this
        ->withSession(['pending_donation' => pendingDonation($projectId)])
        ->post(route('donate.confirmation.store'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);

    $this->post(route('donate.payment.store'), mockCardDetails());

    Mail::assertNothingSent();
});

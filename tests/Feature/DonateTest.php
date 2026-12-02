<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

test('one-time donations proceed to the confirmation form without signing in', function () {
    $donation = [
        'frequency' => 'one_time',
        'amount' => '25',
        'currency' => 'EUR',
    ];

    $response = $this->post(route('donate.store'), $donation);

    $response->assertRedirect(route('donate.confirmation'));
    $response->assertSessionHas('pending_donation', $donation);
    $this->assertGuest();

    $this->get(route('donate.confirmation'))
        ->assertOk()
        ->assertSee('name="name"', false)
        ->assertSee('value=""', false)
        ->assertSee('name="surname"', false)
        ->assertSee('name="email"', false);
});

test('donation form lists countries and projects from the projects table', function () {
    DB::table('projects')->insert([
        [
            'name' => 'North Sea Cleanup',
            'target_amount' => 1000,
            'progress' => 100,
            'region' => 'North Sea',
            'country' => 'Netherlands',
            'status' => 'In Progress',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Coastal Restoration',
            'target_amount' => 2000,
            'progress' => 300,
            'region' => 'North Sea',
            'country' => 'Netherlands',
            'status' => 'In Progress',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Pacific Cleanup',
            'target_amount' => 3000,
            'progress' => 500,
            'region' => 'Pacific',
            'country' => 'Japan',
            'status' => 'In Progress',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $response = $this->get(route('donate.create'));

    $response
        ->assertOk()
        ->assertSee('value="Netherlands"', false)
        ->assertSee('value="Japan"', false)
        ->assertSee('label="Netherlands"', false)
        ->assertSee('maxlength="8"', false)
        ->assertSee('data-maximum-amount="99999"', false)
        ->assertSee('id="donation-amount" name="amount" value="10"', false)
        ->assertSee('data-amount="10" aria-pressed="true"', false)
        ->assertSee('North Sea Cleanup')
        ->assertSee('Coastal Restoration')
        ->assertSee('Pacific Cleanup')
        ->assertDontSee('Approximate yearly contribution')
        ->assertDontSee('× 53');

    expect(substr_count($response->getContent(), 'value="Netherlands"'))->toBe(1);
});

test('selected country and project are carried to donation confirmation', function () {
    $projectId = DB::table('projects')->insertGetId([
        'name' => 'North Sea Cleanup',
        'target_amount' => 1000,
        'progress' => 100,
        'region' => 'North Sea',
        'country' => 'Netherlands',
        'status' => 'In Progress',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $response = $this->post(route('donate.store'), [
        'frequency' => 'one_time',
        'amount' => '25',
        'currency' => 'EUR',
        'country' => 'Netherlands',
        'project_id' => (string) $projectId,
    ]);

    $response->assertRedirect(route('donate.confirmation'));
    $response->assertSessionHas('pending_donation', [
        'frequency' => 'one_time',
        'amount' => '25',
        'currency' => 'EUR',
        'country' => 'Netherlands',
        'project_id' => (string) $projectId,
    ]);

    $this->get(route('donate.confirmation'))
        ->assertOk()
        ->assertSee('Netherlands')
        ->assertSee('North Sea Cleanup')
        ->assertSee('1.4k bottles')
        ->assertDontSee('× 53');
});

test('a project cannot be selected under a different country', function () {
    $projectId = DB::table('projects')->insertGetId([
        'name' => 'Pacific Cleanup',
        'target_amount' => 1000,
        'progress' => 100,
        'region' => 'Pacific',
        'country' => 'Japan',
        'status' => 'In Progress',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->post(route('donate.store'), [
        'frequency' => 'one_time',
        'amount' => '25',
        'currency' => 'EUR',
        'country' => 'Netherlands',
        'project_id' => (string) $projectId,
    ])
        ->assertSessionHasErrors('project_id')
        ->assertSessionMissing('pending_donation');
});

test('confirmation form includes a business toggle and hidden company name field', function () {
    $this->withSession([
        'pending_donation' => [
            'frequency' => 'one_time',
            'amount' => '25',
            'currency' => 'EUR',
        ],
    ])
        ->get(route('donate.confirmation'))
        ->assertOk()
        ->assertSee('name="is_business"', false)
        ->assertSee('name="company_name"', false)
        ->assertSee('id="donation-company-field"', false)
        ->assertSee('hidden', false);
});

test('monthly donations require login and return to a prefilled confirmation form', function () {
    $user = User::factory()->create([
        'name' => 'Ada Lovelace Byron',
    ]);

    $donation = [
        'frequency' => 'monthly',
        'amount' => '25',
        'currency' => 'USD',
    ];

    $response = $this->post(route('donate.store'), $donation);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('pending_donation', $donation);
    $response->assertSessionHas(
        'url.intended',
        route('donate.confirmation', absolute: false),
    );

    $loginResponse = $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $loginResponse->assertRedirect(route('donate.confirmation', absolute: false));
    $this->assertAuthenticatedAs($user);

    $this->get(route('donate.confirmation'))
        ->assertOk()
        ->assertSee('name="name"', false)
        ->assertSee('value="Ada"', false)
        ->assertSee('name="surname"', false)
        ->assertSee('value="Lovelace Byron"', false)
        ->assertSee('name="email"', false)
        ->assertSee('value="'.$user->email.'"', false);
});

test('authenticated monthly donations proceed to a prefilled confirmation form', function () {
    $user = User::factory()->create([
        'name' => 'Grace Hopper',
    ]);

    $donation = [
        'frequency' => 'monthly',
        'amount' => '10',
        'currency' => 'EUR',
    ];

    $response = $this->actingAs($user)->post(route('donate.store'), $donation);

    $response->assertRedirect(route('donate.confirmation'));
    $response->assertSessionHas('pending_donation', $donation);

    $this->get(route('donate.confirmation'))
        ->assertOk()
        ->assertSee('value="Grace"', false)
        ->assertSee('value="Hopper"', false)
        ->assertSee('value="'.$user->email.'"', false);
});

test('donation frequency amount and currency are required and valid', function () {
    $response = $this->post(route('donate.store'), []);

    $response->assertSessionHasErrors([
        'frequency' => 'The frequency field is required.',
        'amount' => 'The amount field is required.',
        'currency' => 'The currency field is required.',
    ]);
});

test('a donation of exactly 50 cents is accepted', function () {
    $donation = [
        'frequency' => 'one_time',
        'amount' => '0.50',
        'currency' => 'EUR',
    ];

    $this->post(route('donate.store'), $donation)
        ->assertRedirect(route('donate.confirmation'))
        ->assertSessionHas('pending_donation', $donation);
});

test('donations below 50 cents are rejected', function () {
    $this->post(route('donate.store'), [
        'frequency' => 'one_time',
        'amount' => '0.49',
        'currency' => 'EUR',
    ])
        ->assertSessionHasErrors([
            'amount' => 'The amount field must be at least 0.5.',
        ]);
});

test('a donation of 99999 is accepted', function () {
    $donation = [
        'frequency' => 'one_time',
        'amount' => '99999',
        'currency' => 'EUR',
    ];

    $this->post(route('donate.store'), $donation)
        ->assertRedirect(route('donate.confirmation'))
        ->assertSessionHas('pending_donation', $donation);
});

test('donations above 99999 are rejected', function () {
    $this->post(route('donate.store'), [
        'frequency' => 'one_time',
        'amount' => '99999.01',
        'currency' => 'EUR',
    ])
        ->assertSessionHasErrors([
            'amount' => 'The amount field must not be greater than 99999.',
        ]);
});

test('amounts using exponent notation are rejected', function () {
    $this->post(route('donate.store'), [
        'frequency' => 'one_time',
        'amount' => '1e3',
        'currency' => 'EUR',
    ])
        ->assertSessionHasErrors('amount');
});

test('one-time impact estimates are calculated and rounded up on the server', function () {
    $this->get(route('donate.impact', [
        'amount' => '0.50',
        'frequency' => 'one_time',
    ]))
        ->assertOk()
        ->assertJsonPath('impact', '27 bottles');
});

test('monthly impact estimates are calculated and formatted on the server', function () {
    $this->get(route('donate.impact', [
        'amount' => '10',
        'frequency' => 'monthly',
    ]))
        ->assertOk()
        ->assertJsonPath('impact', '6.4k bottles per year');
});

test('impact estimates use k formatting at one thousand bottles', function () {
    $this->getJson(route('donate.impact', [
        'amount' => '18.86',
        'frequency' => 'one_time',
    ]))
        ->assertOk()
        ->assertJsonPath('impact', '1k bottles');
});

test('impact estimates use M formatting and round upward for millions', function () {
    $this->getJson(route('donate.impact', [
        'amount' => '18868',
        'frequency' => 'one_time',
    ]))
        ->assertOk()
        ->assertJsonPath('impact', '1.1M bottles');
});

test('impact estimates switch to M when upward rounding reaches one million', function () {
    $this->getJson(route('donate.impact', [
        'amount' => '18866.05',
        'frequency' => 'one_time',
    ]))
        ->assertOk()
        ->assertJsonPath('impact', '1M bottles');
});

test('impact estimates reject amounts above the donation limit', function () {
    $this->getJson(route('donate.impact', [
        'amount' => '99999.01',
        'frequency' => 'monthly',
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('amount');
});

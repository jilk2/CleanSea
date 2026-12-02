<?php

use App\Models\User;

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

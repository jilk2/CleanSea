<?php

it('shows a thank-you summary after a valid donation confirmation', function () {
    $response = $this
        ->withSession([
            'pending_donation' => [
                'amount' => 25,
                'currency' => 'EUR',
                'frequency' => 'one_time',
                'country' => 'Netherlands',
            ],
        ])
        ->post(route('donate.thank-you'), [
            'name' => 'Alex',
            'surname' => 'Morgan',
            'email' => 'alex@example.com',
        ]);

    $response
        ->assertOk()
        ->assertSee('Thank you, Alex Morgan!')
        ->assertSee('EUR 25.00')
        ->assertSee('One-time')
        ->assertSee('Netherlands')
        ->assertSee('alex@example.com')
        ->assertSee('no payment has been processed');
});

it('redirects to the donation page when no pending donation exists', function () {
    $response = $this->post(route('donate.thank-you'), [
        'name' => 'Alex',
        'surname' => 'Morgan',
        'email' => 'alex@example.com',
    ]);

    $response->assertRedirect(route('donate.create'));
});

it('requires contact details before showing the thank-you page', function () {
    $response = $this
        ->withSession([
            'pending_donation' => [
                'amount' => 25,
                'currency' => 'EUR',
                'frequency' => 'one_time',
            ],
        ])
        ->post(route('donate.thank-you'));

    $response->assertSessionHasErrors(['name', 'surname', 'email']);
});

it('renders submit and back controls on the confirmation page', function () {
    $response = $this
        ->withSession([
            'pending_donation' => [
                'amount' => 25,
                'currency' => 'EUR',
                'frequency' => 'one_time',
            ],
        ])
        ->get(route('donate.confirmation'));

    $response
        ->assertOk()
        ->assertSee('Submit donation')
        ->assertSee('Go back')
        ->assertSee('Back to donation page');
});

it('shows seeded projects in the project dropdown before a country is selected', function () {
    $this->seed();

    $response = $this->get(route('donate.create'));

    $response->assertOk();

    $content = $response->getContent();

    expect($content)
        ->toContain('Bangkok River Cleanup')
        ->toContain('Philippines Mangrove Restoration')
        ->toContain('Montego Bay Coastal Cleanup')
        ->not->toMatch('/<select(?=[^>]*id="donation-project")[^>]*\sdisabled(?=[\s>])[^>]*>/')
        ->not->toMatch('/<optgroup(?=[^>]*\shidden(?=[\s>]))[^>]*>/');
});

<?php

use App\Models\NewsletterSubscriber;
use App\Models\User;

/**
 * @return array<string, string>
 */
function newsletterRegistration(array $overrides = []): array
{
    return [
        'name' => 'Test',
        'surname' => 'User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'return_to' => url('/'),
        ...$overrides,
    ];
}

it('offers the newsletter checkbox in the register form', function () {
    $this->get('/')->assertOk()->assertSee('name="newsletter"', escape: false);
});

it('signs a new user up for the newsletter when they tick the checkbox', function () {
    $this->post('/register', newsletterRegistration(['newsletter' => '1']))->assertRedirect();

    $user = User::query()->where('email', 'test@example.com')->sole();

    $this->assertDatabaseHas('newsletter_subscribers', ['user_id' => $user->id, 'email' => 'test@example.com']);
});

it('does not sign a new user up without the checkbox', function () {
    $this->post('/register', newsletterRegistration())->assertRedirect();

    $this->assertDatabaseCount('newsletter_subscribers', 0);
});

it('links an earlier footer subscription to the new account', function () {
    NewsletterSubscriber::factory()->create(['email' => 'test@example.com']);

    $this->post('/register', newsletterRegistration())->assertRedirect();

    $user = User::query()->where('email', 'test@example.com')->sole();

    $this->assertDatabaseCount('newsletter_subscribers', 1);
    $this->assertDatabaseHas('newsletter_subscribers', ['user_id' => $user->id, 'email' => 'test@example.com']);
});

it('signs a visitor up from the footer form', function () {
    $this
        ->from('/updates')
        ->post(route('newsletter.subscribe'), ['newsletter_email' => 'Visitor@Example.com'])
        ->assertRedirect('/updates')
        ->assertSessionHas('newsletter_status');

    $this->assertDatabaseHas('newsletter_subscribers', ['user_id' => null, 'email' => 'visitor@example.com']);
});

it('links a footer subscription to the account with that email and keeps a single row', function () {
    $user = User::factory()->create(['email' => 'alex@example.com']);

    $this->post(route('newsletter.subscribe'), ['newsletter_email' => 'alex@example.com']);
    $this->post(route('newsletter.subscribe'), ['newsletter_email' => 'alex@example.com']);

    $this->assertDatabaseCount('newsletter_subscribers', 1);
    $this->assertDatabaseHas('newsletter_subscribers', ['user_id' => $user->id, 'email' => 'alex@example.com']);
});

it('shows the newsletter status on the privacy settings page', function (bool $isSubscribed, string $expectedButton) {
    $user = User::factory()->create();

    if ($isSubscribed) {
        NewsletterSubscriber::factory()->create(['user_id' => $user->id, 'email' => $user->email]);
    }

    $this->actingAs($user)->get(route('settings.privacy'))->assertOk()->assertSee($expectedButton);
})->with([
    'subscribed' => [true, 'Unsubscribe from the newsletter'],
    'not subscribed' => [false, 'Subscribe to the newsletter'],
]);

it('subscribes the user from the privacy settings', function () {
    $user = User::factory()->create(['email' => 'alex@example.com']);

    $this
        ->actingAs($user)
        ->post(route('settings.newsletter.subscribe'))
        ->assertRedirect(route('settings.privacy'))
        ->assertSessionHas('status');

    $this->actingAs($user)->post(route('settings.newsletter.subscribe'));

    $this->assertDatabaseCount('newsletter_subscribers', 1);
    $this->assertDatabaseHas('newsletter_subscribers', ['user_id' => $user->id, 'email' => 'alex@example.com']);
});

it('unsubscribes the user, including a footer subscription with their email', function () {
    $user = User::factory()->create(['email' => 'alex@example.com']);
    NewsletterSubscriber::factory()->create(['email' => 'alex@example.com']);
    $otherSubscriber = NewsletterSubscriber::factory()->create();

    $this
        ->actingAs($user)
        ->delete(route('settings.newsletter.unsubscribe'))
        ->assertRedirect(route('settings.privacy'));

    $this->assertDatabaseMissing('newsletter_subscribers', ['email' => 'alex@example.com']);
    $this->assertModelExists($otherSubscriber);
});

it('requires an account to change the newsletter from the privacy settings', function () {
    $this->post(route('settings.newsletter.subscribe'))->assertRedirect(route('login'));
    $this->delete(route('settings.newsletter.unsubscribe'))->assertRedirect(route('login'));
});

it('rejects an invalid email in the footer form', function () {
    $this
        ->post(route('newsletter.subscribe'), ['newsletter_email' => 'not-an-email'])
        ->assertSessionHasErrorsIn('newsletter', 'newsletter_email');

    $this->assertDatabaseCount('newsletter_subscribers', 0);
});

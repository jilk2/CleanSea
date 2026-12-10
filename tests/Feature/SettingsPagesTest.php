<?php

use App\Models\User;

it('shows the settings sidebar on every settings page and marks the current page', function (string $routeName) {
    $this
        ->actingAs(User::factory()->create())
        ->get(route($routeName))
        ->assertOk()
        ->assertSeeInOrder(['Account settings', 'Privacy settings', 'Billing &amp; Donations', 'Manage donations', 'Donation history'], false)
        ->assertSee('href="'.route($routeName).'"', false)
        ->assertSee('aria-current="page"', false);
})->with([
    'account settings' => 'profile.edit',
    'privacy settings' => 'settings.privacy',
    'manage donations' => 'account.donations.monthly',
    'donation history' => 'account.donations.history',
]);

it('requires an account to open the privacy settings', function () {
    $this->get(route('settings.privacy'))->assertRedirect(route('login'));
});

it('links only to the settings page, not the donation pages, from the profile menu', function () {
    $this
        ->actingAs(User::factory()->create())
        ->get(route('home'))
        ->assertOk()
        ->assertSee('href="'.route('profile.edit').'"', false)
        ->assertDontSee('href="'.route('account.donations.monthly').'"', false)
        ->assertDontSee('href="'.route('account.donations.history').'"', false);
});

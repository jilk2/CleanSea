<?php

use App\Models\User;

test('the login page opens the login modal on the page the visitor came from', function () {
    $this
        ->get('/login', ['referer' => route('updates.index')])
        ->assertRedirect(route('updates.index'))
        ->assertSessionHas('open_auth_modal', 'login');

    $this
        ->get(route('updates.index'))
        ->assertOk()
        ->assertSee('id="auth-panel-login"', escape: false)
        ->assertSee('name="return_to" value="'.route('updates.index').'"', escape: false);
});

test('the login modal opens on the home page when the visitor came from a page that needs an account', function () {
    $this
        ->get('/login', ['referer' => route('account')])
        ->assertRedirect(url('/'))
        ->assertSessionHas('open_auth_modal', 'login');
});

test('users return to the page they logged in from', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
        'return_to' => route('updates.index'),
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('updates.index'));
});

test('users go to the home page after logging in when the return page is not on this site or guest only', function (string $returnTo) {
    $user = User::factory()->create();

    $this
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'return_to' => $returnTo,
        ])
        ->assertRedirect(url('/'));
})->with([
    'other site' => 'https://example.com/phishing',
    'guest only page' => '/forgot-password',
]);

test('users go to the page that needed an account after logging in', function () {
    $user = User::factory()->create();

    $this->get(route('account'))->assertRedirect(route('login'));

    $this
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'return_to' => route('updates.index'),
        ])
        ->assertRedirect(route('account'));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});

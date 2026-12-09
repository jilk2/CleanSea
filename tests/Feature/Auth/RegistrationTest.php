<?php

test('the register page opens the register modal on the page the visitor came from', function () {
    $this
        ->get('/register', ['referer' => route('donate.create')])
        ->assertRedirect(route('donate.create'))
        ->assertSessionHas('open_auth_modal', 'register');

    $this
        ->get(route('donate.create'))
        ->assertOk()
        ->assertSee('id="auth-panel-register"', escape: false);
});

test('new users can register and return to the page they registered from', function () {
    $response = $this->post('/register', [
        'name' => 'Test',
        'surname' => 'User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'return_to' => url('/'),
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(url('/'));
});

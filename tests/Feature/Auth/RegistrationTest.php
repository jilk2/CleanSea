<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
    $response->assertSee('Donate Now');
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'newsletter' => '1',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('profile.edit', absolute: false));
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'name' => 'Test User',
        'last_name' => 'User',
        'newsletter_subscribed' => true,
    ]);
});

test('new users can register without opting into the newsletter', function () {
    $response = $this->post('/register', [
        'name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('profile.edit', absolute: false));
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'newsletter_subscribed' => false,
    ]);
});

test('last name is required to register', function () {
    $response = $this->post('/register', [
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('last_name');
    $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
});

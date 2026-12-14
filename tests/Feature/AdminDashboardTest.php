<?php

use App\Models\Article;
use App\Models\Faq;
use App\Models\User;

it('sends guests to the login page', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

it('refuses users who are not administrators', function () {
    $this
        ->actingAs(User::factory()->create())
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('shows administrators how many articles and FAQ articles there are', function () {
    Article::factory()->count(2)->create();
    Faq::factory()->count(3)->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['2', 'articles published', '3', 'questions answered']);
});

it('links to the admin dashboard from the navigation only for administrators', function (bool $isAdmin) {
    $user = User::factory()->state(['admin' => $isAdmin])->create();

    $response = $this->actingAs($user)->get(route('home'))->assertOk();

    $isAdmin
        ? $response->assertSee('href="'.route('admin.dashboard').'"', false)
        : $response->assertDontSee('href="'.route('admin.dashboard').'"', false);
})->with([
    'administrator' => true,
    'regular user' => false,
]);

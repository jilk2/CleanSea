<?php

use App\Models\Article;
use App\Models\Faq;
use App\Models\Project;
use App\Models\SupportTicket;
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

it('shows administrators how many projects are in progress and completed', function () {
    Project::factory()->count(2)->create(['status' => Project::STATUS_IN_PROGRESS]);
    Project::factory()->create(['status' => Project::STATUS_COMPLETED]);

    $this
        ->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['2', 'projects in progress', '1 completed']);
});

it('shows administrators how many support tickets are open', function () {
    SupportTicket::factory()->count(3)->create();
    SupportTicket::factory()->create(['status' => SupportTicket::STATUS_IN_PROGRESS]);
    SupportTicket::factory()->resolved()->create();

    $this
        ->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSeeInOrder(['3', 'open tickets', '1 in progress']);
});

it('links to the account page from the admin sidebar', function () {
    $this
        ->actingAs(User::factory()->admin()->create())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('href="'.route('account').'"', false);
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

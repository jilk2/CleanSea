<?php

use App\Models\User;

it('shows the profile tabs with the current tab marked and a link to edit the profile', function (string $routeName, string $activeTab) {
    $user = User::factory()->create(['name' => 'Alex']);

    $this
        ->actingAs($user)
        ->get(route($routeName))
        ->assertOk()
        ->assertSee('Alex')
        ->assertSee('href="'.route('profile.edit').'"', false)
        ->assertSeeInOrder(['href="'.route($routeName).'"', 'aria-current="page"', $activeTab], false);
})->with([
    'info' => ['account', 'Info'],
    'fishdex' => ['account.fishdex', 'Fishdex'],
]);

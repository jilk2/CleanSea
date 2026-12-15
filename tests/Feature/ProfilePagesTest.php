<?php

use App\Models\Fish;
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

it('writes out how to unlock a fish that has not been collected yet', function () {
    $user = User::factory()->create();
    Fish::factory()->donationCount(3)->create();

    $this
        ->actingAs($user)
        ->get(route('account.fishdex'))
        ->assertOk()
        ->assertSeeText('Undiscovered fish')
        ->assertSeeText('Make 3 donations.');
});

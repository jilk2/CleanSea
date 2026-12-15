<?php

use App\Models\Fish;
use App\Models\User;

it('unequips a fish when it is selected for its current badge slot', function () {
    $user = User::factory()->create();
    $herring = Fish::factory()->create(['name' => 'Herring']);
    $mackerel = Fish::factory()->create(['name' => 'Mackerel']);

    $user->fish()->attach($herring, ['badge_slot' => 1]);
    $user->fish()->attach($mackerel, ['badge_slot' => 2]);

    $this
        ->actingAs($user)
        ->post(route('account.fishdex.badge', $herring), ['badge_slot' => 1])
        ->assertRedirect(route('account.fishdex'))
        ->assertSessionHas('status', 'Fish unequipped as a badge.');

    $this->assertDatabaseHas('fish_users', [
        'user_id' => $user->getKey(),
        'fish_id' => $herring->getKey(),
        'badge_slot' => null,
    ]);
    $this->assertDatabaseHas('fish_users', [
        'user_id' => $user->getKey(),
        'fish_id' => $mackerel->getKey(),
        'badge_slot' => 2,
    ]);
});

it('replaces the fish in a badge slot when a different fish is selected', function () {
    $user = User::factory()->create();
    $herring = Fish::factory()->create(['name' => 'Herring']);
    $mackerel = Fish::factory()->create(['name' => 'Mackerel']);

    $user->fish()->attach($herring, ['badge_slot' => 1]);
    $user->fish()->attach($mackerel);

    $this
        ->actingAs($user)
        ->post(route('account.fishdex.badge', $mackerel), ['badge_slot' => 1])
        ->assertRedirect(route('account.fishdex'))
        ->assertSessionHas('status', 'Fish equipped as a badge.');

    $this->assertDatabaseHas('fish_users', [
        'user_id' => $user->getKey(),
        'fish_id' => $herring->getKey(),
        'badge_slot' => null,
    ]);
    $this->assertDatabaseHas('fish_users', [
        'user_id' => $user->getKey(),
        'fish_id' => $mackerel->getKey(),
        'badge_slot' => 1,
    ]);
});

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
        ->from(route('account.fishdex', ['page' => 2]))
        ->post(route('account.fishdex.badge', $herring), ['badge_slot' => 1])
        ->assertRedirect(route('account.fishdex', ['page' => 2]))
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
        ->from(route('account.fishdex'))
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

it('shows the name, description and unlock requirement of a collected fish in its details', function () {
    $user = User::factory()->create();
    $clownfish = Fish::factory()->donationCount(2)->create([
        'name' => 'Clownfish',
        'description' => 'Lives between the arms of sea anemones.',
    ]);
    $user->fish()->attach($clownfish);

    $this
        ->actingAs($user)
        ->get(route('account.fishdex'))
        ->assertOk()
        ->assertSeeText('Clownfish')
        ->assertSeeText('Lives between the arms of sea anemones.')
        ->assertSeeText('Make 2 donations.');
});

it('keeps the name and description of an undiscovered fish hidden in its details', function () {
    $user = User::factory()->create();
    Fish::factory()->donationCount(3)->create([
        'name' => 'Pufferfish',
        'description' => 'Blows itself up when it is scared.',
    ]);

    $this
        ->actingAs($user)
        ->get(route('account.fishdex'))
        ->assertOk()
        ->assertSeeText('Undiscovered fish')
        ->assertSeeText('Make 3 donations.')
        ->assertDontSeeText('Pufferfish')
        ->assertDontSeeText('Blows itself up when it is scared.');
});

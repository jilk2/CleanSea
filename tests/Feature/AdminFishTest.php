<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

/**
 * There is no Fish model or factory yet: the fishdex is still being built.
 */
function insertFish(string $name): int
{
    return DB::table('fish')->insertGetId([
        'name' => $name,
        'description' => 'A small orange fish that lives among sea anemones.',
        'icon_path' => 'images/fish/clownfish-icon.png',
        'criteria' => 'Make your first donation.',
        'image_path' => 'images/fish/clownfish.png',
        'region' => 'North Sea',
    ]);
}

it('refuses users who are not administrators', function () {
    $this
        ->actingAs(User::factory()->create())
        ->get(route('admin.fish.index'))
        ->assertForbidden();
});

it('lists every fish of the fishdex', function () {
    insertFish('Clownfish');
    insertFish('Herring');

    $this
        ->actingAs($this->admin)
        ->get(route('admin.fish.index'))
        ->assertOk()
        ->assertSeeInOrder(['Clownfish', 'Herring']);
});

it('shows the fish forms', function () {
    $fishId = insertFish('Clownfish');

    $this->actingAs($this->admin)->get(route('admin.fish.create'))->assertOk();
    $this->actingAs($this->admin)->get(route('admin.fish.edit', $fishId))->assertOk()->assertSee('Clownfish');
});

it('answers not found for a fish that does not exist', function () {
    $this
        ->actingAs($this->admin)
        ->get(route('admin.fish.edit', 999))
        ->assertNotFound();
});

it('requires every fish field, an icon and an image', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), [])
        ->assertSessionHasErrors([
            'name' => 'The name field is required.',
            'region' => 'The region field is required.',
            'description' => 'The description field is required.',
            'criteria' => 'The unlock criteria field is required.',
            'icon' => 'The icon field is required.',
            'image' => 'The image field is required.',
        ]);
});

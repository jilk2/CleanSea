<?php

use App\Enums\FishCriterion;
use App\Models\Fish;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->admin = User::factory()->admin()->create();
});

/**
 * @return array<string, mixed>
 */
function validFishInput(array $overrides = []): array
{
    return [
        'name' => 'Clownfish',
        'region' => 'Pacific Ocean',
        'description' => 'A small orange fish that lives among sea anemones.',
        'criteria' => FishCriterion::Registered->value,
        'icon' => UploadedFile::fake()->image('clownfish-icon.gif'),
        'image' => UploadedFile::fake()->image('clownfish.gif'),
        ...$overrides,
    ];
}

it('refuses users who are not administrators', function () {
    $this
        ->actingAs(User::factory()->create())
        ->post(route('admin.fish.store'), validFishInput())
        ->assertForbidden();

    expect(Fish::query()->count())->toBe(0);
});

it('lists every fish with how to unlock it and how many users collected it', function () {
    $clownfish = Fish::factory()->donationCount(1)->create(['name' => 'Clownfish']);
    Fish::factory()->create(['name' => 'Herring']);
    $clownfish->users()->attach(User::factory()->count(2)->create());

    $this
        ->actingAs($this->admin)
        ->get(route('admin.fish.index'))
        ->assertOk()
        ->assertSeeInOrder(['Clownfish', 'Make your first donation.', '2 users', 'Herring', 'Make an account.', '0 users']);
});

it('shows the fish forms', function () {
    $fish = Fish::factory()->donationTotal(2550)->create();

    $this->actingAs($this->admin)->get(route('admin.fish.create'))->assertOk();
    $this
        ->actingAs($this->admin)
        ->get(route('admin.fish.edit', $fish))
        ->assertOk()
        ->assertSee($fish->name)
        ->assertSee('value="25.50"', false);
});

it('answers not found for a fish that does not exist', function () {
    $this
        ->actingAs($this->admin)
        ->get(route('admin.fish.edit', 999))
        ->assertNotFound();
});

it('adds a fish with an uploaded icon and image', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), validFishInput())
        ->assertRedirect(route('admin.fish.index'))
        ->assertSessionHas('status', 'The fish "Clownfish" has been added to the fishdex.');

    $fish = Fish::query()->sole();

    expect($fish)
        ->name->toBe('Clownfish')
        ->region->toBe('Pacific Ocean')
        ->description->toBe('A small orange fish that lives among sea anemones.')
        ->criteria->toBe(FishCriterion::Registered)
        ->criteria_value->toBeNull();

    Storage::disk('public')->assertExists([$fish->icon_path, $fish->image_path]);
});

it('stores the value of the chosen unlock criterion', function (FishCriterion $criterion, array $input, string $storedValue, string $requirement) {
    Project::factory()->create(['country' => 'Thailand']);

    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), validFishInput(['criteria' => $criterion->value, ...$input]))
        ->assertSessionHasNoErrors();

    expect(Fish::query()->sole())
        ->criteria->toBe($criterion)
        ->criteria_value->toBe($storedValue)
        ->requirement()->toBe($requirement);
})->with([
    'number of donations' => [FishCriterion::DonationCount, ['donation_count' => 3], '3', 'Make 3 donations.'],
    'total donated in euros, stored in cents' => [FishCriterion::DonationTotal, ['donation_total' => '25.50'], '2550', 'Donate €25.50 in total.'],
    'donated to a country' => [FishCriterion::DonatedToCountry, ['country' => 'Thailand'], 'Thailand', 'Make a donation to Thailand.'],
]);

it('requires every fish field, an icon and an image', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), [])
        ->assertSessionHasErrors([
            'name' => 'The name field is required.',
            'region' => 'The region field is required.',
            'description' => 'The description field is required.',
            'criteria' => 'The unlock criterion field is required.',
            'icon' => 'The icon field is required.',
            'image' => 'The GIF field is required.',
        ]);

    expect(Fish::query()->count())->toBe(0);
});

it('only accepts a GIF for the icon and the fishdex image', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), validFishInput([
            'icon' => UploadedFile::fake()->image('clownfish-icon.png'),
            'image' => UploadedFile::fake()->image('clownfish.png'),
        ]))
        ->assertSessionHasErrors(['icon', 'image']);

    expect(Fish::query()->count())->toBe(0);
});

it('requires the value of the chosen unlock criterion', function (FishCriterion $criterion, string $field, string $message) {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), validFishInput(['criteria' => $criterion->value]))
        ->assertSessionHasErrors([$field => $message]);

    expect(Fish::query()->count())->toBe(0);
})->with([
    [FishCriterion::DonationCount, 'donation_count', 'The number of donations field is required.'],
    [FishCriterion::DonationTotal, 'donation_total', 'The total donated field is required.'],
    [FishCriterion::DonatedToCountry, 'country', 'The country field is required.'],
]);

it('rejects a country without a project', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), validFishInput([
            'criteria' => FishCriterion::DonatedToCountry->value,
            'country' => 'Atlantis',
        ]))
        ->assertSessionHasErrors(['country' => 'The selected country is invalid.']);

    expect(Fish::query()->count())->toBe(0);
});

it('rejects a country whose projects have all reached their goal', function () {
    Project::factory()->create(['country' => 'Kenya', 'status' => Project::STATUS_COMPLETED]);

    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), validFishInput([
            'criteria' => FishCriterion::DonatedToCountry->value,
            'country' => 'Kenya',
        ]))
        ->assertSessionHasErrors(['country' => 'The selected country is invalid.']);

    expect(Fish::query()->count())->toBe(0);
});

it('ignores the values of the unlock criteria that were not chosen', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.fish.store'), validFishInput([
            'criteria' => FishCriterion::Registered->value,
            'donation_count' => 'not a number',
            'country' => 'Atlantis',
        ]))
        ->assertSessionHasNoErrors();

    expect(Fish::query()->sole()->criteria_value)->toBeNull();
});

it('keeps the current icon and image when no new ones are uploaded', function () {
    $fish = Fish::factory()->create();

    $this
        ->actingAs($this->admin)
        ->put(route('admin.fish.update', $fish), validFishInput([
            'name' => 'Renamed fish',
            'criteria' => FishCriterion::DonationCount->value,
            'donation_count' => 2,
            'icon' => null,
            'image' => null,
        ]))
        ->assertRedirect(route('admin.fish.index'))
        ->assertSessionHasNoErrors();

    expect($fish->fresh())
        ->name->toBe('Renamed fish')
        ->criteria->toBe(FishCriterion::DonationCount)
        ->criteria_value->toBe('2')
        ->icon_path->toBe($fish->icon_path)
        ->image_path->toBe($fish->image_path);
});

it('replaces an uploaded image and deletes the old file', function () {
    $oldImagePath = UploadedFile::fake()->image('old.png')->store('images/fish/uploads', 'public');
    $fish = Fish::factory()->create(['image_path' => $oldImagePath]);

    $this
        ->actingAs($this->admin)
        ->put(route('admin.fish.update', $fish), validFishInput(['icon' => null]))
        ->assertSessionHasNoErrors();

    $newImagePath = $fish->fresh()->image_path;

    expect($newImagePath)->not->toBe($oldImagePath);
    Storage::disk('public')->assertMissing($oldImagePath);
    Storage::disk('public')->assertExists($newImagePath);
});

it('deletes a fish and its uploaded images but leaves seeded images alone', function () {
    $uploadedIconPath = UploadedFile::fake()->image('icon.png')->store('images/fish/uploads', 'public');
    Storage::disk('public')->put('images/fish/herring.png', 'seeded image');
    $fish = Fish::factory()->create(['icon_path' => $uploadedIconPath, 'image_path' => 'images/fish/herring.png']);

    $this
        ->actingAs($this->admin)
        ->delete(route('admin.fish.destroy', $fish))
        ->assertRedirect(route('admin.fish.index'))
        ->assertSessionHas('status', 'The fish "'.$fish->name.'" has been deleted from the fishdex.');

    $this->assertModelMissing($fish);
    Storage::disk('public')->assertMissing($uploadedIconPath);
    Storage::disk('public')->assertExists('images/fish/herring.png');
});

<?php

use App\Models\Quote;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    Storage::fake('public');

    $this->admin = User::factory()->admin()->create();
});

/**
 * The path of an uploaded quote photo on the public disk, without the storage/ prefix the public folder serves it from.
 */
function quotePhotoOnDisk(string $imagePath): string
{
    return Str::after($imagePath, 'storage/');
}

it('refuses users who are not administrators', function () {
    $quote = Quote::factory()->create();

    $this
        ->actingAs(User::factory()->create())
        ->delete(route('admin.quotes.destroy', $quote))
        ->assertForbidden();

    $this->assertModelExists($quote);
});

it('lists every quote', function () {
    $quotes = Quote::factory()->count(2)->create();

    $this
        ->actingAs($this->admin)
        ->get(route('admin.quotes.index'))
        ->assertOk()
        ->assertSee($quotes[0]->quote)
        ->assertSee($quotes[1]->quote);
});

it('shows the quote forms', function () {
    $quote = Quote::factory()->create();

    $this->actingAs($this->admin)->get(route('admin.quotes.create'))->assertOk();
    $this->actingAs($this->admin)->get(route('admin.quotes.edit', $quote))->assertOk()->assertSee($quote->quote);
});

it('adds a quote with an uploaded photo', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.quotes.store'), [
            'quote' => 'Every river we clean is a step closer to a clean ocean.',
            'name' => 'Sofia',
            'image' => UploadedFile::fake()->image('sofia.jpg'),
        ])
        ->assertRedirect(route('admin.quotes.index'))
        ->assertSessionHas('status', 'The quote by Sofia has been added.');

    $quote = Quote::query()->sole();

    expect($quote)
        ->quote->toBe('Every river we clean is a step closer to a clean ocean.')
        ->name->toBe('Sofia')
        ->image_path->toStartWith('storage/'.Quote::UPLOAD_DIRECTORY.'/');
    Storage::disk('public')->assertExists(quotePhotoOnDisk($quote->image_path));
});

it('requires a quote, a name and a photo', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.quotes.store'), [])
        ->assertSessionHasErrors([
            'quote' => 'The quote field is required.',
            'name' => 'The name field is required.',
            'image' => 'The photo field is required.',
        ]);

    expect(Quote::query()->count())->toBe(0);
});

it('keeps the current photo when no new one is uploaded', function () {
    $quote = Quote::factory()->create();

    $this
        ->actingAs($this->admin)
        ->put(route('admin.quotes.update', $quote), [
            'quote' => 'Updated quote.',
            'name' => 'Updated name',
        ])
        ->assertRedirect(route('admin.quotes.index'))
        ->assertSessionHasNoErrors();

    expect($quote->fresh())
        ->quote->toBe('Updated quote.')
        ->name->toBe('Updated name')
        ->image_path->toBe($quote->image_path);
});

it('replaces an uploaded photo and deletes the old file', function () {
    $oldImagePath = 'storage/'.UploadedFile::fake()->image('old.jpg')->store(Quote::UPLOAD_DIRECTORY, 'public');
    $quote = Quote::factory()->create(['image_path' => $oldImagePath]);

    $this
        ->actingAs($this->admin)
        ->put(route('admin.quotes.update', $quote), [
            'quote' => $quote->quote,
            'name' => $quote->name,
            'image' => UploadedFile::fake()->image('new.jpg'),
        ])
        ->assertSessionHasNoErrors();

    $newImagePath = $quote->fresh()->image_path;

    expect($newImagePath)->not->toBe($oldImagePath);
    Storage::disk('public')->assertMissing(quotePhotoOnDisk($oldImagePath));
    Storage::disk('public')->assertExists(quotePhotoOnDisk($newImagePath));
});

it('deletes a quote and its uploaded photo', function () {
    $imagePath = 'storage/'.UploadedFile::fake()->image('photo.jpg')->store(Quote::UPLOAD_DIRECTORY, 'public');
    $quote = Quote::factory()->create(['name' => 'Daan', 'image_path' => $imagePath]);

    $this
        ->actingAs($this->admin)
        ->delete(route('admin.quotes.destroy', $quote))
        ->assertRedirect(route('admin.quotes.index'))
        ->assertSessionHas('status', 'The quote by Daan has been deleted.');

    $this->assertModelMissing($quote);
    Storage::disk('public')->assertMissing(quotePhotoOnDisk($imagePath));
});

it('leaves the photos of the seeded quotes alone when deleting', function () {
    Storage::disk('public')->put('images/employees/daan.jpg', 'seeded photo');
    $quote = Quote::factory()->create(['image_path' => 'images/employees/daan.jpg']);

    $this
        ->actingAs($this->admin)
        ->delete(route('admin.quotes.destroy', $quote))
        ->assertRedirect(route('admin.quotes.index'));

    Storage::disk('public')->assertExists('images/employees/daan.jpg');
});

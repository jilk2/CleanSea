<?php

use App\Models\Article;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

beforeEach(function () {
    Storage::fake('public');

    $this->admin = User::factory()->admin()->create();
});

it('refuses users who are not administrators', function () {
    $this
        ->actingAs(User::factory()->create())
        ->post(route('admin.articles.store'), [
            'project_id' => Project::factory()->create()->id,
            'title' => 'Not allowed',
            'summary' => 'Summary',
            'text' => 'Text',
            'image' => UploadedFile::fake()->image('header.jpg'),
        ])
        ->assertForbidden();

    expect(Article::query()->count())->toBe(0);
});

it('lists every article', function () {
    $articles = Article::factory()->count(2)->create();

    $this
        ->actingAs($this->admin)
        ->get(route('admin.articles.index'))
        ->assertOk()
        ->assertSee($articles[0]->title)
        ->assertSee($articles[1]->title);
});

it('shows the article forms', function (string $routeName) {
    $article = Article::factory()->create();

    $this
        ->actingAs($this->admin)
        ->get(route($routeName, $article))
        ->assertOk()
        ->assertSee($article->project->name);
})->with(['admin.articles.create', 'admin.articles.edit']);

it('publishes a new article with an uploaded header image', function () {
    $project = Project::factory()->create();

    $this
        ->actingAs($this->admin)
        ->post(route('admin.articles.store'), [
            'project_id' => $project->id,
            'title' => 'Beach cleanup in Bangkok',
            'summary' => 'We collected 500 kg of plastic.',
            'text' => 'The full story.',
            'image' => UploadedFile::fake()->image('header.jpg'),
        ])
        ->assertRedirect(route('admin.articles.index'))
        ->assertSessionHas('status', 'The article "Beach cleanup in Bangkok" has been published.');

    $article = Article::query()->sole();

    expect($article)
        ->title->toBe('Beach cleanup in Bangkok')
        ->summary->toBe('We collected 500 kg of plastic.')
        ->text->toBe('The full story.')
        ->project_id->toBe($project->id)
        ->user_id->toBe($this->admin->id)
        ->image_path->toStartWith('storage/articles/');

    Storage::disk('public')->assertExists(Str::after($article->image_path, 'storage/'));
});

it('requires every field and a header image for a new article', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.articles.store'), [])
        ->assertSessionHasErrors([
            'project_id' => 'The project field is required.',
            'title' => 'The title field is required.',
            'summary' => 'The summary field is required.',
            'text' => 'The text field is required.',
            'image' => 'The header image field is required.',
        ]);
});

it('rejects a header image that is not an image', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.articles.store'), [
            'project_id' => Project::factory()->create()->id,
            'title' => 'Title',
            'summary' => 'Summary',
            'text' => 'Text',
            'image' => UploadedFile::fake()->create('script.php', 10, 'application/x-php'),
        ])
        ->assertSessionHasErrors(['image' => 'The header image field must be an image.']);

    expect(Article::query()->count())->toBe(0);
});

it('rejects a project that does not exist', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.articles.store'), [
            'project_id' => 999,
            'title' => 'Title',
            'summary' => 'Summary',
            'text' => 'Text',
            'image' => UploadedFile::fake()->image('header.jpg'),
        ])
        ->assertSessionHasErrors(['project_id' => 'The selected project is invalid.']);
});

it('keeps the current header image when no new one is uploaded', function () {
    $article = Article::factory()->create(['image_path' => 'images/update-header1.png']);

    $this
        ->actingAs($this->admin)
        ->put(route('admin.articles.update', $article), [
            'project_id' => $article->project_id,
            'title' => 'New title',
            'summary' => 'New summary',
            'text' => 'New text',
        ])
        ->assertRedirect(route('admin.articles.index'))
        ->assertSessionHasNoErrors();

    expect($article->fresh())
        ->title->toBe('New title')
        ->summary->toBe('New summary')
        ->text->toBe('New text')
        ->image_path->toBe('images/update-header1.png');
});

it('replaces an uploaded header image and deletes the old file', function () {
    $oldPath = UploadedFile::fake()->image('old.jpg')->store('articles', 'public');
    $article = Article::factory()->create(['image_path' => 'storage/'.$oldPath]);

    $this
        ->actingAs($this->admin)
        ->put(route('admin.articles.update', $article), [
            'project_id' => $article->project_id,
            'title' => $article->title,
            'summary' => $article->summary,
            'text' => $article->text,
            'image' => UploadedFile::fake()->image('new.jpg'),
        ])
        ->assertSessionHasNoErrors();

    $newImagePath = $article->fresh()->image_path;

    expect($newImagePath)->not->toBe('storage/'.$oldPath);
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists(Str::after($newImagePath, 'storage/'));
});

it('deletes an article together with its uploaded header image', function () {
    $imagePath = UploadedFile::fake()->image('header.jpg')->store('articles', 'public');
    $article = Article::factory()->create(['image_path' => 'storage/'.$imagePath]);

    $this
        ->actingAs($this->admin)
        ->delete(route('admin.articles.destroy', $article))
        ->assertRedirect(route('admin.articles.index'));

    $this->assertModelMissing($article);
    Storage::disk('public')->assertMissing($imagePath);
});

<?php

use App\Models\Donate;
use Illuminate\Support\Facades\DB;

it('seeds repeatable projects articles and donations with valid links', function () {
    $this->seed();
    $this->seed();

    $projectId = DB::table('projects')
        ->where('name', 'Bangkok River Cleanup')
        ->value('id');
    $articleId = DB::table('articles')
        ->where('title', 'New River Barriers Stop Plastic in Bangkok')
        ->value('id');
    $imageId = DB::table('images')
        ->where('image_path', 'images/update-header8.png')
        ->value('id');
    $userId = DB::table('users')
        ->where('email', 'demo-content@cleansea.test')
        ->value('id');

    $this->assertDatabaseCount('projects', 28);
    $this->assertDatabaseCount('articles', 37);
    $this->assertDatabaseCount('images', 35);
    $this->assertDatabaseCount('images_articles', 37);
    $this->assertDatabaseCount('donations', 4);
    $this->assertDatabaseHas('articles', [
        'id' => $articleId,
        'title' => 'New River Barriers Stop Plastic in Bangkok',
        'project_id' => $projectId,
        'user_id' => $userId,
        'summary' => 'Floating barriers stop plastic in the Chao Phraya River before it reaches the sea.',
    ]);
    $this->assertDatabaseHas('images_articles', [
        'article_id' => $articleId,
        'image_id' => $imageId,
    ]);
    $this->assertDatabaseHas('donations', [
        'project_id' => $projectId,
        'user_id' => $userId,
        'amount' => 2500,
        'next_payment' => null,
        'status' => 'Fulfilled',
        'monthly' => 0,
    ]);
    $this->assertDatabaseHas('donations', [
        'amount' => 5000,
        'next_payment' => Donate::nextPaymentDate(now())->toDateString(),
        'status' => 'Fulfilled',
        'monthly' => 1,
    ]);
});

it('seeds 2 to 4 projects in each country, with 1 or 2 articles each', function () {
    $this->seed();

    $projectsPerCountry = DB::table('projects')
        ->where('country', '!=', 'Global')
        ->groupBy('country')
        ->selectRaw('country, count(*) as total')
        ->pluck('total', 'country');
    $articlesPerProject = DB::table('projects')
        ->leftJoin('articles', 'articles.project_id', '=', 'projects.id')
        ->groupBy('projects.id')
        ->selectRaw('count(articles.id) as total')
        ->pluck('total');

    expect($projectsPerCountry)->toHaveCount(10)
        ->each->toBeBetween(2, 4)
        ->and($articlesPerProject)->each->toBeBetween(1, 2);
});

it('seeds only article images that exist in the public folder', function () {
    $this->seed();

    expect(DB::table('images')->pluck('image_path'))
        ->each(fn ($imagePath) => expect(public_path($imagePath->value))->toBeFile());
});

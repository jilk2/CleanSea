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

    $this->assertDatabaseCount('projects', 4);
    $this->assertDatabaseCount('articles', 3);
    $this->assertDatabaseCount('images', 3);
    $this->assertDatabaseCount('images_articles', 3);
    $this->assertDatabaseCount('donations', 4);
    $this->assertDatabaseHas('articles', [
        'id' => $articleId,
        'title' => 'New River Barriers Stop Plastic in Bangkok',
        'project_id' => $projectId,
        'user_id' => $userId,
        'summary' => 'Floating barriers stop plastic in the Chao Phraya River before it reaches the sea.',
        'text' => 'CleanSea volunteers have installed floating barriers to collect plastic before it reaches the river mouth. Collected waste is sorted and recycled where possible.',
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

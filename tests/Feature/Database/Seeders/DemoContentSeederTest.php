<?php

use Illuminate\Support\Facades\DB;

it('seeds repeatable projects articles and donations with valid links', function () {
    $this->seed();
    $this->seed();

    $projectId = DB::table('projects')
        ->where('name', 'Bangkok River Cleanup')
        ->value('id');
    $userId = DB::table('users')
        ->where('email', 'demo-content@cleansea.test')
        ->value('id');

    $this->assertDatabaseCount('projects', 3);
    $this->assertDatabaseCount('articles', 3);
    $this->assertDatabaseCount('donations', 4);
    $this->assertDatabaseHas('articles', [
        'title' => 'New River Barriers Stop Plastic in Bangkok',
        'project_id' => $projectId,
        'user_id' => $userId,
    ]);
    $this->assertDatabaseHas('donations', [
        'project_id' => $projectId,
        'user_id' => $userId,
        'amount' => 25,
        'country' => 'Thailand',
        'status' => 'Fulfilled',
        'monthly' => 0,
    ]);
});

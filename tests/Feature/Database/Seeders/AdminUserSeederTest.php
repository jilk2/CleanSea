<?php

use App\Models\User;
use Database\Seeders\AdminUserSeeder;

it('seeds one administrator who can log in and open the admin dashboard', function () {
    $this->seed(AdminUserSeeder::class);
    $this->seed(AdminUserSeeder::class);

    expect(User::query()->where('email', 'admin@cleansea.com')->count())->toBe(1);

    $this->post('/login', [
        'email' => 'admin@cleansea.com',
        'password' => 'admin123',
    ]);

    $this->assertAuthenticated();
    $this->get(route('admin.dashboard'))->assertOk();
});

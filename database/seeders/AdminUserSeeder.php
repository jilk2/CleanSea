<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Create the administrator account for the admin dashboard, or reset it when it already exists.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@cleansea.com']);

        $admin->forceFill([
            'name' => 'CleanSea',
            'surname' => 'Admin',
            'password' => 'admin123',
            'email_verified_at' => $admin->email_verified_at ?? now(),
            'admin' => true,
        ])->save();
    }
}

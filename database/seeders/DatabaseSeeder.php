<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        $this->call(DemoContentSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(FishSeeder::class);
        $this->call(QuoteSeeder::class);
    }
}

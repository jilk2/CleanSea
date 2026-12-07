<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fish = [
            [
                'id' => 1,
                'name' => 'Clownfish',
                'description' => 'A small orange fish that lives among sea anemones.',
                'icon_path' => 'images/fish/clownfish-icon.png',
                'criteria' => 'Collect your first fish.',
                'image_path' => 'images/fish/clownfish.png',
            ],
            [
                'id' => 2,
                'name' => 'Blue Tang',
                'description' => 'A bright blue fish found around coral reefs.',
                'icon_path' => 'images/fish/blue-tang-icon.png',
                'criteria' => 'Make your second discovery.',
                'image_path' => 'images/fish/blue-tang.png',
            ],
            [
                'id' => 3,
                'name' => 'Seahorse',
                'description' => 'A small marine fish known for its unusual shape.',
                'icon_path' => 'images/fish/seahorse-icon.png',
                'criteria' => 'Discover a seahorse.',
                'image_path' => 'images/fish/seahorse.png',
            ],
        ];

        foreach ($fish as $fishItem) {
            DB::table('fish')->updateOrInsert(
                ['id' => $fishItem['id']],
                [
                    'name' => $fishItem['name'],
                    'description' => $fishItem['description'],
                    'icon_path' => $fishItem['icon_path'],
                    'criteria' => $fishItem['criteria'],
                    'image_path' => $fishItem['image_path'],
                ]
            );
        }
    }
}


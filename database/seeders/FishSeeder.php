<?php

namespace Database\Seeders;

use App\Enums\FishCriterion;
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
                'name' => 'Herring',
                'description' => 'A small, oily, pelagic schooling fish native to the North Sea',
                'icon_path' => 'images/fish/herring-icon.png',
                'criteria' => FishCriterion::Registered->value,
                'criteria_value' => null,
                'image_path' => 'images/fish/herring.png',
                'region' => 'North Sea',
            ],
            [
                'id' => 2,
                'name' => 'Clownfish',
                'description' => 'A small orange fish that lives among sea anemones.',
                'icon_path' => 'images/fish/clownfish-icon.png',
                'criteria' => FishCriterion::DonationCount->value,
                'criteria_value' => '1',
                'image_path' => 'images/fish/clownfish.png',
                'region' => 'North Sea',
            ],
            [
                'id' => 3,
                'name' => 'Nile Tilapia',
                'description' => 'A popular, freshwater fish widely farmed in the rivers and ponds of Thailand.',
                'icon_path' => 'images/fish/Nile Tilapia-icon.png',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Thailand',
                'image_path' => 'images/fish/Nile Tilapia.png',
                'region' => 'Thailand',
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
                    'criteria_value' => $fishItem['criteria_value'],
                    'image_path' => $fishItem['image_path'],
                    'region' => $fishItem['region'],
                ]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Enums\FishCriterion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FishSeeder extends Seeder
{
    /**
     * The folder in public/images that holds the fishdex gifs.
     * They are copied to the same path on the public disk, because the views load fish images from storage/.
     */
    private const string FISHDEX_DIRECTORY = 'images/fishdex';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->copyFishdexImagesToPublicDisk();

        $fish = [
            [
                'id' => 1,
                'name' => 'Herring',
                'description' => 'A small, oily, pelagic schooling fish native to the North Sea',
                'icon_path' => self::FISHDEX_DIRECTORY.'/21_haring.gif',
                'criteria' => FishCriterion::Registered->value,
                'criteria_value' => null,
                'image_path' => self::FISHDEX_DIRECTORY.'/21_haring.gif',
                'region' => 'North Sea',
            ],
            [
                'id' => 2,
                'name' => 'Clownfish',
                'description' => 'A small orange fish that lives among sea anemones.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/02_clownvis.gif',
                'criteria' => FishCriterion::DonationCount->value,
                'criteria_value' => '1',
                'image_path' => self::FISHDEX_DIRECTORY.'/02_clownvis.gif',
                'region' => 'North Sea',
            ],
            [
                'id' => 4,
                'name' => 'Neon Tetra',
                'description' => 'A tiny fish with a glowing blue stripe that swims in large groups through the Amazon.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/04_neon_tetra.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Brazil',
                'image_path' => self::FISHDEX_DIRECTORY.'/04_neon_tetra.gif',
                'region' => 'Brazil',
            ],
            [
                'id' => 5,
                'name' => 'Angelfish',
                'description' => 'A tall, flat fish with long fins that glides slowly through calm rivers.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/06_engelvis.gif',
                'criteria' => FishCriterion::DonationCount->value,
                'criteria_value' => '3',
                'image_path' => self::FISHDEX_DIRECTORY.'/06_engelvis.gif',
                'region' => 'South America',
            ],
            [
                'id' => 6,
                'name' => 'Parrotfish',
                'description' => 'A colourful reef fish whose beak-like teeth scrape algae from coral.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/08_papegaaivis.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Jamaica',
                'image_path' => self::FISHDEX_DIRECTORY.'/08_papegaaivis.gif',
                'region' => 'Caribbean',
            ],
            [
                'id' => 7,
                'name' => 'Pufferfish',
                'description' => 'A slow swimmer that blows itself up like a ball when it feels threatened.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/10_kogelvis.gif',
                'criteria' => FishCriterion::DonationTotal->value,
                'criteria_value' => '2500',
                'image_path' => self::FISHDEX_DIRECTORY.'/10_kogelvis.gif',
                'region' => 'Indo-Pacific',
            ],
            [
                'id' => 8,
                'name' => 'Yellow Tang',
                'description' => 'A bright yellow reef fish that keeps coral healthy by grazing on algae.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/12_gele_tang.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Fiji',
                'image_path' => self::FISHDEX_DIRECTORY.'/12_gele_tang.gif',
                'region' => 'Pacific Ocean',
            ],
            [
                'id' => 9,
                'name' => 'Kohaku Koi',
                'description' => 'A white koi with red patches, bred in Japan for hundreds of years.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/14_kohaku.gif',
                'criteria' => FishCriterion::DonationTotal->value,
                'criteria_value' => '10000',
                'image_path' => self::FISHDEX_DIRECTORY.'/14_kohaku.gif',
                'region' => 'Japan',
            ],
            [
                'id' => 10,
                'name' => 'Zebra Danio',
                'description' => 'A small striped fish from the streams of South Asia that is always on the move.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/16_zebra_danio.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'India',
                'image_path' => self::FISHDEX_DIRECTORY.'/16_zebra_danio.gif',
                'region' => 'India',
            ],
            [
                'id' => 11,
                'name' => 'Black Molly',
                'description' => 'A peaceful black fish that can live in both fresh and brackish water.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/18_zwarte_molly.gif',
                'criteria' => FishCriterion::DonationCount->value,
                'criteria_value' => '5',
                'image_path' => self::FISHDEX_DIRECTORY.'/18_zwarte_molly.gif',
                'region' => 'Central America',
            ],
            [
                'id' => 12,
                'name' => 'Butterflyfish',
                'description' => 'A striped reef fish that is often seen swimming in pairs between the coral.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/20_vlinderbaarsvis.gif',
                'criteria' => FishCriterion::DonationTotal->value,
                'criteria_value' => '25000',
                'image_path' => self::FISHDEX_DIRECTORY.'/20_vlinderbaarsvis.gif',
                'region' => 'Philippines',
            ],
            [
                'id' => 13,
                'name' => 'Goldfish',
                'description' => 'A small orange fish that has been kept in ponds and bowls for over a thousand years.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/01_goudvis.gif',
                'criteria' => FishCriterion::DonationCount->value,
                'criteria_value' => '2',
                'image_path' => self::FISHDEX_DIRECTORY.'/01_goudvis.gif',
                'region' => 'East Asia',
            ],
            [
                'id' => 14,
                'name' => 'Blue Tang',
                'description' => 'A bright blue reef fish with a yellow tail that lives on coral reefs.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/03_blauwe_tang.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Indonesia',
                'image_path' => self::FISHDEX_DIRECTORY.'/03_blauwe_tang.gif',
                'region' => 'Indonesia',
            ],
            [
                'id' => 15,
                'name' => 'Koi',
                'description' => 'A large, colourful carp that can live for more than fifty years.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/05_koi.gif',
                'criteria' => FishCriterion::DonationTotal->value,
                'criteria_value' => '5000',
                'image_path' => self::FISHDEX_DIRECTORY.'/05_koi.gif',
                'region' => 'Japan',
            ],
            [
                'id' => 16,
                'name' => 'Red Snapper',
                'description' => 'A pink-red fish that lives near rocky reefs in warm coastal waters.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/07_rode_snapper.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Honduras',
                'image_path' => self::FISHDEX_DIRECTORY.'/07_rode_snapper.gif',
                'region' => 'Honduras',
            ],
            [
                'id' => 17,
                'name' => 'Rainbow Trout',
                'description' => 'A speckled river fish with a pink stripe that needs cold, clean water.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/09_regenboogforel.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Netherlands',
                'image_path' => self::FISHDEX_DIRECTORY.'/09_regenboogforel.gif',
                'region' => 'Netherlands',
            ],
            [
                'id' => 18,
                'name' => 'Sardine',
                'description' => 'A small silver fish that travels along the coast in huge shoals every year.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/11_sardine.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'South Africa',
                'image_path' => self::FISHDEX_DIRECTORY.'/11_sardine.gif',
                'region' => 'South Africa',
            ],
            [
                'id' => 19,
                'name' => 'Betta',
                'description' => 'A fish with long, flowing fins that comes from the rice paddies of Southeast Asia.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/13_betta.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Thailand',
                'image_path' => self::FISHDEX_DIRECTORY.'/13_betta.gif',
                'region' => 'Thailand',
            ],
            [
                'id' => 20,
                'name' => 'Tuna',
                'description' => 'A fast and powerful ocean fish that can swim across entire oceans.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/15_tonijn.gif',
                'criteria' => FishCriterion::DonationTotal->value,
                'criteria_value' => '50000',
                'image_path' => self::FISHDEX_DIRECTORY.'/15_tonijn.gif',
                'region' => 'Atlantic Ocean',
            ],
            [
                'id' => 21,
                'name' => 'Discus',
                'description' => 'A round, flat fish with wavy patterns that lives in the slow rivers of the Amazon.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/17_discusvis.gif',
                'criteria' => FishCriterion::DonatedToCountry->value,
                'criteria_value' => 'Ecuador',
                'image_path' => self::FISHDEX_DIRECTORY.'/17_discusvis.gif',
                'region' => 'Ecuador',
            ],
            [
                'id' => 22,
                'name' => 'Rainbowfish',
                'description' => 'A small fish whose scales shine in many colours, found in the rivers of New Guinea.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/19_regenboogvis.gif',
                'criteria' => FishCriterion::NewsletterSubscriber->value,
                'criteria_value' => null,
                'image_path' => self::FISHDEX_DIRECTORY.'/19_regenboogvis.gif',
                'region' => 'New Guinea',
            ],
            // The Christmas fish: every paid donation in December unlocks the next one, also in later years.
            [
                'id' => 23,
                'name' => 'Santa Fish',
                'description' => 'A jolly fish in a red suit that brings presents to every reef in December.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/22_kerstman_vis.gif',
                'criteria' => FishCriterion::ChristmasDonationCount->value,
                'criteria_value' => '1',
                'image_path' => self::FISHDEX_DIRECTORY.'/22_kerstman_vis.gif',
                'region' => 'North Pole',
            ],
            [
                'id' => 24,
                'name' => 'Christmas Tree Fish',
                'description' => 'A green fish covered in tiny lights that sparkles through the dark winter water.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/23_kerstboomvis.gif',
                'criteria' => FishCriterion::ChristmasDonationCount->value,
                'criteria_value' => '2',
                'image_path' => self::FISHDEX_DIRECTORY.'/23_kerstboomvis.gif',
                'region' => 'North Pole',
            ],
            [
                'id' => 25,
                'name' => 'Reindeer Fish',
                'description' => 'A fast fish with little antlers that pulls Santa Fish across the sea.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/24_rendiervis.gif',
                'criteria' => FishCriterion::ChristmasDonationCount->value,
                'criteria_value' => '3',
                'image_path' => self::FISHDEX_DIRECTORY.'/24_rendiervis.gif',
                'region' => 'North Pole',
            ],
            [
                'id' => 26,
                'name' => 'Candy Cane Fish',
                'description' => 'A striped red and white fish that smells a little like peppermint.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/25_zuurstokvis.gif',
                'criteria' => FishCriterion::ChristmasDonationCount->value,
                'criteria_value' => '4',
                'image_path' => self::FISHDEX_DIRECTORY.'/25_zuurstokvis.gif',
                'region' => 'North Pole',
            ],
            [
                'id' => 27,
                'name' => 'Snow Fish',
                'description' => 'A soft white fish that drifts through icy water like a falling snowflake.',
                'icon_path' => self::FISHDEX_DIRECTORY.'/26_sneeuwvis.gif',
                'criteria' => FishCriterion::ChristmasDonationCount->value,
                'criteria_value' => '5',
                'image_path' => self::FISHDEX_DIRECTORY.'/26_sneeuwvis.gif',
                'region' => 'North Pole',
            ],
        ];

        $this->removeFishNotInList(array_column($fish, 'id'));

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

    /**
     * Remove fish that are not in the list above, such as the Nile Tilapia (3) seeded earlier, which has no fishdex gif.
     * Fish an admin added through the dashboard are kept: their images are in the upload folder.
     * Their rows in fish_users are removed with them, because that foreign key cascades on delete.
     *
     * @param  array<int, int>  $seededFishIds
     */
    private function removeFishNotInList(array $seededFishIds): void
    {
        DB::table('fish')
            ->whereNotIn('id', $seededFishIds)
            ->where('image_path', 'not like', 'images/fish/uploads/%')
            ->delete();
    }

    /**
     * Copy every gif from public/images/fishdex to images/fishdex on the public disk.
     */
    private function copyFishdexImagesToPublicDisk(): void
    {
        foreach (File::files(public_path(self::FISHDEX_DIRECTORY)) as $image) {
            Storage::disk('public')->put(
                self::FISHDEX_DIRECTORY.'/'.$image->getFilename(),
                File::get($image->getPathname()),
            );
        }
    }
}

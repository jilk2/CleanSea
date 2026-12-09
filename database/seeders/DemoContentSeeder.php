<?php

namespace Database\Seeders;

use App\Models\Donate;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $user = User::query()->firstOrCreate(
                ['email' => 'demo-content@cleansea.test'],
                [
                    'name' => 'CleanSea',
                    'surname' => 'Demo User',
                    'password' => Str::random(40),
                ],
            );

            $projects = [
                [
                    'name' => 'CleanSea Global',
                    'target_amount' => 10000000,
                    'progress' => 440,
                    'Region' => 'Global',
                    'Country' => 'Global',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Bangkok River Cleanup',
                    'target_amount' => 50000,
                    'progress' => 30,
                    'region' => 'Asia',
                    'country' => 'Thailand',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Philippines Mangrove Restoration',
                    'target_amount' => 40000,
                    'progress' => 65,
                    'region' => 'Asia',
                    'country' => 'Philippines',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Montego Bay Coastal Cleanup',
                    'target_amount' => 25000,
                    'progress' => 100,
                    'region' => 'Caribbean',
                    'country' => 'Jamaica',
                    'status' => 'Completed',
                ],
                [
                    'name' => 'Bali Beach Plastic Recovery',
                    'target_amount' => 35000,
                    'progress' => 45,
                    'region' => 'Asia',
                    'country' => 'Indonesia',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Mekong Delta Waste Barriers',
                    'target_amount' => 60000,
                    'progress' => 0,
                    'region' => 'Asia',
                    'country' => 'Vietnam',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Mumbai Mangrove Revival',
                    'target_amount' => 45000,
                    'progress' => 80,
                    'region' => 'Asia',
                    'country' => 'India',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Lagos Lagoon Cleanup',
                    'target_amount' => 55000,
                    'progress' => 20,
                    'region' => 'Africa',
                    'country' => 'Nigeria',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Watamu Coral Reef Restoration',
                    'target_amount' => 70000,
                    'progress' => 100,
                    'region' => 'Africa',
                    'country' => 'Kenya',
                    'status' => 'Completed',
                ],
                [
                    'name' => 'Cape Town Kelp Forest Protection',
                    'target_amount' => 38000,
                    'progress' => 0,
                    'region' => 'Africa',
                    'country' => 'South Africa',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Santo Domingo River Interceptors',
                    'target_amount' => 48000,
                    'progress' => 55,
                    'region' => 'Caribbean',
                    'country' => 'Dominican Republic',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Guanabara Bay Cleanup',
                    'target_amount' => 90000,
                    'progress' => 35,
                    'region' => 'South America',
                    'country' => 'Brazil',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Guayaquil Estuary Restoration',
                    'target_amount' => 32000,
                    'progress' => 100,
                    'region' => 'South America',
                    'country' => 'Ecuador',
                    'status' => 'Completed',
                ],
                [
                    'name' => 'Roatán Reef Debris Removal',
                    'target_amount' => 28000,
                    'progress' => 70,
                    'region' => 'Central America',
                    'country' => 'Honduras',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Rotterdam Harbour Litter Traps',
                    'target_amount' => 42000,
                    'progress' => 0,
                    'region' => 'Europe',
                    'country' => 'Netherlands',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Fiji Shoreline Protection',
                    'target_amount' => 30000,
                    'progress' => 100,
                    'region' => 'Oceania',
                    'country' => 'Fiji',
                    'status' => 'Completed',
                ],
            ];

            $projectIds = [];

            foreach ($projects as $project) {
                $projectName = $project['name'];
                unset($project['name']);

                $projectIds[$projectName] = $this->upsertRecord(
                    'projects',
                    ['name' => $projectName],
                    $project,
                );
            }

            $articles = [
                [
                    'title' => 'New River Barriers Stop Plastic in Bangkok',
                    'project' => 'Bangkok River Cleanup',
                    'summary' => 'Floating barriers stop plastic in the Chao Phraya River before it reaches the sea.',
                    'text' => 'CleanSea volunteers have installed floating barriers to collect plastic before it reaches the river mouth. Collected waste is sorted and recycled where possible.',
                    'image_path' => 'images/update-header8.png',
                ],
                [
                    'title' => 'Mangrove Restoration Underway in the Philippines',
                    'project' => 'Philippines Mangrove Restoration',
                    'summary' => 'Local volunteers restore mangroves and remove plastic from the coast.',
                    'text' => 'Local volunteers are removing plastic from mangrove roots and restoring habitat for young fish and other marine life.',
                    'image_path' => 'images/update-header1.png',
                ],
                [
                    'title' => 'Coastal Cleanup Reaches Montego Bay',
                    'project' => 'Montego Bay Coastal Cleanup',
                    'summary' => "Cleanup teams work together to protect Montego Bay's shoreline.",
                    'text' => 'Cleanup teams have removed discarded packaging from the shoreline and worked with nearby residents to keep the coast clean.',
                    'image_path' => 'images/update-header3.png',
                ],
            ];

            foreach ($articles as $article) {
                $projectName = $article['project'];
                $imagePath = $article['image_path'];
                unset($article['project']);
                unset($article['image_path']);

                $articleId = $this->upsertRecord(
                    'articles',
                    ['title' => $article['title']],
                    [
                        'user_id' => $user->getKey(),
                        'project_id' => $projectIds[$projectName],
                        'summary' => $article['summary'],
                        'text' => $article['text'],
                        'image_path' => $imagePath,
                    ],
                );

                $imageId = DB::table('images')->where('image_path', $imagePath)->value('id');

                if ($imageId === null) {
                    $imageId = DB::table('images')->insertGetId(['image_path' => $imagePath]);
                }

                DB::table('images_articles')->updateOrInsert([
                    'article_id' => $articleId,
                    'image_id' => $imageId,
                ], []);
            }

            $donations = [
                [
                    'project' => 'Bangkok River Cleanup',
                    'amount' => 2500,
                    'status' => 'Fulfilled',
                    'monthly' => false,
                ],
                [
                    'project' => 'Bangkok River Cleanup',
                    'amount' => 1000,
                    'status' => 'Pending',
                    'monthly' => true,
                ],
                [
                    'project' => 'Philippines Mangrove Restoration',
                    'amount' => 5000,
                    'status' => 'Fulfilled',
                    'monthly' => true,
                ],
                [
                    'project' => 'Montego Bay Coastal Cleanup',
                    'amount' => 1500,
                    'status' => 'Fulfilled',
                    'monthly' => false,
                ],
            ];

            foreach ($donations as $donation) {
                $projectName = $donation['project'];
                unset($donation['project']);

                $isPaidMonthly = $donation['monthly'] && $donation['status'] === 'Fulfilled';

                $this->upsertRecord(
                    'donations',
                    [
                        'user_id' => $user->getKey(),
                        'project_id' => $projectIds[$projectName],
                        ...$donation,
                    ],
                    [
                        'next_payment' => $isPaidMonthly ? Donate::nextPaymentDate(now())->toDateString() : null,
                    ],
                );
            }
        });
    }

    /**
     * Insert a seed record or update the matching record without changing its creation timestamp.
     *
     * @param  array<string, int|string|bool>  $identity
     * @param  array<string, int|string|bool|null>  $values
     */
    private function upsertRecord(string $table, array $identity, array $values): int
    {
        $query = DB::table($table)->where($identity);
        $existing = $query->first();

        if ($existing !== null) {
            $query->update([
                ...$values,
                'updated_at' => now(),
            ]);

            return (int) $existing->id;
        }

        return (int) DB::table($table)->insertGetId([
            ...$identity,
            ...$values,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

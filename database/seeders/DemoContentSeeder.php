<?php

namespace Database\Seeders;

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
                    'name' => 'CleanSea Demo User',
                    'password' => Str::random(40),
                ],
            );

            $projects = [
                [
                    'name' => 'Bangkok River Cleanup',
                    'text' => 'Floating barriers capture plastic along the Chao Phraya River before it reaches the sea.',
                    'image_path' => 'images/bangkok-update-header.png',
                    'target_amount' => 50000,
                    'progress' => 30,
                    'region' => 'Asia',
                    'country' => 'Thailand',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Philippines Mangrove Restoration',
                    'text' => 'Restore coastal mangroves and remove plastic to protect young fish and marine wildlife.',
                    'image_path' => 'images/update-header1.png',
                    'target_amount' => 40000,
                    'progress' => 65,
                    'region' => 'Asia',
                    'country' => 'Philippines',
                    'status' => 'In Progress',
                ],
                [
                    'name' => 'Montego Bay Coastal Cleanup',
                    'text' => "Remove shoreline waste and protect Montego Bay's coastal habitats through community-led cleanups.",
                    'image_path' => 'images/update-header3.png',
                    'target_amount' => 25000,
                    'progress' => 100,
                    'region' => 'Caribbean',
                    'country' => 'Jamaica',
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
                    'text' => 'CleanSea volunteers have installed floating barriers to collect plastic before it reaches the river mouth. Collected waste is sorted and recycled where possible.',
                    'image_path' => 'images/update-header8.png',
                ],
                [
                    'title' => 'Mangrove Restoration Underway in the Philippines',
                    'project' => 'Philippines Mangrove Restoration',
                    'text' => 'Local volunteers are removing plastic from mangrove roots and restoring habitat for young fish and other marine life.',
                    'image_path' => 'images/update-header1.png',
                ],
                [
                    'title' => 'Coastal Cleanup Reaches Montego Bay',
                    'project' => 'Montego Bay Coastal Cleanup',
                    'text' => 'Cleanup teams have removed discarded packaging from the shoreline and worked with nearby residents to keep the coast clean.',
                    'image_path' => 'images/update-header3.png',
                ],
            ];

            foreach ($articles as $article) {
                $projectName = $article['project'];
                unset($article['project']);

                $this->upsertRecord(
                    'articles',
                    ['title' => $article['title']],
                    [
                        'user_id' => $user->getKey(),
                        'project_id' => $projectIds[$projectName],
                        'text' => $article['text'],
                        'image_path' => $article['image_path'],
                    ],
                );
            }

            $donations = [
                [
                    'project' => 'Bangkok River Cleanup',
                    'amount' => 25,
                    'country' => 'Thailand',
                    'status' => 'Fulfilled',
                    'monthly' => false,
                ],
                [
                    'project' => 'Bangkok River Cleanup',
                    'amount' => 10,
                    'country' => 'Thailand',
                    'status' => 'Pending',
                    'monthly' => true,
                ],
                [
                    'project' => 'Philippines Mangrove Restoration',
                    'amount' => 50,
                    'country' => 'Philippines',
                    'status' => 'Fulfilled',
                    'monthly' => true,
                ],
                [
                    'project' => 'Montego Bay Coastal Cleanup',
                    'amount' => 15,
                    'country' => 'Jamaica',
                    'status' => 'Fulfilled',
                    'monthly' => false,
                ],
            ];

            foreach ($donations as $donation) {
                $projectName = $donation['project'];
                unset($donation['project']);

                $this->upsertRecord(
                    'donations',
                    [
                        'user_id' => $user->getKey(),
                        'project_id' => $projectIds[$projectName],
                        ...$donation,
                    ],
                    [],
                );
            }
        });
    }

    /**
     * Insert a seed record or update the matching record without changing its creation timestamp.
     *
     * @param  array<string, int|string|bool>  $identity
     * @param  array<string, int|string|bool>  $values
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

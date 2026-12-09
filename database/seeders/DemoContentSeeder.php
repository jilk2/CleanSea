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

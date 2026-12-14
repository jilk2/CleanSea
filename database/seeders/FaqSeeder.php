<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * The questions the FAQ page started with, grouped by topic in the order the page shows them.
     *
     * @var array<string, array<string, string>>
     */
    private const array QUESTIONS = [
        Faq::TOPIC_ABOUT => [
            'What does CleanSea do?' => 'CleanSea works to reduce plastic pollution in oceans and rivers by supporting cleanup projects, innovative collection initiatives and local communities around the world.',
            'Where does CleanSea operate?' => 'Our active projects currently include communities in Los Angeles and Bangkok. Project updates and new locations are published on the Updates page.',
            'How can I support a project?' => 'You can make a one-time or monthly donation through the Donate page. You can also follow active projects and their progress on Updates.',
        ],
        Faq::TOPIC_DONATIONS => [
            'Can I make a monthly donation?' => 'Yes. Select Monthly on the Donate page and create or sign in to an account to manage the donation later.',
            'Can I change or pause my donation?' => 'Monthly donations can be edited, paused or stopped from Manage donations in your account menu.',
            'Where can I view my donation history?' => 'Sign in and open Donation history from the Profile menu. You can also download a PDF for completed donations.',
        ],
        Faq::TOPIC_ACCOUNT => [
            'Do I need an account to donate?' => 'You can make a one-time donation as a guest. An account is required for monthly donations and to view your donation history.',
            'How do I update my profile?' => 'Open Profile in the navigation menu, then choose Settings to update your personal information or password.',
            'I forgot my password. What should I do?' => 'Open Login and choose Forgot password. Follow the instructions sent to your registered email address.',
        ],
    ];

    /**
     * Add the starting FAQ questions. Questions that already exist are left as they are, so edits by administrators are kept.
     */
    public function run(): void
    {
        foreach (self::QUESTIONS as $topic => $questions) {
            foreach ($questions as $question => $answer) {
                Faq::query()->firstOrCreate(
                    ['question' => $question],
                    ['topic' => $topic, 'answer' => $answer],
                );
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Quote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuoteSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Inspiring quotes from (example) CleanSea employees, with the path to each employee's photo in the public folder.
     *
     * @var list<array{quote: string, name: string, image_path: string}>
     */
    private const array QUOTES = [
        [
            'quote' => 'Seeing so much plastic waste on our beautiful rivers was heartbreaking. It made me realize how badly our ocean needs help and how important it is to take action.',
            'name' => 'Maria',
            'image_path' => 'images/employees/maria.png',
        ],
        [
            'quote' => 'Every piece of plastic we pull out of a river is one that will never reach the ocean. That thought gets me out of bed every morning.',
            'name' => 'Daan',
            'image_path' => 'images/employees/daan.jpg',
        ],
        [
            'quote' => 'The ocean gave us everything: food, air and a place to dream. Cleaning it up is the least we can give back.',
            'name' => 'Sofia',
            'image_path' => 'images/employees/sofia.jpg',
        ],
        [
            'quote' => 'People say the problem is too big. But I have seen what a small team with the right idea can do in a single season.',
            'name' => 'Kwame',
            'image_path' => 'images/employees/kwame.jpg',
        ],
        [
            'quote' => 'When a fisherman tells you his catch is cleaner than last year, you know the work is worth every early morning.',
            'name' => 'Ananya',
            'image_path' => 'images/employees/ananya.jpg',
        ],
        [
            'quote' => 'We are not just removing trash. We are buying time for coral reefs, turtles and every creature that calls the sea home.',
            'name' => 'Lucas',
            'image_path' => 'images/employees/lucas.jpg',
        ],
        [
            'quote' => 'I design systems that work with the currents instead of against them. Nature is our strongest partner in this cleanup.',
            'name' => 'Emma',
            'image_path' => 'images/employees/emma.jpg',
        ],
        [
            'quote' => 'The day the oceans are clean, I hope we can close our doors. Until then, we keep going, one river at a time.',
            'name' => 'Tomás',
            'image_path' => 'images/employees/tomas.jpg',
        ],
        [
            'quote' => 'Working with local communities taught me that the best solutions start on the riverbank, not in the boardroom.',
            'name' => 'Nadia',
            'image_path' => 'images/employees/nadia.jpg',
        ],
        [
            'quote' => 'Data tells us where the plastic goes. Hope tells us we can stop it. I need both to do my job.',
            'name' => 'Jun',
            'image_path' => 'images/employees/jun.webp',
        ],
    ];

    /**
     * Add the starting quotes. Quotes that already exist are left as they are.
     */
    public function run(): void
    {
        foreach (self::QUOTES as $quote) {
            Quote::query()->firstOrCreate(
                ['quote' => $quote['quote']],
                ['name' => $quote['name'], 'image_path' => $quote['image_path']],
            );
        }
    }
}

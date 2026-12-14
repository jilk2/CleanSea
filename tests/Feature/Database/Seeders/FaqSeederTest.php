<?php

use App\Models\Faq;
use Database\Seeders\FaqSeeder;

it('seeds the starting FAQ questions once, under their topics', function () {
    $this->seed(FaqSeeder::class);
    $this->seed(FaqSeeder::class);

    expect(Faq::query()->count())->toBe(9)
        ->and(Faq::query()->where('topic', Faq::TOPIC_ABOUT)->count())->toBe(3)
        ->and(Faq::query()->where('topic', Faq::TOPIC_DONATIONS)->count())->toBe(3)
        ->and(Faq::query()->where('topic', Faq::TOPIC_ACCOUNT)->count())->toBe(3);

    $this->get(route('faq'))
        ->assertOk()
        ->assertSeeInOrder(['What does CleanSea do?', 'Can I make a monthly donation?', 'I forgot my password. What should I do?']);
});

it('keeps answers an administrator has changed when it runs again', function () {
    $this->seed(FaqSeeder::class);

    Faq::query()->where('question', 'What does CleanSea do?')->update(['answer' => 'An answer written by an administrator.']);

    $this->seed(FaqSeeder::class);

    expect(Faq::query()->where('question', 'What does CleanSea do?')->value('answer'))
        ->toBe('An answer written by an administrator.');
});

<?php

use App\Models\Faq;

it('renders the FAQ page', function () {
    $this->get(route('faq'))
        ->assertOk()
        ->assertSee('Frequently asked questions')
        ->assertSee('Still have a question?');
});

it('lists the questions from the admin dashboard under their topics', function () {
    Faq::factory()->create(['topic' => Faq::TOPIC_ACCOUNT, 'question' => 'How do I log in?', 'answer' => 'Use the Login button.']);
    Faq::factory()->create(['topic' => Faq::TOPIC_ABOUT, 'question' => 'What does CleanSea do?']);

    $this->get(route('faq'))
        ->assertOk()
        ->assertSeeInOrder(['About CleanSea', 'What does CleanSea do?', 'Account', 'How do I log in?', 'Use the Login button.']);
});

it('leaves out topics without visible questions', function () {
    Faq::factory()->create(['topic' => Faq::TOPIC_ABOUT]);
    Faq::factory()->archived()->create(['topic' => Faq::TOPIC_DONATIONS]);

    $this->get(route('faq'))
        ->assertOk()
        ->assertSee('href="#about"', false)
        ->assertDontSee('href="#donations"', false)
        ->assertDontSee('id="donations"', false);
});

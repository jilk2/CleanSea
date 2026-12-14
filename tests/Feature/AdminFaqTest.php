<?php

use App\Models\Faq;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('refuses users who are not administrators', function () {
    $faq = Faq::factory()->create();

    $this
        ->actingAs(User::factory()->create())
        ->delete(route('admin.faqs.destroy', $faq))
        ->assertForbidden();

    $this->assertModelExists($faq);
});

it('lists every FAQ article', function () {
    $faqs = Faq::factory()->count(2)->create();

    $this
        ->actingAs($this->admin)
        ->get(route('admin.faqs.index'))
        ->assertOk()
        ->assertSee($faqs[0]->question)
        ->assertSee($faqs[1]->question);
});

it('shows the FAQ forms', function () {
    $faq = Faq::factory()->create();

    $this->actingAs($this->admin)->get(route('admin.faqs.create'))->assertOk();
    $this->actingAs($this->admin)->get(route('admin.faqs.edit', $faq))->assertOk()->assertSee($faq->question);
});

it('adds a FAQ article', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.faqs.store'), [
            'topic' => Faq::TOPIC_DONATIONS,
            'question' => 'Where does my donation go?',
            'answer' => 'To the cleanup project you choose.',
        ])
        ->assertRedirect(route('admin.faqs.index'))
        ->assertSessionHas('status', 'The FAQ article has been added.');

    expect(Faq::query()->sole())
        ->topic->toBe(Faq::TOPIC_DONATIONS)
        ->question->toBe('Where does my donation go?')
        ->answer->toBe('To the cleanup project you choose.');
});

it('requires a topic, a question and an answer', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.faqs.store'), [])
        ->assertSessionHasErrors([
            'topic' => 'The topic field is required.',
            'question' => 'The question field is required.',
            'answer' => 'The answer field is required.',
        ]);

    expect(Faq::query()->count())->toBe(0);
});

it('shows the validation errors next to the fields of the form', function () {
    $this
        ->actingAs($this->admin)
        ->from(route('admin.faqs.create'))
        ->followingRedirects()
        ->post(route('admin.faqs.store'), ['topic' => Faq::TOPIC_ABOUT, 'answer' => 'An answer.'])
        ->assertOk()
        ->assertSee('One field needs your attention.')
        ->assertSee('id="question-error"', false)
        ->assertSee('The question field is required.')
        ->assertSee('An answer.');
});

it('rejects a topic the FAQ page does not have', function () {
    $this
        ->actingAs($this->admin)
        ->post(route('admin.faqs.store'), [
            'topic' => 'shipping',
            'question' => 'Question?',
            'answer' => 'Answer.',
        ])
        ->assertSessionHasErrors(['topic' => 'The selected topic is invalid.']);

    expect(Faq::query()->count())->toBe(0);
});

it('updates a FAQ article', function () {
    $faq = Faq::factory()->create(['topic' => Faq::TOPIC_ABOUT]);

    $this
        ->actingAs($this->admin)
        ->put(route('admin.faqs.update', $faq), [
            'topic' => Faq::TOPIC_ACCOUNT,
            'question' => 'Updated question?',
            'answer' => 'Updated answer.',
        ])
        ->assertRedirect(route('admin.faqs.index'));

    expect($faq->fresh())
        ->topic->toBe(Faq::TOPIC_ACCOUNT)
        ->question->toBe('Updated question?')
        ->answer->toBe('Updated answer.');
});

it('deletes a FAQ article', function () {
    $faq = Faq::factory()->create();

    $this
        ->actingAs($this->admin)
        ->delete(route('admin.faqs.destroy', $faq))
        ->assertRedirect(route('admin.faqs.index'));

    $this->assertModelMissing($faq);
});

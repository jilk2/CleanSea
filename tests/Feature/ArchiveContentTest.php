<?php

use App\Models\Article;
use App\Models\Faq;
use App\Models\Quote;
use App\Models\User;

describe('archiving in the admin dashboard', function () {
    beforeEach(function () {
        $this->admin = User::factory()->admin()->create();
    });

    it('refuses users who are not administrators', function () {
        $article = Article::factory()->create();

        $this
            ->actingAs(User::factory()->create())
            ->post(route('admin.articles.archive', $article))
            ->assertForbidden();

        expect($article->fresh()->isArchived())->toBeFalse();
    });

    it('archives an article and restores it', function () {
        $article = Article::factory()->create(['title' => 'River barriers']);

        $this
            ->actingAs($this->admin)
            ->from(route('admin.articles.index'))
            ->post(route('admin.articles.archive', $article))
            ->assertRedirect(route('admin.articles.index'))
            ->assertSessionHas('status', 'The article "River barriers" has been archived and is hidden from visitors.');

        expect($article->fresh()->isArchived())->toBeTrue();

        $this
            ->actingAs($this->admin)
            ->delete(route('admin.articles.unarchive', $article))
            ->assertSessionHas('status', 'The article "River barriers" is visible to visitors again.');

        expect($article->fresh()->isArchived())->toBeFalse();
    });

    it('archives a FAQ article and restores it', function () {
        $faq = Faq::factory()->create();

        $this
            ->actingAs($this->admin)
            ->from(route('admin.faqs.index'))
            ->post(route('admin.faqs.archive', $faq))
            ->assertRedirect(route('admin.faqs.index'))
            ->assertSessionHas('status', 'The FAQ article has been archived and is hidden from visitors.');

        expect($faq->fresh()->isArchived())->toBeTrue();

        $this
            ->actingAs($this->admin)
            ->delete(route('admin.faqs.unarchive', $faq))
            ->assertSessionHas('status', 'The FAQ article is visible to visitors again.');

        expect($faq->fresh()->isArchived())->toBeFalse();
    });

    it('archives a quote and restores it', function () {
        $quote = Quote::factory()->create(['name' => 'Daan']);

        $this
            ->actingAs($this->admin)
            ->from(route('admin.quotes.index'))
            ->post(route('admin.quotes.archive', $quote))
            ->assertRedirect(route('admin.quotes.index'))
            ->assertSessionHas('status', 'The quote by Daan has been archived and is hidden from visitors.');

        expect($quote->fresh()->isArchived())->toBeTrue();

        $this
            ->actingAs($this->admin)
            ->delete(route('admin.quotes.unarchive', $quote))
            ->assertSessionHas('status', 'The quote by Daan is visible to visitors again.');

        expect($quote->fresh()->isArchived())->toBeFalse();
    });

    it('keeps archived content in the admin lists, marked as archived', function (string $routeName, Closure $createArchived) {
        $label = $createArchived();

        $this
            ->actingAs($this->admin)
            ->get(route($routeName))
            ->assertOk()
            ->assertSee($label)
            ->assertSee('Archived')
            ->assertSee('Restore');
    })->with([
        'articles' => ['admin.articles.index', fn () => Article::factory()->archived()->create()->title],
        'FAQ articles' => ['admin.faqs.index', fn () => Faq::factory()->archived()->create()->question],
        'quotes' => ['admin.quotes.index', fn () => Quote::factory()->archived()->create()->quote],
    ]);
});

describe('hiding archived content from visitors', function () {
    it('leaves archived articles out of the updates page', function () {
        $visible = Article::factory()->create(['title' => 'Visible update']);
        Article::factory()->archived()->create(['title' => 'Archived update']);

        $this
            ->get(route('updates.index'))
            ->assertOk()
            ->assertSee($visible->title)
            ->assertDontSee('Archived update');
    });

    it('does not show an archived article to visitors', function () {
        $article = Article::factory()->archived()->create();

        $this->get(route('updates.show', $article))->assertNotFound();
    });

    it('does not preview an archived article on the donate page', function () {
        $article = Article::factory()->archived()->create(['title' => 'Archived update']);

        $this
            ->get(route('donate.create', ['project' => $article->project_id]))
            ->assertOk()
            ->assertDontSee('Archived update');
    });

    it('shows FAQ articles on the FAQ page, but not archived ones', function () {
        Faq::factory()->create(['question' => 'Can I donate anonymously?']);
        Faq::factory()->archived()->create(['question' => 'Is this question archived?']);

        $this
            ->get(route('faq'))
            ->assertOk()
            ->assertSee('Can I donate anonymously?')
            ->assertDontSee('Is this question archived?');
    });
});

<?php

use App\Enums\SupportTicketCategory;
use App\Models\SupportTicket;
use App\Models\User;

it('lets an authenticated user submit a support ticket', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('tickets.store'), [
            'category' => SupportTicketCategory::MonthlyDonation->value,
            'subject' => 'Donation question',
            'message' => 'Can you help me change my monthly donation?',
        ])
        ->assertRedirect(route('tickets.index'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('support_tickets', [
        'user_id' => $user->id,
        'category' => SupportTicketCategory::MonthlyDonation->value,
        'subject' => 'Donation question',
        'message' => 'Can you help me change my monthly donation?',
        'status' => SupportTicket::STATUS_OPEN,
    ]);
});

it('only shows a user their own support tickets', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $owner->supportTickets()->create([
        'subject' => 'My ticket',
        'message' => 'Owner message',
        'status' => SupportTicket::STATUS_OPEN,
    ]);
    $otherUser->supportTickets()->create([
        'subject' => 'Other ticket',
        'message' => 'Other message',
        'status' => SupportTicket::STATUS_OPEN,
    ]);

    $this->actingAs($owner)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Support')
        ->assertSee('Create ticket')
        ->assertSee('My ticket')
        ->assertDontSee('Other ticket');
});

it('requires authentication to access support tickets', function () {
    $this->get(route('tickets.index'))
        ->assertRedirect(route('login'));
});

it('renders the tickets page with a single main landmark', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('tickets.index'));

    $response->assertOk();
    expect(substr_count($response->getContent(), '<main'))->toBe(1);
});

it('requires a topic from the list when submitting a support ticket', function (?string $category) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('tickets.store'), [
            'category' => $category,
            'subject' => 'Donation question',
            'message' => 'Can you help me?',
        ])
        ->assertSessionHasErrors('category');

    $this->assertDatabaseCount('support_tickets', 0);
})->with([
    'no topic' => [null],
    'unknown topic' => ['refunds'],
]);

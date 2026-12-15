<?php

use App\Mail\SupportTicketReplied;
use App\Models\SupportTicket;
use App\Models\SupportTicketReply;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

it('refuses users who are not administrators', function () {
    Mail::fake();
    $ticket = SupportTicket::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('admin.tickets.index'))
        ->assertForbidden();

    $this->actingAs(User::factory()->create())
        ->post(route('admin.tickets.replies.store', $ticket), [
            'message' => 'Not allowed',
            'status' => SupportTicket::STATUS_RESOLVED,
        ])
        ->assertForbidden();

    expect($ticket->replies()->count())->toBe(0);
    Mail::assertNothingSent();
});

it('lists every ticket', function () {
    $tickets = SupportTicket::factory()->count(2)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.tickets.index'))
        ->assertOk()
        ->assertSee($tickets[0]->subject)
        ->assertSee($tickets[1]->subject);
});

it('only lists tickets with the chosen status', function () {
    $openTicket = SupportTicket::factory()->create(['subject' => 'Still waiting']);
    $resolvedTicket = SupportTicket::factory()->resolved()->create(['subject' => 'Already answered']);

    $this->actingAs($this->admin)
        ->get(route('admin.tickets.index', ['status' => SupportTicket::STATUS_OPEN]))
        ->assertOk()
        ->assertSee($openTicket->subject)
        ->assertDontSee($resolvedTicket->subject);
});

it('shows a ticket with its question and replies', function () {
    $ticket = SupportTicket::factory()->create(['message' => 'How do I change my donation?']);
    SupportTicketReply::factory()->for($ticket)->create(['message' => 'Go to your account page.']);

    $this->actingAs($this->admin)
        ->get(route('admin.tickets.show', $ticket))
        ->assertOk()
        ->assertSeeInOrder(['How do I change my donation?', 'Go to your account page.', 'Send reply']);
});

it('replies to a ticket and emails the user the question and the reply', function () {
    Mail::fake();
    $ticket = SupportTicket::factory()->create();

    $this->actingAs($this->admin)
        ->post(route('admin.tickets.replies.store', $ticket), [
            'message' => 'We have updated your monthly donation.',
            'status' => SupportTicket::STATUS_RESOLVED,
        ])
        ->assertRedirect(route('admin.tickets.show', $ticket))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('support_ticket_replies', [
        'support_ticket_id' => $ticket->id,
        'user_id' => $this->admin->id,
        'message' => 'We have updated your monthly donation.',
    ]);
    expect($ticket->fresh()->status)->toBe(SupportTicket::STATUS_RESOLVED);

    Mail::assertSent(SupportTicketReplied::class, function (SupportTicketReplied $mail) use ($ticket) {
        return $mail->hasTo($ticket->user->email)
            && $mail->ticket->is($ticket)
            && $mail->reply->message === 'We have updated your monthly donation.';
    });
});

it('requires a reply and a valid status', function () {
    Mail::fake();
    $ticket = SupportTicket::factory()->create();

    $this->actingAs($this->admin)
        ->from(route('admin.tickets.show', $ticket))
        ->post(route('admin.tickets.replies.store', $ticket), [
            'message' => '',
            'status' => 'Forgotten',
        ])
        ->assertRedirect(route('admin.tickets.show', $ticket))
        ->assertSessionHasErrors([
            'message' => 'The reply field is required.',
            'status' => 'The selected status is invalid.',
        ]);

    expect($ticket->replies()->count())->toBe(0);
    Mail::assertNothingSent();
});

it('changes the status of a ticket without replying', function () {
    $ticket = SupportTicket::factory()->create();

    $this->actingAs($this->admin)
        ->patch(route('admin.tickets.update', $ticket), ['status' => SupportTicket::STATUS_IN_PROGRESS])
        ->assertRedirect(route('admin.tickets.show', $ticket));

    expect($ticket->fresh()->status)->toBe(SupportTicket::STATUS_IN_PROGRESS);
});

it('rejects an unknown status', function () {
    $ticket = SupportTicket::factory()->create();

    $this->actingAs($this->admin)
        ->patch(route('admin.tickets.update', $ticket), ['status' => 'Forgotten'])
        ->assertSessionHasErrors(['status' => 'The selected status is invalid.']);

    expect($ticket->fresh()->status)->toBe(SupportTicket::STATUS_OPEN);
});

it('puts the original question and the reply in the email', function () {
    $ticket = SupportTicket::factory()->create([
        'subject' => 'Monthly donation',
        'message' => 'Can I pause my <b>monthly</b> donation?',
    ]);
    $reply = SupportTicketReply::factory()->for($ticket)->create(['message' => 'Yes, from your account page.']);

    $mail = new SupportTicketReplied($ticket, $reply);

    $mail->assertHasSubject('Re: Monthly donation [Ticket #'.$ticket->id.']');
    $mail->assertSeeInOrderInHtml(['Yes, from your account page.', 'Monthly donation', 'Can I pause my']);
    $mail->assertSeeInHtml('&lt;b&gt;monthly&lt;/b&gt;', false);
});

it('shows the replies to a user on their own tickets page', function () {
    $ticket = SupportTicket::factory()->create();
    SupportTicketReply::factory()->for($ticket)->create(['message' => 'Thanks for reaching out!']);

    $this->actingAs($ticket->user)
        ->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Thanks for reaching out!');
});

<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Sent when someone registers with an email address that already has a guest account from an earlier donation.
 * The link in it proves they own the address before the account and its donations become theirs.
 */
class ClaimGuestAccount extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public User $user) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Finish creating your CleanSea account',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.account.claim',
            with: [
                'claimUrl' => $this->user->claimUrl(),
                'linkLifetimeDays' => User::CLAIM_LINK_LIFETIME_DAYS,
            ],
        );
    }
}

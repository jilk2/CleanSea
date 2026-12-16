<?php

namespace App\Mail;

use App\Models\Donate;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Donate $donation) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank you for your donation to CleanSea',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.donations.confirmed',
            with: [
                'organisation' => config('donations.organisation'),
                // A donor without an account gets a link to claim the guest account that holds this donation.
                'claimUrl' => $this->donation->user->guest ? $this->donation->user->claimUrl() : null,
                'linkLifetimeDays' => User::CLAIM_LINK_LIFETIME_DAYS,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}

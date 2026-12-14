<?php

namespace App\Mail;

use App\Models\Donate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Confirms a new monthly donation and its terms on a durable medium.
 */
class MonthlyDonationStarted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donate $donation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your monthly donation to '.config('donations.organisation.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.donations.monthly-started',
            with: [
                'organisation' => config('donations.organisation'),
                'manageUrl' => route('account.donations.monthly'),
            ],
        );
    }
}

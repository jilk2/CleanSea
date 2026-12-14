<?php

namespace App\Mail;

use App\Models\Donate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Confirms that a monthly donation was cancelled and no further payments will be taken.
 */
class MonthlyDonationStopped extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donate $donation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your monthly donation has been cancelled',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.donations.monthly-stopped',
            with: [
                'organisation' => config('donations.organisation'),
            ],
        );
    }
}

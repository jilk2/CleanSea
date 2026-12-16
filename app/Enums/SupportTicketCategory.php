<?php

namespace App\Enums;

/**
 * What a support ticket is about, chosen by the user so support can pick it up faster.
 */
enum SupportTicketCategory: string
{
    case Donation = 'donation';
    case MonthlyDonation = 'monthly_donation';
    case Account = 'account';
    case Fishdex = 'fishdex';
    case Website = 'website';
    case Other = 'other';

    /**
     * The category as shown in the ticket form and overviews.
     */
    public function label(): string
    {
        return match ($this) {
            self::Donation => 'Donations and payments',
            self::MonthlyDonation => 'Monthly donation',
            self::Account => 'Account and login',
            self::Fishdex => 'Fishdex and badges',
            self::Website => 'Problem with the website',
            self::Other => 'Something else',
        };
    }
}

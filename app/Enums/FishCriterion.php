<?php

namespace App\Enums;

use App\Models\Donate;
use App\Models\NewsletterSubscriber;
use App\Models\User;

/**
 * The kind of requirement a user must meet to collect a fish.
 * The fish's criteria_value fills in the details, such as a country or a number of donations.
 */
enum FishCriterion: string
{
    // cases are requirements (try to keep them global)
    case Registered = 'registered';
    case DonationCount = 'donation_count';
    case DonationTotal = 'donation_total';
    case DonatedToCountry = 'donated_to_country';
    case NewsLetterSubscriber = 'newsletter_subscriber';

    /**
     * Whether the user meets this criterion. A donation counts once it has been paid.
     */
    public function isMetBy(User $user, ?string $value): bool
    {
        $paidDonations = $user->donations()->where('status', Donate::STATUS_FULFILLED);

        return match ($this) {
            self::Registered => true,
            self::DonationCount => $paidDonations->count() >= (int) $value,
            self::DonationTotal => $paidDonations->sum('amount') >= (int) $value,
            self::DonatedToCountry => $paidDonations
                ->whereHas('project', fn ($query) => $query->where('country', $value))
                ->exists(),
            self::NewsLetterSubscriber => NewsletterSubscriber::query()->forUser($user)->exists()
        };
    }

    /**
     * The requirement as shown to the user. A donation total is stored in cents.
     */
    public function label(?string $value): string
    {
        return match ($this) {
            self::Registered => 'Make an account.',
            self::DonationCount => $value === '1' ? 'Make your first donation.' : "Make {$value} donations.",
            self::DonationTotal => 'Donate €'.number_format((int) $value / 100, 2).' in total.',
            self::DonatedToCountry => "Make a donation to {$value}.",
            self::NewsLetterSubscriber => 'Sign up for the newsletter'
        };
    }

    /**
     * The label for the admin dropdown when choosing a criterion type.
     */
    public function typeLabel(): string
    {
        return match ($this) {
            self::Registered => 'Has an account',
            self::DonationCount => 'Number of donations',
            self::DonationTotal => 'Total amount donated',
            self::DonatedToCountry => 'Donated to a country',
            self::NewsLetterSubscriber => 'Signed up for the newsletter'
        };
    }
}

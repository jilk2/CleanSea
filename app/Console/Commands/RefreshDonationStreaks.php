<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:refresh-donation-streaks')]
#[Description('Reset donation streaks of users who missed a month, and extend those kept alive by a monthly donation')]
class RefreshDonationStreaks extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        User::query()
            ->whereNotNull('streak_month')
            ->lazyById()
            ->each(fn (User $user) => $user->refreshStreak());

        $this->info('Donation streaks refreshed.');

        return self::SUCCESS;
    }
}

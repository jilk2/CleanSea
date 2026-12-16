<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('fish:check')]
#[Description('Give every user the fish they have earned, also for tasks done before the fish existed')]
class CheckFish extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $users = User::all();
        foreach ($users as $user) {
            $user->awardFish();
        }

        $this->info("checked {$users->count()} users");

        return self::SUCCESS;
    }
}

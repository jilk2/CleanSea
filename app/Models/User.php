<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $streak Number of consecutive calendar months with at least one donation.
 * @property Carbon|null $streak_month The first day of the last month that counted towards the streak.
 * @property bool $admin Whether the user may open the admin dashboard. Never mass assignable.
 */
#[Fillable(['name', 'surname', 'display_name', 'email', 'password', 'image_path', 'is_private'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'streak' => 'integer',
            'streak_month' => 'date',
            'admin' => 'boolean',
            'is_private' => 'boolean'
        ];
    }

    /**
     * @return HasMany<Donate, $this>
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donate::class);
    }

    /**
     * @return HasMany<SupportTicket, $this>
     */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    /**
     * @return HasOne<NewsletterSubscriber, $this>
     */
    public function newsletterSubscription(): HasOne
    {
        return $this->hasOne(NewsletterSubscriber::class);
    }

    /**
     * The articles this user has marked as a favorite.
     *
     * @return BelongsToMany<Article, $this>
     */
    public function favoriteArticles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_user');
    }

    /**
     * Count a paid donation towards the streak. Donating at least once in every calendar month
     * grows the streak by one per month; a second donation in the same month changes nothing.
     */
    public function recordDonationForStreak(): void
    {
        $this->refreshStreak();

        $currentMonth = now()->startOfMonth();

        if ($this->streak_month?->equalTo($currentMonth)) {
            return;
        }

        $continuesStreak = $this->streak_month?->equalTo($currentMonth->copy()->subMonthNoOverflow()) ?? false;

        $this->forceFill([
            'streak' => $continuesStreak ? (int) $this->streak + 1 : 1,
            'streak_month' => $currentMonth,
        ])->save();
    }

    /**
     * Check whether the streak is still valid. A running monthly donation that was already active in the
     * last counted month keeps the streak going for every month since. Otherwise the streak survives only
     * while the last donation was this month or last month, so there is still time to donate this month.
     */
    public function refreshStreak(): void
    {
        if ($this->streak_month === null) {
            if ((int) $this->streak !== 0) {
                $this->forceFill(['streak' => 0])->save();
            }

            return;
        }

        $currentMonth = now()->startOfMonth();
        $monthsSinceLastDonation = (int) $this->streak_month->diffInMonths($currentMonth);

        if ($monthsSinceLastDonation <= 0) {
            return;
        }

        if ($this->hasMonthlyDonationRunningSince($this->streak_month)) {
            $this->forceFill([
                'streak' => (int) $this->streak + $monthsSinceLastDonation,
                'streak_month' => $currentMonth,
            ])->save();

            return;
        }

        if ($monthsSinceLastDonation > 1) {
            $this->forceFill(['streak' => 0, 'streak_month' => null])->save();
        }
    }

    /**
     * Whether a paid monthly donation that is not paused or stopped was already running in the given month.
     */
    private function hasMonthlyDonationRunningSince(CarbonInterface $month): bool
    {
        return $this->donations()
            ->where('monthly', true)
            ->where('status', Donate::STATUS_FULFILLED)
            ->whereNull('paused_at')
            ->whereNull('stopped_at')
            ->where('created_at', '<=', $month->copy()->endOfMonth())
            ->exists();
    }

    /* The fish this user has collected in their fishdex.
    *
    * @return BelongsToMany<Fish, $this>
    */
    public function fish(): BelongsToMany
    {
        return $this->belongsToMany(Fish::class, 'fish_users')->withPivot('collected_at', 'badge_slot');
    }

    /**
     * Give this user every fish they have earned.
     */
    public function awardFish(): void
    {
        foreach (Fish::all() as $fish) {
            $alreadyHasFish = $this->fish->contains($fish);

            if (! $alreadyHasFish && $fish->isEarnedBy($this)) {
                $this->fish()->attach($fish->id, ['collected_at' => now()]);
            }
        }
    }
}

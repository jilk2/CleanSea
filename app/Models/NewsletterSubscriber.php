<?php

namespace App\Models;

use Database\Factories\NewsletterSubscriberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * An email address that receives the newsletter, linked to an account when there is one.
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $email
 */
#[Fillable(['user_id', 'email'])]
class NewsletterSubscriber extends Model
{
    /** @use HasFactory<NewsletterSubscriberFactory> */
    use HasFactory;

    /**
     * Sign an email address up for the newsletter. Signing up twice keeps one subscription,
     * and an address that belongs to an account is linked to that account, which then collects the newsletter fish.
     */
    public static function subscribe(string $email, ?User $user = null): self
    {
        $email = Str::lower($email);
        $user ??= User::query()->where('email', $email)->first();

        $subscriber = self::query()->firstOrNew(['email' => $email]);
        $subscriber->user_id = $user?->id ?? $subscriber->user_id;
        $subscriber->save();

        $subscriber->user?->awardFish();

        return $subscriber;
    }

    /**
     * Subscriptions of the user: linked to their account or made with their account email.
     *
     * @param  Builder<NewsletterSubscriber>  $query
     */
    #[Scope]
    protected function forUser(Builder $query, User $user): void
    {
        $query->where(function (Builder $query) use ($user): void {
            $query->where('user_id', $user->id)->orWhere('email', Str::lower($user->email));
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

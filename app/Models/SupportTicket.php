<?php

namespace App\Models;

use App\Enums\SupportTicketCategory;
use Database\Factories\SupportTicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property SupportTicketCategory|null $category
 */
#[Fillable(['user_id', 'category', 'subject', 'message', 'status'])]
class SupportTicket extends Model
{
    /** @use HasFactory<SupportTicketFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['category' => SupportTicketCategory::class];
    }

    public const STATUS_OPEN = 'Open';

    public const STATUS_IN_PROGRESS = 'In progress';

    public const STATUS_RESOLVED = 'Resolved';

    /**
     * Every status a ticket can have, in the order a ticket moves through them.
     *
     * @return list<string>
     */
    public static function statuses(): array
    {
        return [self::STATUS_OPEN, self::STATUS_IN_PROGRESS, self::STATUS_RESOLVED];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<SupportTicketReply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(SupportTicketReply::class)->oldest();
    }
}

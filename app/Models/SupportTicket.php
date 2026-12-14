<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'subject', 'message', 'status'])]
class SupportTicket extends Model
{
    public const STATUS_OPEN = 'Open';

    public const STATUS_IN_PROGRESS = 'In progress';

    public const STATUS_RESOLVED = 'Resolved';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A donation to a project. The amount is stored in cents.
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $amount
 * @property string $country
 * @property string $status
 * @property bool $monthly
 */
#[Table('donations')]
#[Fillable(['user_id', 'project_id', 'amount', 'country', 'status', 'monthly'])]
class Donate extends Model
{
    /**
     * Saved after the donor confirmed their details, waiting for (mock) payment.
     */
    public const STATUS_PENDING = 'Pending';

    /**
     * Paid.
     */
    public const STATUS_FULFILLED = 'Fulfilled';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'monthly' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Only donations that are still waiting for payment.
     *
     * @param  Builder<Donate>  $query
     */
    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->where('status', self::STATUS_PENDING);
    }
}

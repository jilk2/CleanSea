<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A donation to a project. The amount is stored in cents.
 *
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int $amount
 * @property Carbon|null $next_payment
 * @property string $status
 * @property bool $monthly
 * @property Carbon|null $paused_at
 * @property Carbon|null $stopped_at
 * @property Carbon|null $terms_accepted_at
 * @property string|null $terms_version
 * @property Carbon|null $confirmation_sent_at
 * @property string|null $company_name
 * @property string|null $kvk_number
 * @property string|null $vat_number
 */
#[Table('donations')]
#[Fillable(['user_id', 'project_id', 'amount', 'next_payment', 'status', 'monthly', 'paused_at', 'stopped_at', 'terms_accepted_at', 'terms_version', 'confirmation_sent_at', 'company_name', 'kvk_number', 'vat_number'])]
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
     * Days between two payments of a monthly donation.
     */
    public const BILLING_INTERVAL_DAYS = 30;

    /**
     * The last day of the month that exists in every month, February included.
     */
    public const LAST_SAFE_BILLING_DAY = 28;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     *
     * @property Carbon|null $paused_at
     */
    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'next_payment' => 'date',
            'monthly' => 'boolean',
            'paused_at' => 'datetime',
            'stopped_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'confirmation_sent_at' => 'datetime',
        ];
    }

    /**
     * Mark the donation as paid. A monthly donation is due again 30 days after it was made.
     */
    public function markAsPaid(): void
    {
        $this->update([
            'status' => self::STATUS_FULFILLED,
            'next_payment' => $this->monthly
                ? self::nextPaymentDate($this->created_at ?? now())->toDateString()
                : null,
        ]);
    }

    /**
     * The next payment is 30 days after the given date. A date past the 28th moves to the 1st
     * of the following month, so the billing day exists in every month (no 30th of February).
     */
    public static function nextPaymentDate(CarbonInterface $from): CarbonInterface
    {
        $nextPayment = $from->copy()->startOfDay()->addDays(self::BILLING_INTERVAL_DAYS);

        if ($nextPayment->day > self::LAST_SAFE_BILLING_DAY) {
            return $nextPayment->addMonthNoOverflow()->startOfMonth();
        }

        return $nextPayment;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Project, $this> */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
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

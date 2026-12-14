<?php

namespace App\Models;

use App\Enums\FishCriterion;
use Database\Factories\FishFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $name
 * @property FishCriterion $criteria
 * @property string|null $criteria_value
 */
class Fish extends Model
{
    /** @use HasFactory<FishFactory> */
    use HasFactory;

    public $timestamps = false;

    protected $table = 'fish';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['criteria' => FishCriterion::class];
    }

    /**
     * Whether the user meets this fish's requirement.
     */
    public function isEarnedBy(User $user): bool
    {
        return $this->criteria->isMetBy($user, $this->criteria_value);
    }

    /**
     * How to unlock this fish, as shown to the user.
     */
    public function requirement(): string
    {
        return $this->criteria->label($this->criteria_value);
    }

    /** @return BelongsToMany<User, $this> */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'fish_users')->withPivot('collected_at');
    }

}
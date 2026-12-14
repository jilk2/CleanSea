<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'surname', 'email', 'password'])]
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
 * The fish this user has collected in their fishdex.
 *
 * @return BelongsToMany<Fish, $this>
 */
        public function fish(): BelongsToMany{
        return $this->belongsToMany(Fish::class, "fish_users")->withPivot('collected_at');
    }
    
/**
 * Give this user every fish they have earned.
 */
    public function awardFish(): void {
        foreach (Fish::all() as $fish){
            $alreadyHasFish = $this->fish->contains($fish);

        if (!$alreadyHasFish && $fish->isEarnedBy($this)) {
            $this->fish()->attach($fish->id, ['collected_at' => now()]);
        }
        }
    }
}

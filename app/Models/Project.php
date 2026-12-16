<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    public const string STATUS_IN_PROGRESS = 'In Progress';

    public const string STATUS_COMPLETED = 'Completed';

    /**
     * Every status a project can have, as the projects table allows them.
     *
     * @var list<string>
     */
    public const array STATUSES = [
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
    ];

    protected $fillable = [
        'name',
        'text',
        'image_path',
        'target_amount',
        'progress',
        'region',
        'country',
        'status',
    ];

    /**
     * @return HasMany<Article, $this>
     */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /**
     * The most recent article visitors may see.
     *
     * @return HasOne<Article, $this>
     */
    public function latestArticle(): HasOne
    {
        return $this->hasOne(Article::class)->ofMany(
            ['created_at' => 'max', 'id' => 'max'],
            fn (Builder $query) => $query->unarchived(),
        );
    }

    /**
     * @return HasMany<Donate, $this>
     */
    public function donations(): HasMany
    {
        return $this->hasMany(Donate::class);
    }

    /**
     * Only projects that still accept donations: a completed project has reached its goal.
     *
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function acceptingDonations(Builder $query): void
    {
        $query->where('status', '!=', self::STATUS_COMPLETED);
    }
}

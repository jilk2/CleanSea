<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Content that administrators can archive: it stays in the admin dashboard but is hidden from visitors.
 *
 * @property Carbon|null $archived_at
 */
trait Archivable
{
    /**
     * Add the archived_at cast to the model using this trait.
     */
    public function initializeArchivable(): void
    {
        $this->mergeCasts(['archived_at' => 'datetime']);
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function archive(): void
    {
        $this->forceFill(['archived_at' => now()])->save();
    }

    public function unarchive(): void
    {
        $this->forceFill(['archived_at' => null])->save();
    }

    /**
     * Only the content visitors may see.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function unarchived(Builder $query): void
    {
        $query->whereNull($query->qualifyColumn('archived_at'));
    }
}

<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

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

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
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

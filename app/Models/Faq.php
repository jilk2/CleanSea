<?php

namespace App\Models;

use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A frequently asked question with its answer, managed by administrators.
 */
#[Fillable(['question', 'answer'])]
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory;
}

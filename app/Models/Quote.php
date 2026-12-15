<?php

namespace App\Models;

use Database\Factories\QuoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * An inspiring quote from a CleanSea employee, shown on the homepage.
 *
 * @property string $quote
 * @property string $name
 * @property string $image_path Path to the employee's photo, relative to the public folder.
 */
#[Fillable(['quote', 'name', 'image_path'])]
class Quote extends Model
{
    /** @use HasFactory<QuoteFactory> */
    use HasFactory;

    /**
     * The image shown when the employee's photo has not been added to the public folder yet.
     */
    public const string PLACEHOLDER_IMAGE = 'images/profile-placeholder.png';

    /**
     * The URL of the employee's photo, or of the placeholder when the photo is missing.
     */
    public function imageUrl(): string
    {
        $imagePath = is_file(public_path($this->image_path)) ? $this->image_path : self::PLACEHOLDER_IMAGE;

        return asset($imagePath);
    }
}

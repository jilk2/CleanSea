<?php

namespace App\Models;

use App\Models\Concerns\Archivable;
use Database\Factories\QuoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * An inspiring quote from a CleanSea employee, shown on the homepage and managed by administrators.
 *
 * @property string $quote
 * @property string $name
 * @property string $image_path Path to the employee's photo, relative to the public folder.
 */
#[Fillable(['quote', 'name', 'image_path'])]
class Quote extends Model
{
    /** @use HasFactory<QuoteFactory> */
    use Archivable, HasFactory;

    /**
     * The image shown when the employee's photo has not been added to the public folder yet.
     */
    public const string PLACEHOLDER_IMAGE = 'images/profile-placeholder.png';

    /**
     * Where photos uploaded through the admin dashboard are stored on the public disk.
     */
    public const string UPLOAD_DIRECTORY = 'images/employees/uploads';

    /**
     * The public folder serves the public disk from this path, through the storage link.
     */
    private const string PUBLIC_DISK_URL_PATH = 'storage/';

    /**
     * Store a photo uploaded through the admin dashboard and return its path relative to the public folder.
     */
    public static function storeUploadedImage(UploadedFile $image): string
    {
        return self::PUBLIC_DISK_URL_PATH.$image->store(self::UPLOAD_DIRECTORY, 'public');
    }

    /**
     * The URL of the employee's photo, or of the placeholder when the photo is missing.
     */
    public function imageUrl(): string
    {
        $imagePath = is_file(public_path($this->image_path)) ? $this->image_path : self::PLACEHOLDER_IMAGE;

        return asset($imagePath);
    }

    /**
     * Delete the photo if it was uploaded through the admin dashboard. The photos of the seeded quotes are left alone.
     */
    public function deleteUploadedImage(): void
    {
        $uploadPrefix = self::PUBLIC_DISK_URL_PATH.self::UPLOAD_DIRECTORY.'/';

        if (Str::startsWith($this->image_path, $uploadPrefix)) {
            Storage::disk('public')->delete(Str::after($this->image_path, self::PUBLIC_DISK_URL_PATH));
        }
    }
}

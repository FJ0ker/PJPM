<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Buletin extends Model
{
    protected $table = 'buletins';

    protected $fillable = [
        'name',
        'image',
        'link',
    ];

    const CREATED_AT = 'date_created';
    const UPDATED_AT = 'date_updated';

    // Add this booted method inside your class
    protected static function booted(): void
    {
        // 1. Delete the old image when replacing it during an edit
        static::updated(function (Buletin $buletin) {
            // Check if the 'image' column was changed during this update
            if ($buletin->isDirty('image')) {
                // Get the old filename before it was updated
                $oldImage = $buletin->getOriginal('image');
                
                if ($oldImage) {
                    // Delete the old file from the 'org' folder on the public disk
                    Storage::disk('public')->delete($oldImage);
                }
            }
        });

        // 2. Delete the image if the whole person record is completely deleted
        static::deleted(function (Buletin $buletin) {
            if ($buletin->image) {
                Storage::disk('public')->delete($buletin->image);
            }
        });
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OrganizationPerson extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'image',
        'tier',
        'sort_order',
    ];

    // Add this booted method inside your class
    protected static function booted(): void
    {
        // 1. Delete the old image when replacing it during an edit
        static::updated(function (OrganizationPerson $person) {
            // Check if the 'image' column was changed during this update
            if ($person->isDirty('image')) {
                // Get the old filename before it was updated
                $oldImage = $person->getOriginal('image');
                
                if ($oldImage) {
                    // Delete the old file from the 'org' folder on the public disk
                    Storage::disk('public')->delete($oldImage);
                }
            }
        });

        // 2. Delete the image if the whole person record is completely deleted
        static::deleted(function (OrganizationPerson $person) {
            if ($person->image) {
                Storage::disk('public')->delete($person->image);
            }
        });
    }
}
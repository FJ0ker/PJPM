<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'link',
        'date',
    ];

    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Gallery $gallery) {
            // Since the folder is strictly named using the record's ID (gallery/{id})
            // We can target it directly without parsing the image paths
            $directory = 'gallery/' . $gallery->id;
            
            // Delete the entire directory if it exists
            if (Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->deleteDirectory($directory);
            }
        });
    }
}
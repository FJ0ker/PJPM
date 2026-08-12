<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Berita extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'thumbnail',
        'published_at', // To store the specific date (e.g., February 13, 2026)
    ];

    protected $guarded = [];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Berita $berita) {
            // Since the folder is strictly named using the record's ID (berita/{id})
            // We can target it directly without parsing the image paths
            $directory = 'berita/' . $berita->id;
            
            // Delete the entire directory if it exists
            if (Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->deleteDirectory($directory);
            }
        });
    }
}
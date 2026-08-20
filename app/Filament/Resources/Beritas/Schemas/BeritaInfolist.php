<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Support\Facades\Storage;
use Filament\Schemas\Schema;

class BeritaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->columnSpanFull(),
                ImageEntry::make('thumbnail')
                    ->placeholder('-')
                    ->disk('public') // Ensure it points to the public disk
                    ->columnSpanFull(),
                ImageEntry::make('images')
                    ->label('Galeri Gambar')
                    ->getStateUsing(function ($record) {
                        // Dynamically read the folder instead of the database
                        $directory = 'berita/' . $record->id;
                        
                        if (Storage::disk('public')->exists($directory)) {
                            // Returns an array of all file paths inside this specific folder
                            return Storage::disk('public')->files($directory);
                        }
                        
                        return []; // Return empty array if folder doesn't exist
                    })
                    ->placeholder('Tiada gambar')
                    ->disk('public')
                    ->columnSpanFull()
                    ->height(150), // Gives the images a nice uniform height
                TextEntry::make('description')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}

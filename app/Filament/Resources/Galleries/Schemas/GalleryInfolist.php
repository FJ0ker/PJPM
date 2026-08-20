<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Support\Facades\Storage;
use Filament\Schemas\Schema;

class GalleryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->columnSpanFull(),
                TextEntry::make('link')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('date')
                    ->date()
                    ->placeholder('-')
                    ->columnSpanFull(),
                ImageEntry::make('images')
                    ->label('Galeri Gambar')
                    ->getStateUsing(function ($record) {
                        // Dynamically read the folder instead of the database
                        $directory = 'gallery/' . $record->id;
                        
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
                    ->placeholder('-')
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

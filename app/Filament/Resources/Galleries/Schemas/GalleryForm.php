<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('link')
                    ->default(null)
                    ->columnSpanFull(),
                DatePicker::make('date')
                    ->columnSpanFull(),
                FileUpload::make('images')
                    ->label('Galeri Imej (Boleh Disusun)')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->disk('public')
                    ->directory('gallery/temp') // <-- Let Filament store them here safely first
                    ->formatStateUsing(fn ($state) => $state)
                    ->minFiles(3) // Restricts the minimum uploads to exactly 3
                    ->maxFiles(3) // Restricts the maximum uploads to exactly 3
                    ->required()
                    ->panelLayout('grid')
                    ->helperText('Anda MESTI memuat naik tepat 3 gambar. / You MUST upload exactly 3 images.'),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}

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
                    ->required(),
                TextInput::make('link')
                    ->default(null),
                DatePicker::make('date'),
                FileUpload::make('images')
                    ->label('Galeri Imej (Boleh Disusun)')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->disk('public')
                    ->directory('gallery/temp') // <-- Let Filament store them here safely first
                    ->formatStateUsing(fn ($state) => $state)
                    ->helperText('Muat naik dan susun imej mengikut urutan. Imej akan disimpan'),
                Textarea::make('description')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}

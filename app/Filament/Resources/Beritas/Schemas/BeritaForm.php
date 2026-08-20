<?php

namespace App\Filament\Resources\Beritas\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Schema;

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('thumbnail')
                    ->image()
                    ->disk('public')
                    ->directory('berita/thumbnails')
                    ->default('berita/thumbnails/default.png')
                    ->columnSpanFull(),
                FileUpload::make('images')
                    ->label('Galeri Imej (Boleh Disusun)')
                    ->multiple()
                    ->reorderable()
                    ->appendFiles()
                    ->disk('public')
                    ->directory('berita/temp') // <-- Let Filament store them here safely first
                    ->formatStateUsing(fn ($state) => $state)
                    ->helperText('Muat naik dan susun imej mengikut urutan. Imej akan disimpan'),
                RichEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Buletins\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BuletinForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('buletin')
                    ->required(),
                TextInput::make('link')
                    ->default(null),
                DateTimePicker::make('date_created')
                    ->required(),
                DateTimePicker::make('date_updated')
                    ->required(),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Buletins\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BuletinInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->columnSpanFull(),
                ImageEntry::make('image')
                    ->placeholder('-')
                    ->disk('public')
                    ->columnSpanFull(),
                TextEntry::make('link')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('date_created')
                    ->dateTime(),
                TextEntry::make('date_updated')
                    ->dateTime(),
            ]);
    }
}

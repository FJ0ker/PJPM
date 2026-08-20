<?php

namespace App\Filament\Resources\OrganizationPeople\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OrganizationPersonInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->columnSpanFull(),
                TextEntry::make('position')
                    ->columnSpanFull(),
                ImageEntry::make('image')
                    ->placeholder('-')
                    ->disk('public') // Ensure it points to the public disk
                    ->columnSpanFull(),
                TextEntry::make('tier')
                    ->numeric(),
                TextEntry::make('sort_order')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}

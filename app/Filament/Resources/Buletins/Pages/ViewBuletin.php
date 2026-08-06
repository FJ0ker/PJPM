<?php

namespace App\Filament\Resources\Buletins\Pages;

use App\Filament\Resources\Buletins\BuletinResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBuletin extends ViewRecord
{
    protected static string $resource = BuletinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

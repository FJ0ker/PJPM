<?php

namespace App\Filament\Resources\OrganizationPeople\Pages;

use App\Filament\Resources\OrganizationPeople\OrganizationPersonResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrganizationPerson extends ViewRecord
{
    protected static string $resource = OrganizationPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

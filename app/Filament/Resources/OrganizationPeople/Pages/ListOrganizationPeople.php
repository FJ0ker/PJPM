<?php

namespace App\Filament\Resources\OrganizationPeople\Pages;

use App\Filament\Resources\OrganizationPeople\OrganizationPersonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationPeople extends ListRecords
{
    protected static string $resource = OrganizationPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

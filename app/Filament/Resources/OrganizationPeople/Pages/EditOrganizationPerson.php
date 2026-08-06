<?php

namespace App\Filament\Resources\OrganizationPeople\Pages;

use App\Filament\Resources\OrganizationPeople\OrganizationPersonResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditOrganizationPerson extends EditRecord
{
    protected static string $resource = OrganizationPersonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}

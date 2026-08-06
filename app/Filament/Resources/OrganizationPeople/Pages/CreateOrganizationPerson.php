<?php

namespace App\Filament\Resources\OrganizationPeople\Pages;

use App\Filament\Resources\OrganizationPeople\OrganizationPersonResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrganizationPerson extends CreateRecord
{
    protected static string $resource = OrganizationPersonResource::class;
}

<?php

namespace App\Filament\Resources\OrganizationPeople;

use App\Filament\Resources\OrganizationPeople\Pages\CreateOrganizationPerson;
use App\Filament\Resources\OrganizationPeople\Pages\EditOrganizationPerson;
use App\Filament\Resources\OrganizationPeople\Pages\ListOrganizationPeople;
use App\Filament\Resources\OrganizationPeople\Pages\ViewOrganizationPerson;
use App\Filament\Resources\OrganizationPeople\Schemas\OrganizationPersonForm;
use App\Filament\Resources\OrganizationPeople\Schemas\OrganizationPersonInfolist;
use App\Filament\Resources\OrganizationPeople\Tables\OrganizationPeopleTable;
use App\Models\OrganizationPerson;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrganizationPersonResource extends Resource
{
    protected static ?string $model = OrganizationPerson::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Carta Organisasi';
    protected static ?string $pluralModelLabel = 'Senarai Ahli';

    public static function form(Schema $schema): Schema
    {
        return OrganizationPersonForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrganizationPersonInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizationPeopleTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrganizationPeople::route('/'),
            'create' => CreateOrganizationPerson::route('/create'),
            'view' => ViewOrganizationPerson::route('/{record}'),
            'edit' => EditOrganizationPerson::route('/{record}/edit'),
        ];
    }
}

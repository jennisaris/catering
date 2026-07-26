<?php

namespace App\Filament\Resources\CateringBonuses;

use App\Filament\Resources\CateringBonuses\Pages\CreateCateringBonus;
use App\Filament\Resources\CateringBonuses\Pages\EditCateringBonus;
use App\Filament\Resources\CateringBonuses\Pages\ListCateringBonuses;
use App\Filament\Resources\CateringBonuses\Schemas\CateringBonusForm;
use App\Filament\Resources\CateringBonuses\Tables\CateringBonusesTable;
use App\Models\CateringBonus;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CateringBonusResource extends Resource
{
    protected static ?string $model = CateringBonus::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CateringBonusForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CateringBonusesTable::configure($table);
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
            'index' => ListCateringBonuses::route('/'),
            'create' => CreateCateringBonus::route('/create'),
            'edit' => EditCateringBonus::route('/{record}/edit'),
        ];
    }
}

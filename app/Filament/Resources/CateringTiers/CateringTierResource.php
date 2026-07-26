<?php

namespace App\Filament\Resources\CateringTiers;

use App\Filament\Resources\CateringTiers\Pages\CreateCateringTier;
use App\Filament\Resources\CateringTiers\Pages\EditCateringTier;
use App\Filament\Resources\CateringTiers\Pages\ListCateringTiers;
use App\Filament\Resources\CateringTiers\Schemas\CateringTierForm;
use App\Filament\Resources\CateringTiers\Tables\CateringTiersTable;
use App\Models\CateringTier;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CateringTierResource extends Resource
{
    protected static ?string $model = CateringTier::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CateringTierForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CateringTiersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\BenefitsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCateringTiers::route('/'),
            'create' => CreateCateringTier::route('/create'),
            'edit' => EditCateringTier::route('/{record}/edit'),
        ];
    }
}

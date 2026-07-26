<?php

namespace App\Filament\Resources\TierBenefits;

use App\Filament\Resources\TierBenefits\Pages\CreateTierBenefit;
use App\Filament\Resources\TierBenefits\Pages\EditTierBenefit;
use App\Filament\Resources\TierBenefits\Pages\ListTierBenefits;
use App\Filament\Resources\TierBenefits\Schemas\TierBenefitForm;
use App\Filament\Resources\TierBenefits\Tables\TierBenefitsTable;
use App\Models\TierBenefit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TierBenefitResource extends Resource
{
    protected static ?string $model = TierBenefit::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return TierBenefitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TierBenefitsTable::configure($table);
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
            'index' => ListTierBenefits::route('/'),
            'create' => CreateTierBenefit::route('/create'),
            'edit' => EditTierBenefit::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\CateringSubscriptions;

use App\Filament\Resources\CateringSubscriptions\Pages\CreateCateringSubscription;
use App\Filament\Resources\CateringSubscriptions\Pages\EditCateringSubscription;
use App\Filament\Resources\CateringSubscriptions\Pages\ListCateringSubscriptions;
use App\Filament\Resources\CateringSubscriptions\Schemas\CateringSubscriptionForm;
use App\Filament\Resources\CateringSubscriptions\Tables\CateringSubscriptionsTable;
use App\Models\CateringSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CateringSubscriptionResource extends Resource
{
    protected static ?string $model = CateringSubscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|\UnitEnum|null $navigationGroup = 'Customer';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_paid', false)->count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return static::getModel()::where('is_paid', false)->count() > 0 ? 'danger' : 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return CateringSubscriptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CateringSubscriptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getWidgets(): array
    {
        return [
            Widgets\SubscriptionStatsOverview::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCateringSubscriptions::route('/'),
            'create' => CreateCateringSubscription::route('/create'),
            'edit' => EditCateringSubscription::route('/{record}/edit'),
        ];
    }
}

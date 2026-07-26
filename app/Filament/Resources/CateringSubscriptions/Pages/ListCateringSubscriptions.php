<?php

namespace App\Filament\Resources\CateringSubscriptions\Pages;

use App\Filament\Resources\CateringSubscriptions\CateringSubscriptionResource;
use App\Filament\Resources\CateringSubscriptions\Widgets\SubscriptionStatsOverview;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCateringSubscriptions extends ListRecords
{
    protected static string $resource = CateringSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            SubscriptionStatsOverview::class,
        ];
    }
}

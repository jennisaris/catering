<?php

namespace App\Filament\Resources\CateringTiers\Pages;

use App\Filament\Resources\CateringTiers\CateringTierResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCateringTiers extends ListRecords
{
    protected static string $resource = CateringTierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

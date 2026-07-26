<?php

namespace App\Filament\Resources\CateringBonuses\Pages;

use App\Filament\Resources\CateringBonuses\CateringBonusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCateringBonuses extends ListRecords
{
    protected static string $resource = CateringBonusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\CateringTiers\Pages;

use App\Filament\Resources\CateringTiers\CateringTierResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCateringTier extends EditRecord
{
    protected static string $resource = CateringTierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

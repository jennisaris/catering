<?php

namespace App\Filament\Resources\CateringBonuses\Pages;

use App\Filament\Resources\CateringBonuses\CateringBonusResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCateringBonus extends EditRecord
{
    protected static string $resource = CateringBonusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

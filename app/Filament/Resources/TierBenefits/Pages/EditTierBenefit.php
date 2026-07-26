<?php

namespace App\Filament\Resources\TierBenefits\Pages;

use App\Filament\Resources\TierBenefits\TierBenefitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTierBenefit extends EditRecord
{
    protected static string $resource = TierBenefitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

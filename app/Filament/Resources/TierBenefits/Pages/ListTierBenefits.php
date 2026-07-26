<?php

namespace App\Filament\Resources\TierBenefits\Pages;

use App\Filament\Resources\TierBenefits\TierBenefitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTierBenefits extends ListRecords
{
    protected static string $resource = TierBenefitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

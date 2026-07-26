<?php

namespace App\Filament\Resources\CateringPhotos\Pages;

use App\Filament\Resources\CateringPhotos\CateringPhotoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCateringPhoto extends EditRecord
{
    protected static string $resource = CateringPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

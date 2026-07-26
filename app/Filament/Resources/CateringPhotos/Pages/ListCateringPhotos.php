<?php

namespace App\Filament\Resources\CateringPhotos\Pages;

use App\Filament\Resources\CateringPhotos\CateringPhotoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCateringPhotos extends ListRecords
{
    protected static string $resource = CateringPhotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

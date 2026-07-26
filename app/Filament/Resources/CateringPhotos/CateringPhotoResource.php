<?php

namespace App\Filament\Resources\CateringPhotos;

use App\Filament\Resources\CateringPhotos\Pages\CreateCateringPhoto;
use App\Filament\Resources\CateringPhotos\Pages\EditCateringPhoto;
use App\Filament\Resources\CateringPhotos\Pages\ListCateringPhotos;
use App\Filament\Resources\CateringPhotos\Schemas\CateringPhotoForm;
use App\Filament\Resources\CateringPhotos\Tables\CateringPhotosTable;
use App\Models\CateringPhoto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CateringPhotoResource extends Resource
{
    protected static ?string $model = CateringPhoto::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return CateringPhotoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CateringPhotosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCateringPhotos::route('/'),
            'create' => CreateCateringPhoto::route('/create'),
            'edit' => EditCateringPhoto::route('/{record}/edit'),
        ];
    }
}

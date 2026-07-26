<?php

namespace App\Filament\Resources\Kitchens\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class KitchenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('year')
                    ->required(),
                FileUpload::make('photo')
                    ->image()
                    ->required(),
            ]);
    }
}

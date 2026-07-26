<?php

namespace App\Filament\Resources\CateringTiers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CateringTierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('quantity')
                    ->required()
                    ->numeric(),
                TextInput::make('duration')
                    ->required()
                    ->numeric(),
                FileUpload::make('photo')
                    ->image()
                    ->required(),
                TextInput::make('tagline')
                    ->required(),
                Select::make('catering_package_id')
                    ->relationship('package', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}

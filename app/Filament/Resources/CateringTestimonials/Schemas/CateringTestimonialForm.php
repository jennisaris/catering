<?php

namespace App\Filament\Resources\CateringTestimonials\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class CateringTestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('catering_package_id')
                    ->relationship('package', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Textarea::make('message')
                    ->rows(3)
                    ->required(),
                FileUpload::make('photo')
                    ->image()
                    ->required(),
            ]);
    }
}

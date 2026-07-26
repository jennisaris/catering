<?php

namespace App\Filament\Resources\TierBenefits\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class TierBenefitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('catering_tier_id')
                    ->relationship('tier', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
            ]);
    }
}

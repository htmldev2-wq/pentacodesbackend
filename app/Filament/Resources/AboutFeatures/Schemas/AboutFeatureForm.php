<?php

namespace App\Filament\Resources\AboutFeatures\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AboutFeatureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('text')
                    ->label('Feature text')
                    ->required()
                    ->maxLength(120)
                    ->helperText('One short line shown in the rotating "About" feature slider.'),
                TextInput::make('sort_order')
                    ->label('Order')
                    ->helperText('Lower numbers show first.')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Active')
                    ->helperText('Turn off to hide this line without deleting it.')
                    ->default(true),
            ]);
    }
}

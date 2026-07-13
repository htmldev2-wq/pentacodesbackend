<?php

namespace App\Filament\Resources\TeamStats\Schemas;

use App\Filament\Support\ImageUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TeamStatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->required(),
                TextInput::make('value')
                    ->required()
                    ->helperText('e.g. "6+", "1K+"'),
                ImageUpload::make('icon_path', 'Icon', 120, 120, 'stats')
                    ->helperText('Recommended size: 120 × 120px (square). Click the × to remove the icon.'),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Active')
                    ->helperText('Turn off to hide this stat without deleting it.')
                    ->default(true),
            ]);
    }
}

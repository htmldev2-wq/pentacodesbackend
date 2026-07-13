<?php

namespace App\Filament\Resources\BannerSlides\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BannerSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('line1')
                    ->label('Line 1')
                    ->required()
                    ->maxLength(120),
                TextInput::make('line2')
                    ->label('Line 2 (bold)')
                    ->required()
                    ->maxLength(120),
                TextInput::make('line3')
                    ->label('Line 3')
                    ->required()
                    ->maxLength(120),
                TextInput::make('sort_order')
                    ->label('Order')
                    ->helperText('Lower numbers show first.')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Active')
                    ->helperText('Only active slides appear. Turn the sliding on/off on the Home page editor.')
                    ->default(true),
            ]);
    }
}

<?php

namespace App\Filament\Resources\ServiceCards\Schemas;

use App\Filament\Support\ImageUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceCardForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(80),
                ImageUpload::make('image_path', 'Icon / image', 120, 120, 'service-cards')
                    ->helperText('Recommended size: 120 × 120px (square). Upload to replace; click the × to remove the image.'),
                TextInput::make('sort_order')
                    ->label('Order')
                    ->helperText('Lower numbers show first.')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Active')
                    ->helperText('Turn off to hide this card without deleting it.')
                    ->default(true),
            ]);
    }
}

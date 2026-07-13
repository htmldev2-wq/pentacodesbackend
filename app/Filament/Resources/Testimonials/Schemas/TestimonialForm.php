<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Filament\Support\ImageUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('role')
                    ->required(),
                Textarea::make('quote')
                    ->required()
                    ->columnSpanFull(),
                Select::make('rating')
                    ->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'])
                    ->required()
                    ->default(5),
                ImageUpload::make('avatar_path', 'Avatar', 200, 200, 'testimonials')
                    ->helperText('Recommended size: 200 × 200px (square). Click the × to remove the avatar.'),
                Toggle::make('is_published')
                    ->default(true),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

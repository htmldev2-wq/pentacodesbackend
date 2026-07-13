<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Schemas\SeoFields;
use App\Filament\Support\ImageUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set, string $operation) => $operation === 'create'
                        ? $set('slug', str($state)->slug())
                        : null),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('short_desc')
                    ->label('Short description (teaser card text)')
                    ->required()
                    ->columnSpanFull(),
                ImageUpload::make('icon_path', 'Icon', 120, 120, 'services')
                    ->helperText('Recommended size: 120 × 120px (square). Click the × to remove the icon.'),
                ImageUpload::make('photo_path', 'Photo', 800, 600, 'services')
                    ->helperText('Recommended size: 800 × 600px. Click the × to remove the photo.'),
                TextInput::make('detail_heading')
                    ->label('Detail page heading')
                    ->required()
                    ->columnSpanFull(),
                RichEditor::make('detail_body')
                    ->label('Detail page body')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_featured_on_home')
                    ->label('Show in home page teaser strip')
                    ->default(true),
                SeoFields::make(),
            ]);
    }
}

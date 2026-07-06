<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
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
                    ->columnSpanFull(),
                FileUpload::make('icon_path')
                    ->label('Icon')
                    ->image()
                    ->directory('services'),
                FileUpload::make('photo_path')
                    ->label('Photo')
                    ->image()
                    ->directory('services'),
                TextInput::make('detail_heading')
                    ->label('Detail page heading')
                    ->columnSpanFull(),
                RichEditor::make('detail_body')
                    ->label('Detail page body')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_featured_on_home')
                    ->label('Show in home page teaser strip')
                    ->default(true),
            ]);
    }
}

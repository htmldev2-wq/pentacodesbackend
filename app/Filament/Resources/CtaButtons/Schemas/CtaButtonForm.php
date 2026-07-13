<?php

namespace App\Filament\Resources\CtaButtons\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CtaButtonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Button')
                    ->schema([
                        TextInput::make('label')
                            ->label('Identifies where this button appears')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                        TextInput::make('text')
                            ->label('Button text')
                            ->required(),
                        TextInput::make('url')
                            ->label('Button URL')
                            ->required(),
                        Toggle::make('open_new_tab')
                            ->label('Open in new tab'),
                        Toggle::make('is_active')
                            ->label('Enabled')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}

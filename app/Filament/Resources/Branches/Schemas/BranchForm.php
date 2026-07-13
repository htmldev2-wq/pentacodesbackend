<?php

namespace App\Filament\Resources\Branches\Schemas;

use App\Filament\Support\ImageUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('country')
                    ->required(),
                ImageUpload::make('flag_icon_path', 'Flag icon', 60, 40, 'flags')
                    ->helperText('Recommended size: 60 × 40px. Click the × to remove the flag.'),
                TextInput::make('company_line')
                    ->required(),
                Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

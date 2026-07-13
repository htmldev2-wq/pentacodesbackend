<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Schemas\SeoFields;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Page')
                    ->schema([
                        TextInput::make('name')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('key')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),
                Section::make('Banner Image')
                    ->description('Shown at the top of this page. Click the × to remove and restore the default image.')
                    ->schema([
                        FileUpload::make('banner_image_path')
                            ->label('Banner image')
                            ->image()
                            ->disk('public')
                            ->directory('pages')
                            ->visibility('public')
                            ->previewable()
                            ->deletable(),
                    ]),
                SeoFields::make(),
            ]);
    }
}

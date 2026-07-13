<?php

namespace App\Filament\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;

class SeoFields
{
    public static function make(): Fieldset
    {
        return Fieldset::make('SEO')
            ->relationship('seo')
            ->columns(2)
            ->schema([
                TextInput::make('meta_title')
                    ->label('Meta Title')
                    ->columnSpanFull(),
                Textarea::make('meta_description')
                    ->label('Meta Description')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('meta_keywords')
                    ->label('Meta Keywords')
                    ->helperText('Comma-separated')
                    ->columnSpanFull(),
                TextInput::make('og_title')
                    ->label('OG Title'),
                TextInput::make('og_keywords')
                    ->label('OG Keywords')
                    ->helperText('Comma-separated'),
                Textarea::make('og_description')
                    ->label('OG Description')
                    ->rows(2)
                    ->columnSpanFull(),
                FileUpload::make('og_image')
                    ->label('OG Image')
                    ->image()
                    ->disk('public')
                    ->directory('seo')
                    ->visibility('public')
                    ->previewable()
                    ->deletable()
                    ->columnSpanFull(),
                TextInput::make('canonical_url')
                    ->label('Canonical URL')
                    ->url()
                    ->columnSpanFull(),
                Toggle::make('robots_index')
                    ->label('Robots: Index')
                    ->default(true),
                Toggle::make('robots_follow')
                    ->label('Robots: Follow')
                    ->default(true),
                Textarea::make('schema_jsonld')
                    ->label('Schema / JSON-LD')
                    ->helperText('Raw JSON-LD, rendered inside a <script type="application/ld+json"> tag. Leave blank if not needed.')
                    ->rows(6)
                    ->columnSpanFull(),
            ]);
    }
}

<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\EditsPageContent;
use App\Filament\Support\ImageUpload;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class EditAboutPage extends EditsPageContent
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInformationCircle;

    protected static string|UnitEnum|null $navigationGroup = 'Website Pages';

    protected static ?string $navigationLabel = 'About';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'About Page';

    protected static ?string $slug = 'pages/about';

    protected function pageKey(): ?string
    {
        return 'about';
    }

    protected function settingKeys(): array
    {
        return [
            'about_intro_text', 'about_body_text', 'about_extra_paragraph',
            'mission_tagline', 'mission_body',
            'vision_tagline', 'vision_body',
            'about_page_photo_image', 'about_page_thumb_image', 'about_page_collage_image',
        ];
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Introduction')
                ->description('Intro & body are shared with the home page About block.')
                ->schema([
                    Textarea::make('about_intro_text')->label('Intro')->required()->rows(2)->columnSpanFull(),
                    Textarea::make('about_body_text')->label('Body')->required()->rows(4)->columnSpanFull(),
                    Textarea::make('about_extra_paragraph')->label('Extra paragraph (About page only)')->required()->rows(3)->columnSpanFull(),
                ]),
            Section::make('Mission & Vision')
                ->columns(2)
                ->schema([
                    TextInput::make('mission_tagline')->label('Mission tagline')->required()->maxLength(160),
                    TextInput::make('vision_tagline')->label('Vision tagline')->required()->maxLength(160),
                    Textarea::make('mission_body')->label('Mission body')->required()->rows(4),
                    Textarea::make('vision_body')->label('Vision body')->required()->rows(4),
                ]),
            Section::make('Photos')
                ->description('Leave any empty to keep the current image.')
                ->columns(3)
                ->schema([
                    ImageUpload::make('about_page_photo_image', 'Main photo', 700, 900, 'branding')
                        ->helperText('Recommended size: 700 × 900px (portrait). Click the × to remove and restore the default.'),
                    ImageUpload::make('about_page_thumb_image', 'Small photo', 400, 400, 'branding')
                        ->helperText('Recommended size: 400 × 400px (square). Click the × to remove and restore the default.'),
                    ImageUpload::make('about_page_collage_image', 'Collage image', 700, 700, 'branding')
                        ->helperText('Recommended size: 700 × 700px. Click the × to remove and restore the default.'),
                ]),
        ];
    }
}

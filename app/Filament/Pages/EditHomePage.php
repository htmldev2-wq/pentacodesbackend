<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\EditsPageContent;
use App\Filament\Support\ImageUpload;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class EditHomePage extends EditsPageContent
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|UnitEnum|null $navigationGroup = 'Website Pages';

    protected static ?string $navigationLabel = 'Home';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Home Page';

    protected static ?string $slug = 'pages/home';

    protected function pageKey(): ?string
    {
        return 'home';
    }

    protected function settingKeys(): array
    {
        return [
            'home_hero_line1', 'home_hero_line2', 'home_hero_line3',
            'home_hero_slider_enabled',
            'about_intro_text', 'about_body_text',
            'about_feature_1', 'about_feature_2', 'trusted_by_count',
            'services_section_intro', 'services_section_body',
            'home_hero_image',
            'home_about_photo_1', 'home_about_photo_2', 'home_about_photo_tall',
        ];
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Hero Banner')
                ->description('The main headline shown over the green hero panel.')
                ->columns(3)
                ->schema([
                    TextInput::make('home_hero_line1')->label('Line 1')->required()->maxLength(120),
                    TextInput::make('home_hero_line2')->label('Line 2 (bold)')->required()->maxLength(120),
                    TextInput::make('home_hero_line3')->label('Line 3')->required()->maxLength(120),
                    Toggle::make('home_hero_slider_enabled')
                        ->label('Animate the headline as a slider')
                        ->helperText('OFF = the static 3 lines above. ON = auto-loops through the "Home Banner Slides" (add them in the sidebar).')
                        ->columnSpanFull(),
                    ImageUpload::make('home_hero_image', 'Hero image', 1840, 1100, 'branding')
                        ->helperText('Recommended size: 1840 × 1100px. The image shown on the right of the green hero panel. Click the × to remove and restore the default.')
                        ->columnSpanFull(),
                ]),
            Section::make('About Preview')
                ->description('The "About Pentacodes" block on the home page. Intro & body are shared with the About page.')
                ->columns(2)
                ->schema([
                    Textarea::make('about_intro_text')->label('Intro')->required()->rows(2)->columnSpanFull(),
                    Textarea::make('about_body_text')->label('Body')->required()->rows(4)->columnSpanFull(),
                    TextInput::make('about_feature_1')->label('Feature 1')->required()->maxLength(120),
                    TextInput::make('about_feature_2')->label('Feature 2')->required()->maxLength(120),
                    TextInput::make('trusted_by_count')->label('"Trusted By" count')->required()->maxLength(20),
                ]),
            Section::make('Services Section')
                ->description('Intro text for the "Our Services" block. The service cards themselves live in Content Library → Services.')
                ->schema([
                    Textarea::make('services_section_intro')->label('Intro')->required()->rows(2)->columnSpanFull(),
                    Textarea::make('services_section_body')->label('Body')->required()->rows(2)->columnSpanFull(),
                ]),
            Section::make('About Preview Photos')
                ->description('Leave any empty to keep the current image.')
                ->columns(3)
                ->schema([
                    ImageUpload::make('home_about_photo_1', 'Photo 1', 600, 600, 'branding')
                        ->helperText('Recommended size: 600 × 600px. Click the × to remove and restore the default.'),
                    ImageUpload::make('home_about_photo_2', 'Photo 2', 600, 400, 'branding')
                        ->helperText('Recommended size: 600 × 400px. Click the × to remove and restore the default.'),
                    ImageUpload::make('home_about_photo_tall', 'Tall photo', 500, 800, 'branding')
                        ->helperText('Recommended size: 500 × 800px (portrait). Click the × to remove and restore the default.'),
                ]),
        ];
    }
}

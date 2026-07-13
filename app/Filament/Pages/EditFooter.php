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

class EditFooter extends EditsPageContent
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Global Sections';

    protected static ?string $navigationLabel = 'Footer';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Footer';

    protected static ?string $slug = 'sections/footer';

    protected function settingKeys(): array
    {
        return [
            'footer_cta_person_name', 'footer_cta_person_role', 'footer_cta_description', 'footer_cta_photo',
        ];
    }

    protected function contentSections(): array
    {
        return [
            Section::make('"Let\'s Talk" Call-to-action')
                ->description('The contact card shown at the top of the footer. Social links live under Site Information; office branches under Content Library → Branches.')
                ->columns(2)
                ->schema([
                    TextInput::make('footer_cta_person_name')->label('Contact person name')->required()->maxLength(120),
                    TextInput::make('footer_cta_person_role')->label('Contact person role')->required()->maxLength(120),
                    Textarea::make('footer_cta_description')->label('Description')->required()->rows(2)->columnSpanFull(),
                    ImageUpload::make('footer_cta_photo', 'Contact person photo', 200, 200, 'branding')
                        ->helperText('Recommended size: 200 × 200px (square). Click the × to remove and restore the default.')
                        ->columnSpanFull(),
                ]),
        ];
    }
}

<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\EditsPageContent;
use App\Filament\Support\ImageUpload;
use BackedEnum;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class EditContactPage extends EditsPageContent
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|UnitEnum|null $navigationGroup = 'Website Pages';

    protected static ?string $navigationLabel = 'Contact';

    protected static ?int $navigationSort = 5;

    protected static ?string $title = 'Contact Page';

    protected static ?string $slug = 'pages/contact';

    protected function pageKey(): ?string
    {
        return 'contact';
    }

    protected function settingKeys(): array
    {
        return ['contact_map_image'];
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Contact Page')
                ->schema([
                    Placeholder::make('contact_hint')
                        ->hiddenLabel()
                        ->content('Phone, email, WhatsApp and social links are managed under "Site Information". Office addresses are managed under Content Library → Branches. Use the "Banner & SEO" section below for this page\'s banner image and search metadata.'),
                    ImageUpload::make('contact_map_image', 'Map image', 1000, 654, 'contact')
                        ->helperText('Recommended size: 1000 × 654px. The map shown in the contact card. Click the × to remove and restore the default.'),
                ]),
        ];
    }
}

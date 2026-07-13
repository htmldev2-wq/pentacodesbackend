<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\EditsPageContent;
use BackedEnum;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class EditServicesPage extends EditsPageContent
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|UnitEnum|null $navigationGroup = 'Website Pages';

    protected static ?string $navigationLabel = 'Services';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Services Page';

    protected static ?string $slug = 'pages/services';

    protected function pageKey(): ?string
    {
        return 'services_index';
    }

    protected function settingKeys(): array
    {
        return [];
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Service Cards')
                ->description('The list of services shown on this page is managed under Content Library → Services (add, edit, reorder, and feature on the home page there).')
                ->schema([
                    Placeholder::make('services_hint')
                        ->hiddenLabel()
                        ->content('Use the "Banner & SEO" section below to set this page\'s banner image and search metadata.'),
                ]),
        ];
    }
}

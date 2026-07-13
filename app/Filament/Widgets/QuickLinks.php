<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\EditAboutPage;
use App\Filament\Pages\EditContactPage;
use App\Filament\Pages\EditFooter;
use App\Filament\Pages\EditHomePage;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Services\ServiceResource;
use Filament\Widgets\Widget;

class QuickLinks extends Widget
{
    protected string $view = 'filament.widgets.quick-links';

    protected static ?int $sort = 0;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('manage-settings') ?? false;
    }

    /** @return array<int, array<string, string>> */
    public function getLinks(): array
    {
        return [
            ['label' => 'Home Page', 'icon' => 'heroicon-o-home', 'color' => 'success', 'url' => EditHomePage::getUrl()],
            ['label' => 'About Page', 'icon' => 'heroicon-o-information-circle', 'color' => 'info', 'url' => EditAboutPage::getUrl()],
            ['label' => 'Contact Page', 'icon' => 'heroicon-o-envelope', 'color' => 'warning', 'url' => EditContactPage::getUrl()],
            ['label' => 'Footer', 'icon' => 'heroicon-o-rectangle-group', 'color' => 'gray', 'url' => EditFooter::getUrl()],
            ['label' => 'Services', 'icon' => 'heroicon-o-squares-2x2', 'color' => 'primary', 'url' => ServiceResource::getUrl()],
            ['label' => 'Leads', 'icon' => 'heroicon-o-inbox', 'color' => 'danger', 'url' => LeadResource::getUrl()],
        ];
    }
}

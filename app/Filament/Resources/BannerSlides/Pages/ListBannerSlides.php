<?php

namespace App\Filament\Resources\BannerSlides\Pages;

use App\Filament\Resources\BannerSlides\BannerSlideResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBannerSlides extends ListRecords
{
    protected static string $resource = BannerSlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

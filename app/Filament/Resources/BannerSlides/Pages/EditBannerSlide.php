<?php

namespace App\Filament\Resources\BannerSlides\Pages;

use App\Filament\Resources\BannerSlides\BannerSlideResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBannerSlide extends EditRecord
{
    protected static string $resource = BannerSlideResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

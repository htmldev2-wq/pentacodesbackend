<?php

namespace App\Filament\Resources\CtaButtons\Pages;

use App\Filament\Resources\CtaButtons\CtaButtonResource;
use Filament\Resources\Pages\EditRecord;

class EditCtaButton extends EditRecord
{
    protected static string $resource = CtaButtonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}

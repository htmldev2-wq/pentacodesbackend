<?php

namespace App\Filament\Resources\CtaButtons\Pages;

use App\Filament\Resources\CtaButtons\CtaButtonResource;
use Filament\Resources\Pages\ListRecords;

class ListCtaButtons extends ListRecords
{
    protected static string $resource = CtaButtonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}

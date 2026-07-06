<?php

namespace App\Filament\Resources\TeamStats\Pages;

use App\Filament\Resources\TeamStats\TeamStatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTeamStats extends ListRecords
{
    protected static string $resource = TeamStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

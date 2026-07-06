<?php

namespace App\Filament\Resources\TeamStats\Pages;

use App\Filament\Resources\TeamStats\TeamStatResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeamStat extends EditRecord
{
    protected static string $resource = TeamStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

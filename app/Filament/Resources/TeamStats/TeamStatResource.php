<?php

namespace App\Filament\Resources\TeamStats;

use App\Filament\Resources\TeamStats\Pages\CreateTeamStat;
use App\Filament\Resources\TeamStats\Pages\EditTeamStat;
use App\Filament\Resources\TeamStats\Pages\ListTeamStats;
use App\Filament\Resources\TeamStats\Schemas\TeamStatForm;
use App\Filament\Resources\TeamStats\Tables\TeamStatsTable;
use App\Models\TeamStat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TeamStatResource extends Resource
{
    protected static ?string $model = TeamStat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|\UnitEnum|null $navigationGroup = 'Content Library';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return TeamStatForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeamStatsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTeamStats::route('/'),
            'create' => CreateTeamStat::route('/create'),
            'edit' => EditTeamStat::route('/{record}/edit'),
        ];
    }
}

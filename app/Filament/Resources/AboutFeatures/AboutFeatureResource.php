<?php

namespace App\Filament\Resources\AboutFeatures;

use App\Filament\Resources\AboutFeatures\Pages\CreateAboutFeature;
use App\Filament\Resources\AboutFeatures\Pages\EditAboutFeature;
use App\Filament\Resources\AboutFeatures\Pages\ListAboutFeatures;
use App\Filament\Resources\AboutFeatures\Schemas\AboutFeatureForm;
use App\Filament\Resources\AboutFeatures\Tables\AboutFeaturesTable;
use App\Models\AboutFeature;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AboutFeatureResource extends Resource
{
    protected static ?string $model = AboutFeature::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static string|\UnitEnum|null $navigationGroup = 'Content Library';

    protected static ?string $navigationLabel = 'About Feature Slides';

    protected static ?string $modelLabel = 'about feature';

    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('manage-settings') ?? false;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage-settings') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return AboutFeatureForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AboutFeaturesTable::configure($table);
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
            'index' => ListAboutFeatures::route('/'),
            'create' => CreateAboutFeature::route('/create'),
            'edit' => EditAboutFeature::route('/{record}/edit'),
        ];
    }
}

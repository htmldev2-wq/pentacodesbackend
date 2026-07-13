<?php

namespace App\Filament\Resources\BannerSlides;

use App\Filament\Resources\BannerSlides\Pages\CreateBannerSlide;
use App\Filament\Resources\BannerSlides\Pages\EditBannerSlide;
use App\Filament\Resources\BannerSlides\Pages\ListBannerSlides;
use App\Filament\Resources\BannerSlides\Schemas\BannerSlideForm;
use App\Filament\Resources\BannerSlides\Tables\BannerSlidesTable;
use App\Models\BannerSlide;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BannerSlideResource extends Resource
{
    protected static ?string $model = BannerSlide::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Website Pages';

    protected static ?string $navigationLabel = 'Home Banner Slides';

    protected static ?string $modelLabel = 'banner slide';

    protected static ?int $navigationSort = 2;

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
        return BannerSlideForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BannerSlidesTable::configure($table);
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
            'index' => ListBannerSlides::route('/'),
            'create' => CreateBannerSlide::route('/create'),
            'edit' => EditBannerSlide::route('/{record}/edit'),
        ];
    }
}

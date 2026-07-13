<?php

namespace App\Filament\Resources\CtaButtons;

use App\Filament\Resources\CtaButtons\Pages\EditCtaButton;
use App\Filament\Resources\CtaButtons\Pages\ListCtaButtons;
use App\Filament\Resources\CtaButtons\Schemas\CtaButtonForm;
use App\Filament\Resources\CtaButtons\Tables\CtaButtonsTable;
use App\Models\CtaButton;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

/**
 * Buttons are seeded, fixed slots already wired into the templates — no
 * create/delete since a new button with no template slot wouldn't render
 * anywhere on the site.
 */
class CtaButtonResource extends Resource
{
    protected static ?string $model = CtaButton::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCursorArrowRays;

    protected static ?string $navigationLabel = 'Buttons';

    protected static string|\UnitEnum|null $navigationGroup = 'Content Library';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'Button';

    protected static ?string $pluralModelLabel = 'Buttons';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('manage-settings') ?? false;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage-settings') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return CtaButtonForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CtaButtonsTable::configure($table);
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
            'index' => ListCtaButtons::route('/'),
            'edit' => EditCtaButton::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\CtaButtons\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CtaButtonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->searchable(),
                TextColumn::make('text'),
                TextColumn::make('url')
                    ->limit(40),
                IconColumn::make('open_new_tab')
                    ->label('New tab')
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Enabled')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}

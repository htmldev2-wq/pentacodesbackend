<?php

namespace App\Filament\Resources\Leads\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LeadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email')->copyable(),
                        TextEntry::make('phone')->copyable(),
                        TextEntry::make('website'),
                    ]),
                Section::make('Message')
                    ->schema([
                        TextEntry::make('message')
                            ->columnSpanFull()
                            ->prose(),
                    ]),
                Section::make('Submission details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('form_id')->label('Form'),
                        TextEntry::make('source_page')->label('Source page')->url(fn ($state) => $state, shouldOpenInNewTab: true),
                        TextEntry::make('user_agent')->label('User agent')->columnSpanFull(),
                        TextEntry::make('created_at')->label('Received')->dateTime('d M Y, H:i'),
                    ]),
            ]);
    }
}

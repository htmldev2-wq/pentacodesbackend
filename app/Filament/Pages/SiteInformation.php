<?php

namespace App\Filament\Pages;

use App\Filament\Pages\Concerns\EditsPageContent;
use App\Filament\Support\ImageUpload;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class SiteInformation extends EditsPageContent
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static string|UnitEnum|null $navigationGroup = 'Site Information';

    protected static ?string $navigationLabel = 'Site Information';

    protected static ?int $navigationSort = 0;

    protected static ?string $title = 'Site Information';

    protected static ?string $slug = 'settings/site-information';

    protected function settingKeys(): array
    {
        return [
            'site_logo', 'site_favicon',
            'contact_phone', 'contact_toll_free', 'whatsapp_number',
            'contact_email', 'lead_recipient_email',
            'social_facebook_url', 'social_twitter_url', 'social_linkedin_url',
            'social_instagram_url', 'social_pinterest_url', 'social_youtube_url',
            'meta_default_title', 'meta_default_description',
            'float_share_enabled', 'float_call_enabled', 'float_whatsapp_enabled',
        ];
    }

    protected function contentSections(): array
    {
        return [
            Section::make('Branding')
                ->description('Logo and browser-tab icon used across the whole site.')
                ->columns(2)
                ->schema([
                    ImageUpload::make('site_logo', 'Logo', 240, 64, 'branding')
                        ->helperText('Recommended size: 240 × 64px. Click the × to remove and restore the default.')
                        ->rules(['dimensions:min_width=120,min_height=32']),
                    ImageUpload::make('site_favicon', 'Favicon', 512, 512, 'branding')
                        ->helperText('Recommended size: 512 × 512px (square). Click the × to remove and restore the default.'),
                ]),
            Section::make('Contact Details')
                ->description('Shown in the header call/WhatsApp buttons, the contact page and the footer.')
                ->columns(2)
                ->schema([
                    TextInput::make('contact_phone')->label('Phone number')->required()->tel()->maxLength(40),
                    TextInput::make('contact_toll_free')->label('Toll-free number')->required()->maxLength(40),
                    TextInput::make('whatsapp_number')->label('WhatsApp number')->required()->maxLength(20)
                        ->helperText('Digits only, incl. country code (e.g. 918848668892).'),
                    TextInput::make('contact_email')->label('Email address')->required()->email()->maxLength(120),
                    TextInput::make('lead_recipient_email')->label('Recipient email (form submissions)')->required()->email()->maxLength(120)
                        ->helperText('Contact-form enquiries are emailed here.')
                        ->columnSpanFull(),
                ]),
            Section::make('Social Media Links')
                ->description('Full URLs (https://…). Shown in the footer.')
                ->columns(3)
                ->schema([
                    TextInput::make('social_facebook_url')->label('Facebook')->url()->required(),
                    TextInput::make('social_twitter_url')->label('Twitter / X')->url()->required(),
                    TextInput::make('social_linkedin_url')->label('LinkedIn')->url()->required(),
                    TextInput::make('social_instagram_url')->label('Instagram')->url()->required(),
                    TextInput::make('social_pinterest_url')->label('Pinterest')->url()->required(),
                    TextInput::make('social_youtube_url')->label('YouTube')->url()->required(),
                ]),
            Section::make('Floating Action Buttons')
                ->description('The floating buttons at the bottom-right of every page. Turn any off to hide it site-wide.')
                ->columns(3)
                ->schema([
                    Toggle::make('float_share_enabled')->label('Show Share button')->default(true),
                    Toggle::make('float_call_enabled')->label('Show Call button')->default(true),
                    Toggle::make('float_whatsapp_enabled')->label('Show WhatsApp button')->default(true),
                ]),
            Section::make('SEO Defaults')
                ->description('Fallback title & description for any page that does not set its own.')
                ->schema([
                    TextInput::make('meta_default_title')->label('Default meta title')->required()->maxLength(255)->columnSpanFull(),
                    \Filament\Forms\Components\Textarea::make('meta_default_description')->label('Default meta description')->required()->rows(2)->columnSpanFull(),
                ]),
        ];
    }
}

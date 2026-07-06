<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.pages.manage-site-settings';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $slug = 'site-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('manage-settings') ?? false;
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage-settings') ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(SiteSetting::query()->pluck('value', 'key')->all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Home Hero Banner')
                    ->columns(3)
                    ->schema([
                        TextInput::make('home_hero_line1')->label('Line 1'),
                        TextInput::make('home_hero_line2')->label('Line 2 (bold)'),
                        TextInput::make('home_hero_line3')->label('Line 3'),
                    ]),
                Section::make('About')
                    ->schema([
                        Textarea::make('about_intro_text')->label('Intro')->rows(2)->columnSpanFull(),
                        Textarea::make('about_body_text')->label('Body')->rows(4)->columnSpanFull(),
                        Textarea::make('about_extra_paragraph')->label('Extra paragraph (About page only)')->rows(2)->columnSpanFull(),
                        TextInput::make('about_feature_1')->label('Feature 1'),
                        TextInput::make('about_feature_2')->label('Feature 2'),
                        TextInput::make('trusted_by_count')->label('"Trusted By" count'),
                    ]),
                Section::make('Mission & Vision')
                    ->columns(2)
                    ->schema([
                        TextInput::make('mission_tagline')->label('Mission tagline'),
                        TextInput::make('vision_tagline')->label('Vision tagline'),
                        Textarea::make('mission_body')->label('Mission body')->rows(3),
                        Textarea::make('vision_body')->label('Vision body')->rows(3),
                    ]),
                Section::make('Services Section (Home)')
                    ->schema([
                        Textarea::make('services_section_intro')->label('Intro')->rows(2)->columnSpanFull(),
                        Textarea::make('services_section_body')->label('Body')->rows(2)->columnSpanFull(),
                    ]),
                Section::make('Contact & Footer')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_phone')->label('Phone'),
                        TextInput::make('contact_toll_free')->label('Toll-free number'),
                        TextInput::make('whatsapp_number')->label('WhatsApp number (digits only)'),
                        TextInput::make('footer_cta_person_name')->label('Footer CTA person name'),
                        TextInput::make('footer_cta_person_role')->label('Footer CTA person role'),
                        Textarea::make('footer_cta_description')->label('Footer CTA description')->rows(2)->columnSpanFull(),
                    ]),
                Section::make('Social Links')
                    ->columns(3)
                    ->schema([
                        TextInput::make('social_facebook_url')->label('Facebook')->url(),
                        TextInput::make('social_twitter_url')->label('Twitter / X')->url(),
                        TextInput::make('social_linkedin_url')->label('LinkedIn')->url(),
                        TextInput::make('social_instagram_url')->label('Instagram')->url(),
                        TextInput::make('social_pinterest_url')->label('Pinterest')->url(),
                        TextInput::make('social_youtube_url')->label('YouTube')->url(),
                    ]),
                Section::make('SEO Defaults')
                    ->schema([
                        TextInput::make('meta_default_title')->label('Default meta title')->columnSpanFull(),
                        Textarea::make('meta_default_description')->label('Default meta description')->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            SiteSetting::set($key, $value);
        }

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }
}

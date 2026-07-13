<?php

namespace App\Filament\Pages\Concerns;

use App\Filament\Support\ImageUpload;
use App\Models\Page;
use App\Models\SiteSetting;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page as FilamentPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;

/**
 * Base screen for editing the content of a single website page/section.
 *
 * Children declare the content sections (built from SiteSetting keys) via
 * {@see contentSections()} and, if the section maps to a routed page, a
 * {@see pageKey()} so the banner image + SEO for that page are edited on the
 * same screen. Everything is held in one `$data` array and split back out to
 * the SiteSetting store, the Page model and its SeoMeta on save.
 */
abstract class EditsPageContent extends FilamentPage implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.pages.page-content';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /** SiteSetting keys this screen owns. @return array<int, string> */
    abstract protected function settingKeys(): array;

    /** Content sections (Filament components) shown at the top of the form. @return array<int, mixed> */
    abstract protected function contentSections(): array;

    /** Routed page key ('home', 'about', 'contact', 'services_index') for banner + SEO, or null. */
    protected function pageKey(): ?string
    {
        return null;
    }

    protected const SEO_FIELDS = [
        'meta_title', 'meta_description', 'meta_keywords',
        'og_title', 'og_description', 'og_keywords', 'og_image',
        'canonical_url', 'robots_index', 'robots_follow', 'schema_jsonld',
    ];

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
        $data = SiteSetting::query()
            ->whereIn('key', $this->settingKeys())
            ->pluck('value', 'key')
            ->all();

        foreach ($this->settingKeys() as $key) {
            $data[$key] ??= null;
        }

        if ($pageKey = $this->pageKey()) {
            $page = Page::with('seo')->where('key', $pageKey)->first();
            $data['banner_image_path'] = $page?->banner_image_path;

            $seo = $page?->seo;
            foreach (self::SEO_FIELDS as $field) {
                $data[$field] = $seo?->{$field};
            }
            $data['robots_index'] = $seo?->robots_index ?? true;
            $data['robots_follow'] = $seo?->robots_follow ?? true;
        }

        $this->form->fill($data);
    }

    public function form(Schema $schema): Schema
    {
        $components = $this->contentSections();

        if ($this->pageKey()) {
            $components[] = $this->bannerAndSeoSection();
        }

        return $schema
            ->statePath('data')
            ->components($components);
    }

    protected function bannerAndSeoSection(): Section
    {
        return Section::make('Banner & SEO')
            ->description('The banner shown at the top of this page and its search-engine metadata.')
            ->collapsible()
            ->collapsed()
            ->columns(2)
            ->schema([
                ImageUpload::make('banner_image_path', 'Banner image', 1600, 500, 'pages')
                    ->helperText('Recommended size: 1600 × 500px (wide). Click the × to remove and restore the default.')
                    ->columnSpanFull(),
                TextInput::make('meta_title')->label('Meta title')->required()->maxLength(255)->columnSpanFull(),
                Textarea::make('meta_description')->label('Meta description')->required()->rows(2)->columnSpanFull(),
                TextInput::make('meta_keywords')->label('Meta keywords')->helperText('Comma-separated')->columnSpanFull(),
                TextInput::make('og_title')->label('OG title'),
                TextInput::make('og_keywords')->label('OG keywords'),
                Textarea::make('og_description')->label('OG description')->rows(2)->columnSpanFull(),
                ImageUpload::make('og_image', 'OG / share image', 1200, 630, 'seo')
                    ->helperText('Recommended size: 1200 × 630px (social share). Click the × to remove and restore the default.')
                    ->columnSpanFull(),
                TextInput::make('canonical_url')->label('Canonical URL')->url()->columnSpanFull(),
                Toggle::make('robots_index')->label('Allow search indexing')->default(true),
                Toggle::make('robots_follow')->label('Allow link following')->default(true),
                Textarea::make('schema_jsonld')->label('Schema / JSON-LD')->rows(4)->columnSpanFull()
                    ->helperText('Raw JSON-LD; leave blank if not needed.'),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($this->settingKeys() as $key) {
            if (array_key_exists($key, $state)) {
                // A blank image field means the admin removed it: persist the
                // blank so the frontend falls back to its bundled default.
                SiteSetting::set($key, $state[$key]);
            }
        }

        if ($pageKey = $this->pageKey()) {
            $page = Page::firstOrCreate(
                ['key' => $pageKey],
                ['name' => ucwords(str_replace('_', ' ', $pageKey))],
            );

            // Persist the banner as-is (blank = removed → frontend default).
            $page->banner_image_path = $state['banner_image_path'] ?? null;
            $page->save();

            $seoData = collect($state)->only(self::SEO_FIELDS)->all();
            $page->seo()->updateOrCreate([], $seoData);
        }

        Notification::make()
            ->title('Saved')
            ->body('Your changes are now live on the website.')
            ->success()
            ->send();
    }
}

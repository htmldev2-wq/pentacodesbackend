<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

/**
 * Backfills per-page/per-service SEO with the currently-effective title and
 * description, so the admin sees pre-filled values (matching what's already
 * live) instead of blank SEO fields — the values still only ever act as an
 * override; the frontend falls back to these same defaults regardless.
 */
class SeoMetaSeeder extends Seeder
{
    public function run(): void
    {
        $defaultDescription = SiteSetting::get('meta_default_description');

        $pageTitles = [
            'home' => SiteSetting::get('meta_default_title'),
            'about' => 'About Us — Pentacodes IT Solutions',
            'contact' => 'Contact Us — Pentacodes IT Solutions',
            'services_index' => 'Our Services — Pentacodes IT Solutions',
        ];

        foreach ($pageTitles as $key => $title) {
            $page = Page::where('key', $key)->first();

            if (! $page || ! $title) {
                continue;
            }

            $page->seo()->firstOrCreate([], [
                'meta_title' => $title,
                'meta_description' => $defaultDescription,
            ]);
        }

        Service::all()->each(function (Service $service) use ($defaultDescription) {
            $service->seo()->firstOrCreate([], [
                'meta_title' => ($service->detail_heading ?? $service->name).' — Pentacodes IT Solutions',
                'meta_description' => $service->short_desc ?: $defaultDescription,
            ]);
        });
    }
}

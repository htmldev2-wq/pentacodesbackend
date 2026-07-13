<?php

namespace Database\Seeders;

use App\Models\CtaButton;
use Illuminate\Database\Seeder;

class CtaButtonSeeder extends Seeder
{
    public function run(): void
    {
        $buttons = [
            [
                'key' => 'home_hero_contact_us',
                'label' => 'Home Hero — Primary Button',
                'text' => 'CONTACT US',
                'url' => route('contact', [], false),
            ],
            [
                'key' => 'home_hero_free_consultation',
                'label' => 'Home Hero — Secondary Button',
                'text' => 'FREE CONSULTATION',
                'url' => route('contact', [], false),
            ],
            [
                'key' => 'header_get_a_quote',
                'label' => 'Header — Get A Quote Button',
                'text' => 'GET A QUOTE',
                'url' => route('contact', [], false),
            ],
            [
                'key' => 'home_about_know_more',
                'label' => 'Home About Section — Know More Button',
                'text' => 'KNOW MORE',
                'url' => route('about', [], false),
            ],
            [
                'key' => 'home_services_know_more',
                'label' => 'Home Services Section — Know More Button',
                'text' => 'KNOW MORE',
                'url' => route('services.index', [], false),
            ],
            [
                'key' => 'about_read_more',
                'label' => 'About Page — Read More Button',
                'text' => 'Read More',
                'url' => route('contact', [], false),
            ],
        ];

        foreach ($buttons as $button) {
            CtaButton::updateOrCreate(['key' => $button['key']], $button);
        }
    }
}

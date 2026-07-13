<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['key' => 'home', 'name' => 'Home Page'],
            ['key' => 'about', 'name' => 'About Us', 'banner_image_path' => 'assets/images/innerbanner-photo.png'],
            ['key' => 'contact', 'name' => 'Contact Us', 'banner_image_path' => 'assets/images/contact-banner.jpg'],
            ['key' => 'services_index', 'name' => 'Our Services', 'banner_image_path' => 'assets/images/services-banner.jpg'],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(['key' => $page['key']], $page);
        }
    }
}

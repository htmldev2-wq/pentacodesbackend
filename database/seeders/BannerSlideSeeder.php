<?php

namespace Database\Seeders;

use App\Models\BannerSlide;
use Illuminate\Database\Seeder;

class BannerSlideSeeder extends Seeder
{
    public function run(): void
    {
        if (BannerSlide::count() > 0) {
            return;
        }

        $slides = [
            ['line1' => 'Crafting', 'line2' => 'Digital Experience', 'line3' => 'to Help Brands Grow'],
            ['line1' => 'Building', 'line2' => 'Smart Solutions', 'line3' => 'that Drive Results'],
            ['line1' => 'Designing', 'line2' => 'Powerful Websites', 'line3' => 'that Convert'],
        ];

        foreach ($slides as $i => $slide) {
            BannerSlide::create($slide + ['sort_order' => $i, 'is_active' => true]);
        }
    }
}

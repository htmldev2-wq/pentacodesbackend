<?php

namespace Database\Seeders;

use App\Models\AboutFeature;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class AboutFeatureSeeder extends Seeder
{
    public function run(): void
    {
        if (AboutFeature::count() > 0) {
            return;
        }

        $features = [
            SiteSetting::get('about_feature_1', 'We provide the best web services'),
            SiteSetting::get('about_feature_2', 'Solution for small & large businesses'),
        ];

        foreach ($features as $i => $text) {
            AboutFeature::create([
                'text' => $text,
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminUserSeeder::class,
            ServiceSeeder::class,
            TestimonialSeeder::class,
            TeamStatSeeder::class,
            BranchSeeder::class,
            SiteSettingSeeder::class,
            PageSeeder::class,
            CtaButtonSeeder::class,
            SeoMetaSeeder::class,
            BannerSlideSeeder::class,
            ServiceCardSeeder::class,
            AboutFeatureSeeder::class,
        ]);
    }
}

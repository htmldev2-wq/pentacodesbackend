<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'country' => 'USA',
                'flag_icon_path' => 'assets/icons/flag-usa.png',
                'company_line' => 'Mighty Warners INC',
                'address' => 'New York, United States of America',
                'sort_order' => 1,
            ],
            [
                'country' => 'Canada',
                'flag_icon_path' => 'assets/icons/flag-canada.png',
                'company_line' => 'Mighty Warners INC',
                'address' => 'Ontario, Canada',
                'sort_order' => 2,
            ],
            [
                'country' => 'UAE',
                'flag_icon_path' => 'assets/icons/flag-uae.png',
                'company_line' => null,
                'address' => "Office #816 - 8th Floor, The Burlington Tower,\nMarasi Drive, Business Bay - Dubai, UAE",
                'sort_order' => 3,
            ],
            [
                'country' => 'India',
                'flag_icon_path' => 'assets/icons/flag-india.png',
                'company_line' => null,
                'address' => "Jomer Symphony, 9th Floor,\nChalikkavattom, Vyttila, Kochi, Kerala 682019",
                'sort_order' => 4,
            ],
            [
                'country' => 'India',
                'flag_icon_path' => 'assets/icons/flag-india.png',
                'company_line' => null,
                'address' => "C 56/25, Sector-62, G.B. Nagar,\nNoida, Uttar Pradesh - 201301",
                'sort_order' => 5,
            ],
            [
                'country' => 'Poland',
                'flag_icon_path' => 'assets/icons/flag-poland.png',
                'company_line' => null,
                'address' => "Office #816 - 8th Floor\nThe Burlington Tower,\nMarasi Drive, Business Bay - Poland",
                'sort_order' => 6,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['country' => $branch['country'], 'sort_order' => $branch['sort_order']],
                $branch
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\TeamStat;
use Illuminate\Database\Seeder;

class TeamStatSeeder extends Seeder
{
    public function run(): void
    {
        $stats = [
            ['label' => 'Years Of Experience', 'value' => '6+', 'icon_path' => 'assets/icons/stat-experience.png', 'sort_order' => 1],
            ['label' => 'Projects', 'value' => '1K+', 'icon_path' => 'assets/icons/stat-projects.png', 'sort_order' => 2],
            ['label' => 'Countries', 'value' => '10+', 'icon_path' => 'assets/icons/stat-countries.png', 'sort_order' => 3],
            ['label' => 'Clients', 'value' => '1k+', 'icon_path' => 'assets/icons/stat-clients.png', 'sort_order' => 4],
        ];

        foreach ($stats as $stat) {
            TeamStat::updateOrCreate(['label' => $stat['label']], $stat);
        }
    }
}

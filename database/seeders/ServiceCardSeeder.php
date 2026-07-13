<?php

namespace Database\Seeders;

use App\Models\ServiceCard;
use Illuminate\Database\Seeder;

class ServiceCardSeeder extends Seeder
{
    public function run(): void
    {
        if (ServiceCard::count() > 0) {
            return;
        }

        $cards = [
            ['title' => 'Graphic Designing', 'image_path' => 'assets/icons/svc-graphic.png'],
            ['title' => 'UI / UX Designing', 'image_path' => 'assets/icons/svc-uiux.png'],
            ['title' => 'Web Development', 'image_path' => 'assets/icons/svc-webdev.png'],
            ['title' => 'Digital Marketing', 'image_path' => 'assets/icons/svc-digital.png'],
        ];

        foreach ($cards as $i => $card) {
            ServiceCard::create($card + ['sort_order' => $i, 'is_active' => true]);
        }
    }
}

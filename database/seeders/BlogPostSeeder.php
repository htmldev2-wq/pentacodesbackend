<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'top-5-seo-myths-1',
                'title' => 'Watch Out For These Top 5 SEO Myths That Can Misguide Your Business Strategy',
                'excerpt' => null,
                'image_path' => 'assets/images/post-1.png',
                'read_minutes' => 4,
                'published_at' => '2021-08-08 00:00:00',
            ],
            [
                'slug' => '10-ways-website-load-faster',
                'title' => '10 Ways To Make Your Website Load Faster',
                'excerpt' => 'You clearly know that page speed',
                'image_path' => 'assets/images/post-2.png',
                'read_minutes' => 4,
                'published_at' => '2021-08-08 00:00:01',
            ],
            [
                'slug' => 'top-5-seo-myths-2',
                'title' => 'Watch Out For These Top 5 SEO Myths That Can Misguide Your Business Strategy',
                'excerpt' => null,
                'image_path' => 'assets/images/post-3.png',
                'read_minutes' => 4,
                'published_at' => '2021-08-08 00:00:02',
            ],
            [
                'slug' => 'top-5-seo-myths-3',
                'title' => 'Watch Out For These Top 5 SEO Myths That Can Misguide Your Business Strategy',
                'excerpt' => null,
                'image_path' => 'assets/images/post-4.png',
                'read_minutes' => 4,
                'published_at' => '2021-08-08 00:00:03',
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}

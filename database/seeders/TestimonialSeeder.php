<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Daisy Welch',
                'role' => 'Chief Branding Producer',
                'quote' => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries but also the leap into electronic typesetting, remaining essentially unchanged.",
                'sort_order' => 1,
            ],
            [
                'name' => 'Marvin Paul',
                'role' => 'Brand Designer',
                'quote' => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.",
                'sort_order' => 2,
            ],
            [
                'name' => 'Sarah Johnson',
                'role' => 'Marketing Head',
                'quote' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. It has survived not only five centuries but also the leap into electronic typesetting, remaining essentially unchanged in its form. It was popularised in the 1960s with the release of Letraset sheets, and more recently with desktop publishing software like Aldus PageMaker.',
                'sort_order' => 3,
            ],
            [
                'name' => 'James Carter',
                'role' => 'Product Manager',
                'quote' => 'It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Emily Chen',
                'role' => 'UX Lead',
                'quote' => 'Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor, looked up one of the more obscure Latin words and discovered its undoubtable source.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Robert Kim',
                'role' => 'Operations Director',
                'quote' => 'There are many variations of passages available, but the majority have suffered alteration in some form, by injected humour, or randomised words.',
                'sort_order' => 6,
            ],
            [
                'name' => 'Olivia Brown',
                'role' => 'Creative Director',
                'quote' => "If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of the text. All the generators tend to repeat predefined chunks, injecting humour or randomised words that don't look convincing.",
                'sort_order' => 7,
            ],
            [
                'name' => 'Michael Lee',
                'role' => 'Founder & CEO',
                'quote' => 'All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet.',
                'sort_order' => 8,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name'], 'role' => $testimonial['role']],
                $testimonial
            );
        }
    }
}

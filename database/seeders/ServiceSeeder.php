<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'web-designing-development',
                'name' => 'Web Designing & Development',
                'short_desc' => 'We combine creativity, technology, and strategy to deliver websites that create impact.',
                'icon_path' => 'assets/icons/service-web.png',
                'photo_path' => 'assets/images/svc-photo-marketing.jpg',
                'detail_heading' => 'WEB DESIGNING & DEVELOPMENT',
                'detail_body' => "<p>We combine creativity, technology, and strategy to deliver websites that create impact.</p><p>Our team designs and builds fast, responsive, and search-friendly websites tailored to your brand — from simple business sites to full e-commerce platforms.</p>",
                'sort_order' => 1,
                'is_featured_on_home' => true,
            ],
            [
                'slug' => 'graphic-designing',
                'name' => 'Graphic Designing',
                'short_desc' => 'Graphic design represents the art and practice that visually convey messages and information.',
                'icon_path' => 'assets/icons/service-graphic.png',
                'photo_path' => 'assets/images/svc-photo-marketing.jpg',
                'detail_heading' => 'GRAPHIC DESIGN',
                'detail_body' => '<p>Graphic design represents the art and practice that visually convey messages and information.</p>',
                'sort_order' => 2,
                'is_featured_on_home' => true,
            ],
            [
                'slug' => 'digital-marketing',
                'name' => 'Digital Marketing',
                'short_desc' => 'We understand that every business is unique, so we create customized digital strategies based on your industry,',
                'icon_path' => 'assets/icons/service-digital.png',
                'photo_path' => 'assets/images/svc-photo-corporate.png',
                'detail_heading' => 'DIGITAL MARKETING',
                'detail_body' => '<p>We understand that every business is unique, so we create customized digital strategies based on your industry, audience, and goals.</p>',
                'sort_order' => 3,
                'is_featured_on_home' => true,
            ],
            [
                'slug' => 'quickbooks',
                'name' => 'QuickBooks',
                'short_desc' => 'QuickBooks Cloud Hosting services let you install your QuickBooks application on a third-party server',
                'icon_path' => null,
                'photo_path' => 'assets/images/svc-photo-corporate.png',
                'detail_heading' => 'QUICKBOOKS CLOUD HOSTING',
                'detail_body' => "<p>QuickBooks Cloud Hosting services let you install your QuickBooks application on a third-party server that is effortlessly accessible from anywhere and at any time. All you require is a strong internet connection. Who doesn't like to work in a hassle-free environment? Everyone does. As a QuickBooks Cloud Hosting services provider helps you work in that hassle-free environment if you are a QuickBooks software user.</p>"
                    ."<p>With the third-party servers, you can have access to any Quickbooks version of your choice, be it QuickBooks Premier, QuickBooks Pro, QuickBooks POS, QuickBooks Accountant, or whatnot. You just have to pay a fee to the service provider depending on your user bandwidth and other required resources.</p>"
                    .'<h3>What Are Some Considerations For Cloud Hosting Providers?</h3>'
                    .'<p>You can independently switch between the services providers while choosing the Cloud Hosting packages. However, it is always advisable to go for an Intuit Authorized cloud hosting service provider. Here are some considerations for cloud hosting providers:</p>'
                    .'<ul><li>Well-equipped IT infrastructure and data center practices</li><li>Round-the-cloud customer assistance</li><li>Supports all the QuickBooks versions</li><li>99.99% Uptime guarantee</li></ul>'
                    .'<h3>Features of QuickBooks Hosting</h3>'
                    .'<ul>'
                    .'<li><strong>Save Time</strong> — access and update your accounting data anytime, anywhere, without visiting the office.</li>'
                    .'<li><strong>Security</strong> — a dedicated virtual environment protected against malware, hackers, and viruses.</li>'
                    .'<li><strong>Multiple User Access</strong> — securely access your data and collaborate with colleagues from anywhere.</li>'
                    .'<li><strong>Reduction In IT Cost</strong> — a budget-friendly alternative to expensive in-house servers.</li>'
                    .'<li><strong>24x7 Expert Assistance</strong> — our experts are available round the clock to assist you.</li>'
                    .'<li><strong>Multiple Device Access</strong> — access QuickBooks anytime, on any device.</li>'
                    .'<li><strong>Backup</strong> — daily data backups to keep your data safe and secure.</li>'
                    .'</ul>',
                'sort_order' => 4,
                'is_featured_on_home' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}

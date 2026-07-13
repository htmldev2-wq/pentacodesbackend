<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Home hero banner
            'home_hero_line1' => 'Crafting',
            'home_hero_line2' => 'Digital Experience',
            'home_hero_line3' => 'to Help Brands Grow',

            // About blurb (shared wording between home + about page in the original site)
            'about_intro_text' => 'Pentacodes IT Solutions is an initiative set off with a team of passionate and young minds to deliver efficient IT solutions for your business firms.',
            'about_body_text' => "Being the best Digital Marketing Company in Dubai, UAE, we strive to conquer the cyber world for your business. Our focus lies on bringing the finest service at a fair cost and the utmost outcome. Do you know how it feels like when your web presence makes a difference in this tiny world? Have you ever experienced customer satisfaction to its fullest? Do you know that your business has the power to seize minds? Yes. EVERYTHING IS POSSIBLE with the right web presence. That's what Pentacodes IT solutions promise you.",
            'about_extra_paragraph' => 'The services from Pentacodes are brought to clients with passion and honesty. We let you and your business stand out by ensuring better engagement with customers, partners and employees.',
            'about_feature_1' => 'We provide the best web services',
            'about_feature_2' => 'Solution for small & large businesses',
            'trusted_by_count' => '4356',

            // Mission & vision (About page)
            'mission_tagline' => "Simple but the Best. That's our motto.",
            'mission_body' => "We at Pentacodes, aim at understanding the client requirements from the root, analyzing them, and providing them with the best IT solutions. We focus on delivering quality services at an affordable rate. We choose to amaze you by going beyond your expectations and wishes. Pentacodes's end goal is to become the best and leading IT solutions company in the UAE marketplace by offering creative and innovative services to our clients.",
            'vision_tagline' => 'Integrity, Trust, and Satisfaction.',
            'vision_body' => "We want our solutions to be unique, our clients to be happy and the trust in us never to be broken. Our vision is to keep these promises intact even when we become one of the topmost IT solutions firms in the world. We strongly believe that our success is our client's growth and helps them in achieving their goals. We want the world to know us as the most reliable, creative, trustworthy, and customer-friendly company in the world by providing our clients with the most efficient and quality services.",

            // Services section intro (home page)
            'services_section_intro' => "Pentacodes Is Powered By A Team Of Young Minds — \nWho Are Not Just Passionate But Also Top Skilled In All These Areas.",
            'services_section_body' => 'Pentacodes IT Solutions Aims To Provide Comprehensive IT Services To Customers Across UAE. We Take Up An Immense Variety Of Projects Including But Not Limited To Web Development, Digital Marketing, SEO, Mobile App Development, Web Hosting, And Ecommerce Solutions.',

            // Contact / footer CTA
            'contact_phone' => '+91 8848668892',
            'contact_toll_free' => '800 644 489',
            'whatsapp_number' => '918848668892',
            'footer_cta_person_name' => 'Muhammed Afsal',
            'footer_cta_person_role' => 'Senior Business Manager',
            'footer_cta_description' => 'Communicate with our experts to bring out better solution to your problem. lorem ipsum dolor sit amet, consectetur adipiscing elit. Arcu ut et, gravida eget quis dolor.',

            // Social links (placeholders in the original static site)
            'social_facebook_url' => '',
            'social_twitter_url' => '',
            'social_linkedin_url' => '',
            'social_instagram_url' => '',
            'social_pinterest_url' => '',
            'social_youtube_url' => '',

            // SEO defaults
            'meta_default_title' => 'Pentacodes — Crafting Digital Experience to Help Brands Grow',
            'meta_default_description' => 'Pentacodes IT Solutions delivers web design, digital marketing, graphic design and QuickBooks cloud hosting. Trusted by 4,300+ clients — get a free consultation.',

            // Default images (the bundled assets the site currently ships with) so the
            // admin image fields show the current image. Uploading replaces them; the
            // frontend falls back to these same assets if a field is cleared.
            'site_logo' => 'assets/icons/logo-full.svg',
            'site_favicon' => 'assets/icons/logo-mark.svg',
            'home_hero_image' => 'assets/images/banner-hero-full.jpg',
            'home_about_photo_1' => 'assets/images/about-photo1.png',
            'home_about_photo_2' => 'assets/images/about-photo2.png',
            'home_about_photo_tall' => 'assets/images/about-photo-tall.png',
            'about_page_photo_image' => 'assets/images/about2-photo.jpg',
            'about_page_thumb_image' => 'assets/images/about2-small.jpg',
            'footer_cta_photo' => 'assets/images/afsal.png',
            'contact_map_image' => 'assets/images/contact-map.png',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}

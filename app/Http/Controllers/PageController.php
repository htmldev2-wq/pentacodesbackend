<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $page = Page::forKey('home');

        return view('pages.home', [
            'page' => $page,
            'seo' => $page?->seo,
            'title' => SiteSetting::get('meta_default_title'),
        ]);
    }

    public function thankYou(): View
    {
        return view('pages.thank-you', [
            'title' => 'Thank You — Pentacodes IT Solutions',
        ]);
    }

    public function about(): View
    {
        $page = Page::forKey('about');

        return view('pages.about', [
            'page' => $page,
            'seo' => $page?->seo,
            'title' => 'About Us — Pentacodes IT Solutions',
        ]);
    }

    public function contact(): View
    {
        $page = Page::forKey('contact');

        return view('pages.contact', [
            'page' => $page,
            'seo' => $page?->seo,
            'title' => 'Contact Us — Pentacodes IT Solutions',
        ]);
    }

    public function servicesIndex(): View
    {
        $page = Page::forKey('services_index');

        return view('pages.services.index', [
            'page' => $page,
            'seo' => $page?->seo,
            'title' => 'Our Services — Pentacodes IT Solutions',
        ]);
    }

    public function servicesShow(Service $service): View
    {
        $service->loadMissing('seo');

        return view('pages.services.show', [
            'service' => $service,
            'seo' => $service->seo,
            'title' => ($service->detail_heading ?? $service->name).' — Pentacodes IT Solutions',
        ]);
    }
}

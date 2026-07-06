<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'title' => SiteSetting::get('meta_default_title'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'title' => 'About Us — Pentacodes IT Solutions',
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'title' => 'Contact Us — Pentacodes IT Solutions',
        ]);
    }

    public function servicesIndex(): View
    {
        return view('pages.services.index', [
            'title' => 'Our Services — Pentacodes IT Solutions',
        ]);
    }

    public function servicesShow(Service $service): View
    {
        return view('pages.services.show', [
            'service' => $service,
            'title' => ($service->detail_heading ?? $service->name).' — Pentacodes IT Solutions',
        ]);
    }
}

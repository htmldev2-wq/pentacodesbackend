@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/home.css') }}?v=1">
@endpush

@section('content')
@php
    $setting = fn (string $key, $default = null) => \App\Models\SiteSetting::get($key, $default);
    $homeServices = \App\Models\Service::where('is_featured_on_home', true)->orderBy('sort_order')->get();
    $stats = \App\Models\TeamStat::orderBy('sort_order')->get();
    $testimonials = \App\Models\Testimonial::where('is_published', true)->orderBy('sort_order')->get();
    $testimonialSlides = $testimonials->chunk(2);
    $posts = \App\Models\BlogPost::where('is_published', true)->latest('published_at')->take(4)->get();

    $serviceIcons = [
        'web-designing-development' => ['icon' => 'service-web.png', 'class' => 'web'],
        'graphic-designing' => ['icon' => 'service-graphic.png', 'class' => 'graphic'],
        'digital-marketing' => ['icon' => 'service-digital.png', 'class' => 'digital'],
        'quickbooks' => ['icon' => null, 'class' => 'qb'],
    ];
@endphp

  <!-- ================= BANNER ================= -->
  <section class="home-banner">
    <div class="banner-panel"></div>
    <div class="banner-content">
      <h1 class="banner-title">
        {{ $setting('home_hero_line1') }}<br>
        <strong>{{ $setting('home_hero_line2') }}</strong><br>
        {{ $setting('home_hero_line3') }}
      </h1>
      <div class="banner-btns">
        <a href="{{ route('contact') }}" class="btn btn--white">CONTACT US</a>
        <a href="{{ route('contact') }}" class="btn btn--green btn--wide">FREE CONSULTATION</a>
      </div>
    </div>

    <div class="banner-services">
      @foreach ($homeServices as $i => $service)
        @php $icon = $serviceIcons[$service->slug] ?? ['icon' => null, 'class' => 'web']; @endphp
        <a href="{{ $service->slug === 'quickbooks' ? route('services.show', $service->slug) : route('services.index') }}" class="bs-item bs-item--{{ $icon['class'] }}{{ $i === 0 ? ' is-highlight' : '' }}">
          <div class="bs-icon">
            <span class="bs-icon__circle"></span>
            @if ($icon['class'] === 'qb')
              <span class="bs-icon__qb"></span>
            @else
              <img src="{{ asset('assets/icons/'.$icon['icon']) }}" alt="">
            @endif
          </div>
          <p>{!! str_replace(' & ', ' &amp;<br>', e($service->name)) !!}</p>
          <span class="bs-item__enquire">
            <img src="{{ asset('assets/images/enquire-arrow.svg') }}" alt="">
            <span>Enquire Now</span>
          </span>
        </a>
      @endforeach
      <span class="bs-divider bs-divider--1"></span>
      <span class="bs-divider bs-divider--2"></span>
      <span class="bs-divider bs-divider--3"></span>
    </div>
  </section>

  <!-- ================= ABOUT ================= -->
  <section class="home-about">
    <div class="ha-photo1">
      <img class="ha-photo1__img" src="{{ asset('assets/images/about-photo1.png') }}" alt="Pentacodes office">
      <span class="ha-photo1__overlay"></span>
      <img class="ha-photo1__logo" src="{{ asset('assets/images/about-logo-overlay.svg') }}" alt="Pentacodes">
    </div>
    <img class="ha-photo2" src="{{ asset('assets/images/about-photo2.png') }}" alt="Pentacodes team at work">
    <img class="ha-photo-tall" src="{{ asset('assets/images/about-photo-tall.png') }}" alt="Developer coding">
    <div class="ha-trusted">
      <img class="ha-trusted__bg" src="{{ asset('assets/images/trustedby-bg.svg') }}" alt="">
      <img class="ha-trusted__pattern" src="{{ asset('assets/images/trustedby-pattern.png') }}" alt="">
      <span class="ha-trusted__circle"></span>
      <p class="ha-trusted__label">Trusted By</p>
      <p class="ha-trusted__count">{{ $setting('trusted_by_count') }}<span>+</span></p>
    </div>
    <div class="ha-content">
      <p class="section-kicker">Who We Are</p>
      <h2 class="section-title">ABOUT PENTACODES</h2>
      <p class="ha-intro">{{ $setting('about_intro_text') }}</p>
      <div class="ha-feature-slider">
        <div class="ha-feature-track">
          <div class="ha-feature ha-feature--1">
            <span class="ha-feature__circle"></span>
            <p>{{ $setting('about_feature_1') }}</p>
          </div>
          <div class="ha-feature ha-feature--2">
            <span class="ha-feature__circle"></span>
            <p>{{ $setting('about_feature_2') }}</p>
          </div>
        </div>
        <div class="ha-feature-dots" aria-label="About feature slider">
          <button class="ha-feature-dot is-active" type="button" aria-label="Show feature 1"></button>
          <button class="ha-feature-dot" type="button" aria-label="Show feature 2"></button>
        </div>
      </div>
      <p class="ha-body">{{ $setting('about_body_text') }}</p>
      <a href="{{ route('about') }}" class="btn btn--green ha-btn">KNOW MORE</a>
    </div>
  </section>

  <!-- ================= COMPANY STATS ================= -->
  <section class="home-company">
    <div class="hc-cards">
      @foreach ($stats as $stat)
        <div class="hc-card">
          <img class="hc-card__blob" src="{{ asset('assets/images/footer-card-blob.svg') }}" alt="">
          <div class="hc-card__icon">
            <span></span>
            @if ($stat->icon_path)
              <img src="{{ asset($stat->icon_path) }}" alt="">
            @endif
          </div>
          <div class="hc-card__text">
            <p class="hc-card__num">{{ $stat->value }}</p>
            <p class="hc-card__label">{{ $stat->label }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- ================= OUR SERVICES ================= -->
  <section class="home-services">
    <div class="hs-left">
      <p class="section-kicker">What We Do</p>
      <h2 class="section-title">OUR SERVICES</h2>
      <p class="hs-intro">{{ $setting('services_section_intro') }}</p>
      <p class="hs-body">{{ $setting('services_section_body') }}</p>
      <a href="{{ route('services.index') }}" class="btn btn--green hs-btn">KNOW MORE</a>
    </div>
    <div class="hs-cards">
      @for ($slide = 0; $slide < 2; $slide++)
        <div class="hs-slide{{ $slide === 0 ? ' is-active' : '' }}">
          <div class="hs-card hs-card--1">
            <img src="{{ asset('assets/icons/svc-graphic.png') }}" alt="">
            <p>Graphic Designing</p>
          </div>
          <div class="hs-card hs-card--2">
            <img src="{{ asset('assets/icons/svc-uiux.png') }}" alt="">
            <p>UI / UX Designing</p>
          </div>
          <div class="hs-card hs-card--3">
            <img src="{{ asset('assets/icons/svc-webdev.png') }}" alt="">
            <p>Web Development</p>
          </div>
          <div class="hs-card hs-card--4">
            <img src="{{ asset('assets/icons/svc-digital.png') }}" alt="">
            <p>Digital Marketing</p>
          </div>
        </div>
      @endfor
      <div class="hs-dots">
        <span class="dot dot--active"></span>
        <span class="dot"></span>
      </div>
    </div>
  </section>

  <!-- ================= TESTIMONIALS + NEWS ================= -->
  <section class="home-news">
    <div class="news-green"></div>
    <img class="news-deco" src="{{ asset('assets/images/testimonial-deco.svg') }}" alt="">
    <div class="news-strip"></div>

    <div class="tst-heading">
      <p class="section-kicker">Client&rsquo;s Voice</p>
      <h2 class="section-title section-title--white">TESTIMONIALS</h2>
    </div>

    <div class="tst-slider">
      @foreach ($testimonialSlides as $slideIndex => $pair)
        <div class="tst-slide{{ $slideIndex === 0 ? ' is-active' : '' }}">
          @foreach ($pair as $cardIndex => $testimonial)
            <div class="tst-card tst-card--{{ $cardIndex + 1 }}">
              <div class="tst-card__avatar">
                <img class="tst-card__quote" src="{{ asset('assets/icons/quote-badge.svg') }}" alt="">
              </div>
              <div class="tst-card__meta">
                <p class="tst-card__name">{{ $testimonial->name }}</p>
                <p class="tst-card__role">{{ $testimonial->role }}</p>
                <img class="tst-card__google" src="{{ asset('assets/icons/google.svg') }}" alt="Google">
                <img class="tst-card__stars" src="{{ asset('assets/icons/stars.svg') }}" alt="{{ $testimonial->rating }} stars">
              </div>
              <p class="tst-card__quote-text">{{ $testimonial->quote }}</p>
              @if ($cardIndex === 0)
                <span class="tst-card__bar"><span></span></span>
              @endif
            </div>
          @endforeach
        </div>
      @endforeach
    </div>

    <div class="tst-dots">
      @foreach ($testimonialSlides as $slideIndex => $pair)
        <span class="dot dot--white{{ $slideIndex === 0 ? ' dot--active' : '' }}"></span>
      @endforeach
    </div>

    <div class="news-heading">
      <p class="section-kicker">Our News</p>
      <h2 class="section-title section-title--white">LATEST NEWS</h2>
    </div>

    <div class="news-posts">
      @foreach ($posts as $post)
        <article class="post-card">
          @if ($post->image_path)
            <img class="post-card__img" src="{{ asset($post->image_path) }}" alt="">
          @endif
          <div class="post-card__date">{{ $post->published_at?->format('d.m.Y') }}</div>
          <span class="post-card__mins">{{ $post->read_minutes }} minutes</span>
          <p class="post-card__title">{{ $post->title }}</p>
          @if ($post->excerpt)
            <p class="post-card__desc">{{ $post->excerpt }}</p>
          @endif
          <div class="post-card__more">
            <span>Read More</span>
            <img src="{{ asset('assets/icons/arrow-right.svg') }}" alt="">
          </div>
        </article>
      @endforeach
    </div>
  </section>
@endsection

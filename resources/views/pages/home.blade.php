@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/home.css') }}?v=49">
@endpush

@section('content')
@php
    $setting = fn (string $key, $default = null) => \App\Models\SiteSetting::get($key, $default);
    $homeServices = \App\Models\Service::where('is_featured_on_home', true)->orderBy('sort_order')->get();
    $stats = \App\Models\TeamStat::where('is_active', true)->orderBy('sort_order')->get();
    $testimonials = \App\Models\Testimonial::where('is_published', true)->orderBy('sort_order')->get();
    $serviceCards = \App\Models\ServiceCard::where('is_active', true)->orderBy('sort_order')->get();
    $aboutFeatures = \App\Models\AboutFeature::where('is_active', true)->orderBy('sort_order')->get();

    $serviceIcons = [
        'web-designing-development' => ['icon' => 'service-web.png', 'class' => 'web'],
        'graphic-designing' => ['icon' => 'service-graphic.png', 'class' => 'graphic'],
        'digital-marketing' => ['icon' => 'service-digital.png', 'class' => 'digital'],
        'quickbooks' => ['icon' => null, 'class' => 'qb'],
    ];
@endphp

  <!-- ================= BANNER ================= -->
  <section class="home-banner">
    <div class="banner-panel" @if ($setting('home_hero_image')) style="background-image: url('{{ \App\Support\Media::url($setting('home_hero_image')) }}')" @endif></div>
    <div class="banner-content">
      @php
        $heroSliderOn = filter_var($setting('home_hero_slider_enabled'), FILTER_VALIDATE_BOOLEAN);
        $heroSlides = $heroSliderOn
            ? \App\Models\BannerSlide::where('is_active', true)->orderBy('sort_order')->get()
            : collect();
      @endphp
      @if ($heroSlides->count())
        <div class="banner-title-slider">
          @foreach ($heroSlides as $slide)
            <h1 class="banner-title">
              {{ $slide->line1 }}<br>
              <strong>{{ $slide->line2 }}</strong><br>
              {{ $slide->line3 }}
            </h1>
          @endforeach
        </div>
      @else
        <h1 class="banner-title">
          {{ $setting('home_hero_line1') }}<br>
          <strong>{{ $setting('home_hero_line2') }}</strong><br>
          {{ $setting('home_hero_line3') }}
        </h1>
      @endif
      <div class="banner-btns">
        <x-cta-button button-key="home_hero_contact_us" class="btn btn--white" />
        <x-cta-button button-key="home_hero_free_consultation" class="btn btn--green btn--wide" />
      </div>
    </div>

    @if ($homeServices->count())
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
    @endif
  </section>

  <!-- ================= ABOUT ================= -->
  <section class="home-about">
    <div class="ha-photo1">
      <img class="ha-photo1__img" src="{{ \App\Support\Media::url($setting('home_about_photo_1') ?: 'assets/images/about-photo1.png') }}" alt="Pentacodes office">
      <span class="ha-photo1__overlay"></span>
      <img class="ha-photo1__logo ha-photo1__logo--mark" src="{{ asset('assets/images/about-logo-mark.svg') }}?v=1" alt="">
      <img class="ha-photo1__logo ha-photo1__logo--text" src="{{ asset('assets/images/about-logo-wordmark.svg') }}?v=1" alt="Pentacodes">
    </div>
    <img class="ha-photo2" src="{{ \App\Support\Media::url($setting('home_about_photo_2') ?: 'assets/images/about-photo2.png') }}" alt="Pentacodes team at work">
    <img class="ha-photo-tall" src="{{ \App\Support\Media::url($setting('home_about_photo_tall') ?: 'assets/images/about-photo-tall.png') }}" alt="Developer coding">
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
      @if ($aboutFeatures->count())
      <div class="ha-feature-slider">
        <div class="ha-feature-track">
          @foreach ($aboutFeatures as $i => $feature)
            <div class="ha-feature ha-feature--{{ $i + 1 }}">
              <span class="ha-feature__circle"></span>
              <p>{{ $feature->text }}</p>
            </div>
          @endforeach
        </div>
        <div class="ha-feature-dots" aria-label="About feature slider">
          @foreach ($aboutFeatures as $i => $feature)
            <button class="ha-feature-dot{{ $i === 0 ? ' is-active' : '' }}" type="button" aria-label="Show feature {{ $i + 1 }}"></button>
          @endforeach
        </div>
      </div>
      @endif
      <p class="ha-body">{{ $setting('about_body_text') }}</p>
      <x-cta-button button-key="home_about_know_more" class="btn btn--green ha-btn" />
    </div>
  </section>

  <!-- ================= COMPANY STATS ================= -->
  @if ($stats->count())
  <section class="home-company">
    <div class="hc-cards">
      @foreach ($stats as $stat)
        <div class="hc-card">
          <img class="hc-card__blob" src="{{ asset('assets/images/footer-card-blob.svg') }}" alt="">
          <div class="hc-card__icon">
            <span></span>
            @if ($stat->icon_path)
              <img src="{{ \App\Support\Media::url($stat->icon_path) }}" alt="">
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
  @endif

  <!-- ================= OUR SERVICES ================= -->
  @if ($serviceCards->count())
  <section class="home-services">
    <div class="hs-left">
      <p class="section-kicker">What We Do</p>
      <h2 class="section-title">OUR SERVICES</h2>
      <p class="hs-intro">{!! nl2br(e($setting('services_section_intro'))) !!}</p>
      <p class="hs-body">{{ $setting('services_section_body') }}</p>
      <x-cta-button button-key="home_services_know_more" class="btn btn--green hs-btn" />
    </div>
    <div class="hs-cards">
      {{-- Cards are managed in the admin under Content Library → Our Services Cards.
           Desktop shows up to 4 per page in the 2x2 grid; the slider + pagination
           dots appear ONLY when there is more than one page (i.e. more than 4
           services). With 4 or fewer, the static 2x2 grid shows and no dots. --}}
      @php $cardPages = $serviceCards->chunk(4); @endphp
      @foreach ($cardPages as $pageIndex => $pageCards)
        <div class="hs-slide{{ $pageIndex === 0 ? ' is-active' : '' }}">
          @foreach ($pageCards as $card)
            <div class="hs-card hs-card--{{ $loop->iteration }}">
              <img src="{{ \App\Support\Media::url($card->image_path) }}" alt="{{ $card->title }}">
              <p>{{ $card->title }}</p>
            </div>
          @endforeach
        </div>
      @endforeach
      @if ($cardPages->count() > 1)
        <div class="hs-dots">
          @foreach ($cardPages as $pageIndex => $pageCards)
            <span class="dot{{ $pageIndex === 0 ? ' dot--active' : '' }}"></span>
          @endforeach
        </div>
      @endif
    </div>
  </section>
  @endif

  <!-- ================= TESTIMONIALS ================= -->
  @if ($testimonials->count())
  <section class="home-news">
    <div class="tst-panel">
      <div class="news-green"></div>
      <img class="news-deco" src="{{ asset('assets/images/testimonial-deco.svg') }}" alt="">
      <img class="news-deco news-deco--left" src="{{ asset('assets/images/testimonial-deco-left.svg') }}" alt="">

      <div class="tst-heading">
        <p class="section-kicker">Client&rsquo;s Voice</p>
        <h2 class="section-title section-title--white">TESTIMONIALS</h2>
      </div>

      @php $testimonialSlides = $testimonials->chunk(2); @endphp

      <div class="tst-slider">
        @foreach ($testimonialSlides as $slideIndex => $pair)
          <div class="tst-slide{{ $slideIndex === 0 ? ' is-active' : '' }}">
            @foreach ($pair as $testimonial)
              <div class="tst-card">
                <div class="tst-card__top">
                  <div class="tst-card__avatar">
                    <img class="tst-card__avatar-icon" src="{{ asset('assets/icons/testimonial-avatar.svg') }}" alt="">
                    @if ($testimonial->avatar_path)
                      <img class="tst-card__avatar-img" src="{{ \App\Support\Media::url($testimonial->avatar_path) }}" alt="{{ $testimonial->name }}">
                    @endif
                  </div>
                  <div class="tst-card__meta">
                    <p class="tst-card__name">{{ $testimonial->name }}</p>
                    <p class="tst-card__role">{{ $testimonial->role }}</p>
                    <img class="tst-card__google" src="{{ asset('assets/icons/google.svg') }}" alt="Google">
                    <img class="tst-card__stars" src="{{ asset('assets/icons/stars.svg') }}" alt="{{ $testimonial->rating }} stars">
                  </div>
                </div>
                <p class="tst-card__quote-text">{{ $testimonial->quote }}</p>
                <span class="tst-card__bar"><span></span></span>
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
    </div>

  </section>
  @endif
@endsection

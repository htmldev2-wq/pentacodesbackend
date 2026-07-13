@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/about.css') }}?v=8">
@endpush

@php
  $footerClass = 'ab-footer';
@endphp

@section('content')
@php
    $setting = fn (string $key, $default = null) => \App\Models\SiteSetting::get($key, $default);
    $stats = \App\Models\TeamStat::where('is_active', true)->orderBy('sort_order')->get();
@endphp

  <!-- ================= BANNER ================= -->
  <section class="inner-banner">
    <div class="inner-banner__band">
      <img src="{{ \App\Support\Media::url($page?->banner_image_path ?: 'assets/images/innerbanner-photo.png') }}" alt="">
      <h1 class="inner-banner__title">ABOUT US</h1>
    </div>
    <div class="inner-banner__crumb">
      <p><a href="{{ route('home') }}">Home</a>&nbsp;&nbsp;|&nbsp;&nbsp;<b>ABOUT US</b></p>
    </div>
  </section>

  <!-- ================= ABOUT ================= -->
  <section class="ab-about">
    <div class="ab-about__visual" aria-label="Pentacodes team">
      <img class="ab-about__deco" src="{{ asset('assets/images/about2-deco.svg') }}" alt="">
      <img class="ab-about__photo" src="{{ \App\Support\Media::url($setting('about_page_photo_image') ?: 'assets/images/about2-photo.jpg') }}" alt="Pentacodes team">
      <div class="ab-about__thumb">
        <img class="ab-about__thumb-img" src="{{ \App\Support\Media::url($setting('about_page_thumb_image') ?: 'assets/images/about2-small.jpg') }}" alt="Pentacodes developers at work">
        <span class="ab-about__thumb-tint"></span>
        <img class="ab-about__thumb-mark" src="{{ asset('assets/images/about-logo-mark.svg') }}" alt="">
        <img class="ab-about__thumb-wordmark" src="{{ asset('assets/images/about-logo-wordmark.svg') }}" alt="Pentacodes — We take you furthermore">
      </div>
    </div>
    <div class="ab-about__content">
      <p class="section-kicker">About Us</p>
      <h2 class="section-title ab-about__title">GET TO KNOW ABOUT<br>PENTACODES IT SOLUTIONS</h2>
      <p class="ab-about__intro">{{ $setting('about_intro_text') }}</p>
      <p class="ab-about__body">{{ $setting('about_body_text') }}<br><br>{{ $setting('about_extra_paragraph') }}</p>
      <x-cta-button button-key="about_read_more" class="ab-about__more" />
    </div>
  </section>

  <!-- ================= MISSION & VISION ================= -->
  <section class="ab-mission">
    <div class="ab-mission__panel"></div>
    <div class="ab-mission__col ab-mission__col--left">
      <div class="ab-mission__icon">
        <img src="{{ asset('assets/icons/goal.png') }}" alt="">
      </div>
      <div class="ab-mission__head">
        <p class="ab-mission__kicker">Pentacode&rsquo;s</p>
        <h2 class="ab-mission__title">MISSION</h2>
      </div>
      <p class="ab-mission__tagline">{{ $setting('mission_tagline') }}</p>
      <p class="ab-mission__body">{{ $setting('mission_body') }}</p>
    </div>
    <div class="ab-mission__col ab-mission__col--right">
      <div class="ab-mission__icon">
        <img src="{{ asset('assets/icons/goal.png') }}" alt="">
      </div>
      <div class="ab-mission__head">
        <p class="ab-mission__kicker">Pentacode&rsquo;s</p>
        <h2 class="ab-mission__title">VISION</h2>
      </div>
      <p class="ab-mission__tagline">{{ $setting('vision_tagline') }}</p>
      <p class="ab-mission__body">{{ $setting('vision_body') }}</p>
    </div>
  </section>

  <!-- ================= COMPANY STATS ================= -->
  @if ($stats->count())
  <section class="ab-company">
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

  <!-- ================= TEXTURE STRIP ================= -->
  <div class="texture-strip ab-strip"></div>
@endsection

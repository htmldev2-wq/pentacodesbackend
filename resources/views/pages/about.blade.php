@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/about.css') }}?v=1">
@endpush

@php
  $footerClass = 'ab-footer';
@endphp

@section('content')
@php
    $setting = fn (string $key, $default = null) => \App\Models\SiteSetting::get($key, $default);
    $stats = \App\Models\TeamStat::orderBy('sort_order')->get();
@endphp

  <!-- ================= BANNER ================= -->
  <section class="inner-banner">
    <div class="inner-banner__band">
      <img src="{{ asset('assets/images/innerbanner-photo.png') }}" alt="">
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
      <img class="ab-about__collage" src="{{ asset('assets/images/about2-collage.png') }}" alt="Pentacodes team">
    </div>
    <div class="ab-about__content">
      <p class="section-kicker">About Us</p>
      <h2 class="section-title ab-about__title">GET TO KNOW ABOUT<br>PENTACODES IT SOLUTIONS</h2>
      <p class="ab-about__intro">{{ $setting('about_intro_text') }}</p>
      <p class="ab-about__body">{{ $setting('about_body_text') }}<br><br>{{ $setting('about_extra_paragraph') }}</p>
      <a href="#" class="ab-about__more">Read More</a>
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
  <section class="ab-company">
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

  <!-- ================= TEXTURE STRIP ================= -->
  <div class="texture-strip ab-strip"></div>
@endsection

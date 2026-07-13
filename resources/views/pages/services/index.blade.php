@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/services.css') }}?v=4">
@endpush

@php
  $innerHeader = true;
  $footerClass = 'sv-footer';
@endphp

@section('content')
@php
    // The Figma services grid alternates the two card photos (graphic, digital,
    // web, quickbooks) so identical photos never sit side by side — a different
    // sequence than sort_order, which drives the home strip. Unknown slugs
    // (new CMS services) fall to the end in their sort_order.
    $gridOrder = ['graphic-designing' => 1, 'digital-marketing' => 2, 'web-designing-development' => 3, 'quickbooks' => 4];
    $services = \App\Models\Service::orderBy('sort_order')->get()
        ->sortBy(fn ($s) => $gridOrder[$s->slug] ?? 100 + $s->sort_order)->values();
    $badgeIcons = [
        'graphic-designing' => 'svc2-design.svg',
        'digital-marketing' => 'svc2-marketing.svg',
        'web-designing-development' => 'svc2-webdesign.svg',
    ];
@endphp

  <!-- ================= BANNER ================= -->
  <section class="inner-banner">
    <div class="inner-banner__band">
      <img src="{{ \App\Support\Media::url($page?->banner_image_path ?: 'assets/images/services-banner.jpg') }}" alt="">
      <h1 class="inner-banner__title">OUR SERVICES</h1>
    </div>
    <div class="inner-banner__crumb">
      <p><a href="{{ route('home') }}">Home</a>&nbsp;&nbsp;|&nbsp;&nbsp;<b>SERVICES</b></p>
    </div>
  </section>

  <!-- ================= SERVICE CARDS ================= -->
  @if ($services->count())
  <section class="sv-grid">
    @foreach ($services as $service)
      <article class="sv-card">
        <div class="sv-card__photo">
          @if ($service->photo_path)
            <img src="{{ \App\Support\Media::url($service->photo_path) }}" alt="{{ $service->name }}">
          @endif
        </div>
        <div class="sv-card__panel">
          <p class="sv-card__kicker">Our Services</p>
          <h2 class="sv-card__title">{{ $service->slug === 'quickbooks' ? $service->name : strtoupper($service->name) }}</h2>
          <p class="sv-card__desc">{{ $service->short_desc }}</p>
          <a href="{{ route('services.show', $service->slug) }}" class="sv-card__more">
            View Details
            <img src="{{ asset('assets/icons/arrow-up-line.svg') }}" alt="">
          </a>
          @if ($service->slug === 'quickbooks')
            <span class="sv-card__badge sv-card__badge--qb">
              <img class="sv-card__icon sv-card__icon--qb" src="{{ asset('assets/icons/service-quickbooks-mask.png') }}" alt="">
            </span>
          @else
            <span class="sv-card__badge">
              <img class="sv-card__circle" src="{{ asset('assets/icons/svc2-circle.svg') }}" alt="">
              <img class="sv-card__icon" src="{{ asset('assets/icons/'.($badgeIcons[$service->slug] ?? 'svc2-webdesign.svg')) }}" alt="">
            </span>
          @endif
        </div>
      </article>
    @endforeach
  </section>
  @endif
@endsection

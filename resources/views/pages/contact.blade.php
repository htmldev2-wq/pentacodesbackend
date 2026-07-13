@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/contact.css') }}?v=2">
@endpush

@php
  $footerClass = 'ct-footer';
  $contactEmail = \App\Models\SiteSetting::get('contact_email', 'sales@pentacodes.com');
  $mapImage = \App\Support\Media::url(\App\Models\SiteSetting::get('contact_map_image') ?: 'assets/images/contact-map.png');
@endphp

@section('content')

  <!-- ================= BANNER ================= -->
  <section class="inner-banner">
    <div class="inner-banner__band">
      <img src="{{ \App\Support\Media::url($page?->banner_image_path ?: 'assets/images/contact-banner.jpg') }}" alt="">
      <h1 class="inner-banner__title">CONTACT US</h1>
    </div>
    <div class="inner-banner__crumb">
      <p><a href="{{ route('home') }}">Home</a>&nbsp;&nbsp;|&nbsp;&nbsp;<b>CONTACT US</b></p>
    </div>
  </section>

  <!-- ================= CONTACT DETAILS ================= -->
  <section class="ct-details">
    <div class="ct-heading">
      <p class="section-kicker">Touch With Us</p>
      <h2 class="ct-heading__title">Let&rsquo;s Get Connect With Us</h2>
      <p class="ct-heading__sub">Let&rsquo;s Start New Project or work Together! Contact With us.</p>
      <p class="ct-heading__lorem">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
    </div>

    <div class="ct-card">
      <div class="ct-card__tabs">
        <span class="ct-card__tabs-half ct-card__tabs-half--india is-active" data-country-half="india"></span>
        <span class="ct-card__tabs-half ct-card__tabs-half--uae" data-country-half="uae"></span>
        <button class="ct-tab ct-tab--india is-active" data-country-tab="india">
          <img src="{{ asset('assets/icons/tab-flag-india.png') }}" alt="">
          <span>India</span>
        </button>
        <button class="ct-tab ct-tab--uae" data-country-tab="uae">
          <img src="{{ asset('assets/icons/tab-flag-uae.png') }}" alt="">
          <span>UAE</span>
        </button>
      </div>

      <div class="ct-panel is-active" data-country-panel="india">
        <div class="ct-info">
          <div class="ct-info__block">
            <span class="ct-info__tile">
              <img class="ct-info__pin" src="{{ asset('assets/icons/contact-pin.svg') }}" alt="">
            </span>
            <h3>Location</h3>
            <p>Pentacodes IT Solutions,<br>C9 Heavenly Plaza, Padamugal,<br>Kakkanad, Kochi - 682021.</p>
          </div>
          <div class="ct-info__block ct-info__block--contact">
            <img class="ct-info__icon" src="{{ asset('assets/icons/contact-phone.svg') }}" alt="">
            <h3>Contact</h3>
            <p>Mobile:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(+91) 8848668892, (+91) 8848668892<br>Email:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $contactEmail }}<br><span class="indent">info@pentacodes.com</span></p>
          </div>
          <div class="ct-info__block ct-info__block--hours">
            <img class="ct-info__icon" src="{{ asset('assets/icons/contact-hours.svg') }}" alt="">
            <h3>Working Hours</h3>
            <p>Monday - Saturday : 9.30 AM to 6:30 PM<br>Sunday: Closed</p>
          </div>
        </div>
        <a class="ct-map-link" href="https://maps.app.goo.gl/qbKPBRdaLevdpWjP6?g_st=ipc" target="_blank" rel="noopener noreferrer" aria-label="Open Pentacodes Kochi office in Google Maps">
          <img class="ct-map" src="{{ $mapImage }}" alt="Map — Pentacodes Kochi office">
        </a>
      </div>

      <div class="ct-panel" data-country-panel="uae">
        <div class="ct-info">
          <div class="ct-info__block">
            <span class="ct-info__tile">
              <img class="ct-info__pin" src="{{ asset('assets/icons/contact-pin.svg') }}" alt="">
            </span>
            <h3>Location</h3>
            <p>Office #816 - 8th Floor,<br>The Burlington Tower, Marasi Drive, Business Bay - Dubai, UAE.</p>
          </div>
          <div class="ct-info__block ct-info__block--contact">
            <img class="ct-info__icon" src="{{ asset('assets/icons/contact-phone.svg') }}" alt="">
            <h3>Contact</h3>
            <p>Mobile:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+971 50 753 4313, +971 42 699 453<br>Email:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $contactEmail }}<br><span class="indent">info@pentacodes.com</span></p>
          </div>
          <div class="ct-info__block ct-info__block--hours">
            <img class="ct-info__icon" src="{{ asset('assets/icons/contact-hours.svg') }}" alt="">
            <h3>Working Hours</h3>
            <p>Monday - Saturday : 9.30 AM to 6:30 PM<br>Sunday: Closed</p>
          </div>
        </div>
        <a class="ct-map-link" href="https://maps.app.goo.gl/Rq5UH6sQDAMaZx8F7?g_st=ipc" target="_blank" rel="noopener noreferrer" aria-label="Open Pentacodes Dubai office in Google Maps">
          <img class="ct-map" src="{{ $mapImage }}" alt="Map — Pentacodes Dubai office">
        </a>
      </div>
    </div>
  </section>
@endsection

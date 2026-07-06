@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/service-details.css') }}?v=1">
@endpush

@php
  $innerHeader = true;
  $footerClass = 'sd-footer';
@endphp

@section('content')
@php
    $allServices = \App\Models\Service::orderBy('sort_order')->get();
    $stats = \App\Models\TeamStat::orderBy('sort_order')->get();
    $serviceIcons = [
        'web-designing-development' => ['icon' => 'service-web.png', 'class' => 'web'],
        'graphic-designing' => ['icon' => 'service-graphic.png', 'class' => 'graphic'],
        'digital-marketing' => ['icon' => 'service-digital.png', 'class' => 'digital'],
        'quickbooks' => ['icon' => null, 'class' => 'qb'],
    ];
@endphp

  <!-- ================= BANNER ================= -->
  <section class="inner-banner sd-banner">
    <div class="inner-banner__band sd-banner__band">
      @if ($service->photo_path)
        <img src="{{ asset($service->photo_path) }}" alt="">
      @endif
      <h1 class="sd-banner__title">{!! nl2br(e(strtoupper($service->detail_heading ?? $service->name))) !!}</h1>
      <div class="sd-enquiry">
        <p class="sd-enquiry__label">Toll Free:</p>
        <p class="sd-enquiry__number">1 (844) 871 1393</p>
        <form class="sd-enquiry__form" data-lead-form data-form-id="sd-banner-enquiry" novalidate>
          <input class="f-name" type="text" name="name" placeholder="Your Name">
          <div class="f-phone">
            <div class="f-phone__select">
              <button type="button" class="f-phone__code" aria-haspopup="listbox" aria-expanded="false">
                <span class="f-phone__code-value">+971</span>
                <img src="{{ asset('assets/icons/arrow-up-line.svg') }}" alt="" class="f-phone__arrow">
              </button>
              <ul class="f-phone__list" role="listbox" hidden>
                <li role="option" data-code="+971" data-country="UAE" aria-selected="true">UAE +971</li>
                <li role="option" data-code="+91" data-country="India">India +91</li>
                <li role="option" data-code="+1" data-country="USA">USA +1</li>
                <li role="option" data-code="+1" data-country="Canada">Canada +1</li>
                <li role="option" data-code="+48" data-country="Poland">Poland +48</li>
              </ul>
            </div>
            <input type="tel" name="phone" placeholder="Phone / WhatsApp">
          </div>
          <input class="f-email" type="email" name="email" placeholder="Email">
          <input class="f-website" type="text" name="website" placeholder="Website">
          <input class="f-message" type="text" name="message" placeholder="Message">
          <input type="text" name="company" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
          <button type="submit">Send Message</button>
          <p class="form-feedback" role="status" aria-live="polite"></p>
        </form>
      </div>
    </div>
    <div class="inner-banner__crumb">
      <p><a href="{{ route('home') }}">Home</a>&nbsp;&nbsp;|&nbsp;&nbsp;<b><a href="{{ route('services.index') }}">SERVICES</a></b>&nbsp;&nbsp;|&nbsp;&nbsp;{{ strtoupper($service->name) }}</p>
    </div>
  </section>

  <!-- ================= SERVICE INTRO ================= -->
  <section class="sd-intro">
    <img class="sd-intro__deco" src="{{ asset('assets/images/sd-intro-deco.svg') }}" alt="">
    <div class="sd-intro__photo">
      @if ($service->photo_path)
        <img src="{{ asset($service->photo_path) }}" alt="{{ $service->name }}">
      @endif
    </div>
    <div class="sd-intro__content">
      <p class="section-kicker">Our Services</p>
      <h2 class="sd-intro__title">{{ strtoupper($service->name) }}</h2>
      <div class="sd-intro__body">{!! $service->detail_body !!}</div>
      <a href="tel:18448711393" class="sd-callbtn">
        <img src="{{ asset('assets/icons/sd-call.svg') }}" alt="">
        Call Us: 1 (844) 871 1393
      </a>
    </div>
  </section>

  <!-- ================= SERVICES BAR ================= -->
  <section class="sd-bar">
    @foreach ($allServices as $item)
      @php $icon = $serviceIcons[$item->slug] ?? ['icon' => null, 'class' => 'web']; @endphp
      <a href="{{ route('services.show', $item->slug) }}" class="bs-item bs-item--{{ $icon['class'] }}{{ $item->id === $service->id ? ' is-highlight' : '' }}">
        <div class="bs-icon">
          <span class="bs-icon__circle"></span>
          @if ($icon['class'] === 'qb')
            <span class="bs-icon__qb"></span>
          @else
            <img src="{{ asset('assets/icons/'.$icon['icon']) }}" alt="">
          @endif
        </div>
        <p>{!! str_replace(' & ', ' &amp;<br>', e($item->name)) !!}</p>
        <span class="bs-item__enquire">
          <img src="{{ asset('assets/images/enquire-arrow.svg') }}" alt="">
          <span>Enquire Now</span>
        </span>
      </a>
    @endforeach
    <span class="bs-divider sd-bar__div1"></span>
    <span class="bs-divider sd-bar__div2"></span>
    <span class="bs-divider sd-bar__div3"></span>
    <img class="sd-bar__arrow sd-bar__arrow--prev" src="{{ asset('assets/icons/sd-arrow-prev.svg') }}" alt="Previous">
    <img class="sd-bar__arrow sd-bar__arrow--next" src="{{ asset('assets/icons/sd-arrow-next.svg') }}" alt="Next">
  </section>

  <!-- ================= COMPANY STATS ================= -->
  <section class="sd-company">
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

  <!-- ================= ENQUIRE NOW ================= -->
  <section class="sd-enq">
    <h2 class="sd-enq__title">Enquire Now</h2>
    <form class="sd-enq__form" data-lead-form data-form-id="sd-enquire-now" novalidate>
      <div class="sd-enq__field sd-enq__field--name">
        <label>Full Name</label>
        <div class="sd-enq__input">
          <img src="{{ asset('assets/icons/enq-user.svg') }}" alt="">
          <input type="text" name="name" placeholder="Full Name">
        </div>
      </div>
      <div class="sd-enq__field sd-enq__field--email">
        <label>Email address</label>
        <div class="sd-enq__input">
          <img src="{{ asset('assets/icons/enq-email.svg') }}" alt="">
          <input type="email" name="email" placeholder="johndoe@gmail.com">
        </div>
      </div>
      <div class="sd-enq__field sd-enq__field--phone">
        <label>Phone number</label>
        <div class="sd-enq__input">
          <img src="{{ asset('assets/icons/enq-phone.svg') }}" alt="">
          <input type="tel" name="phone" placeholder="+1 000 000 00">
        </div>
      </div>
      <div class="sd-enq__field sd-enq__field--message">
        <label>Message</label>
        <div class="sd-enq__input">
          <img src="{{ asset('assets/icons/enq-msg.svg') }}" alt="">
          <input type="text" name="message" placeholder="Say something">
        </div>
      </div>
      <input type="text" name="company" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
      <button type="submit" class="sd-enq__submit">Submit</button>
      <p class="form-feedback" role="status" aria-live="polite"></p>
    </form>
  </section>
@endsection

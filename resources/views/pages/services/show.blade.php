@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/service-details.css') }}?v=20">
@endpush

@php
  $innerHeader = true;
  $footerClass = 'sd-footer';
@endphp

@section('content')
@php
    $allServices = \App\Models\Service::orderBy('sort_order')->get();
    $stats = \App\Models\TeamStat::where('is_active', true)->orderBy('sort_order')->get();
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
      <img src="{{ asset('assets/images/services-banner.jpg') }}" alt="">
      <h1 class="sd-banner__title">{!! nl2br(e($service->detail_heading ?? $service->name)) !!}</h1>
      <div class="sd-enquiry">
        <p class="sd-enquiry__label">Toll Free:</p>
        <p class="sd-enquiry__number">1 (844) 871 1393</p>
        <form class="sd-enquiry__form" data-lead-form data-form-id="sd-banner-enquiry" novalidate>
          <input class="f-name" type="text" name="name" placeholder="Your Name">
          <div class="f-phone">
            <input class="f-phone__input" type="tel" name="phone" placeholder="Phone / WhatsApp">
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
  @php
    // Figma's details page shows a service-specific intro illustration, distinct
    // from the photo used on the services-index card (photo_path).
    $introPhotos = ['quickbooks' => 'assets/images/sd-photo-quickbooks.png'];
    $introPhoto = $introPhotos[$service->slug] ?? $service->photo_path;
  @endphp
  <section class="sd-intro">
    <img class="sd-intro__deco" src="{{ asset('assets/images/sd-intro-deco.svg') }}" alt="">
    <div class="sd-intro__photo">
      @if ($introPhoto)
        <img src="{{ \App\Support\Media::url($introPhoto) }}" alt="{{ $service->name }}">
      @endif
      @if ($service->slug === 'quickbooks')
        <span class="sd-intro__badge">
          <img class="sd-intro__badge-circle" src="{{ asset('assets/icons/sd-qb-circle.svg') }}" alt="">
          <img class="sd-intro__badge-icon" src="{{ asset('assets/icons/sd-qb-icon.svg') }}" alt="">
        </span>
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

  @if ($service->slug === 'quickbooks')
  <!-- ================= CONSIDERATIONS BAND ================= -->
  <section class="sd-band">
    <h2 class="sd-band__title">What Are Some Considerations For<br>Cloud Hosting Providers?</h2>
    <p class="sd-band__body">You can independently switch between the services providers while choosing the&nbsp; Cloud Hosting packages. However, it is always advisable to go for an Intuit Authorized&nbsp; cloud hosting service provider.&nbsp; Here are some considerations for&nbsp; cloud hosting providers.&nbsp;</p>
    <span class="sd-pill sd-pill--1">Well-equipped IT infrastructure and data center practices&nbsp;</span>
    <span class="sd-pill sd-pill--2">Round-the-cloud customer assistance&nbsp;</span>
    <span class="sd-pill sd-pill--3">Supports all the QuickBooks versions&nbsp;</span>
    <span class="sd-pill sd-pill--4">99.99% Uptime guarantee</span>
    <div class="sd-band__panel">
      <img src="{{ asset('assets/images/sd-screenshot.png') }}" alt="QuickBooks dashboard">
    </div>
  </section>

  <div class="sd-callrow">
    <a href="tel:18448711393" class="sd-callbtn">
      <img src="{{ asset('assets/icons/sd-call.svg') }}" alt="">
      Call Us: 1 (844) 871 1393
    </a>
  </div>

  <!-- ================= FEATURES ================= -->
  <section class="sd-features">
    <h2 class="sd-features__title">Features of QuickBooks Hosting By Fast Cloud Global</h2>
    <img class="sd-features__deco" src="{{ asset('assets/images/sd-deco-right.svg') }}" alt="">
    <div class="sd-fcards">
    <div class="sd-fcard" style="left:10.625rem; top:21.375rem;">
      <img class="sd-fcard__pattern" src="{{ asset('assets/images/sd-card-pattern1.svg') }}" alt="">
      <span class="sd-fcard__icon">
        <img class="ic-circle" src="{{ asset('assets/icons/sd-ellipse.svg') }}" alt="">
        <img class="ic-glyph" src="{{ asset('assets/icons/sd-ic-time.svg') }}" alt="">
      </span>
      <h3>Save Time&nbsp;</h3>
      <p>With our QuickBooks Cloud Hosting services, you can access and update your accounting data anytime, anywhere&mdash;without visiting the office.</p>
    </div>
    <div class="sd-fcard" style="left:35.8125rem; top:21.375rem;">
      <img class="sd-fcard__pattern" src="{{ asset('assets/images/sd-card-pattern1.svg') }}" alt="">
      <span class="sd-fcard__icon"><img class="ic-full" src="{{ asset('assets/icons/sd-ic-security.svg') }}" alt=""></span>
      <h3>Security</h3>
      <p>Get secure QuickBooks Cloud Hosting with a dedicated virtual environment protected against malware, hackers, and viruses.</p>
    </div>
    <div class="sd-fcard" style="left:61rem; top:21.375rem;">
      <img class="sd-fcard__pattern" src="{{ asset('assets/images/sd-card-pattern1.svg') }}" alt="">
      <span class="sd-fcard__icon"><img class="ic-full" src="{{ asset('assets/icons/sd-ic-user.svg') }}" alt=""></span>
      <h3>Multiple User Access</h3>
      <p>QuickBooks Hosting by Fast Cloud Global lets you securely access your data and collaborate with colleagues from anywhere.</p>
    </div>
    <div class="sd-fcard" style="left:86.1875rem; top:21.375rem;">
      <img class="sd-fcard__pattern" src="{{ asset('assets/images/sd-card-pattern3.svg') }}" alt="">
      <span class="sd-fcard__icon"><img class="ic-full" src="{{ asset('assets/icons/sd-ic-cost.svg') }}" alt=""></span>
      <h3>Reduction In IT Cost</h3>
      <p class="sd-fcard__desc-alt">Our third-party QuickBooks Cloud Hosting services offer a budget-friendly alternative to expensive in-house servers.</p>
    </div>
    <div class="sd-fcard" style="left:10.625rem; top:49.625rem;">
      <img class="sd-fcard__pattern" src="{{ asset('assets/images/sd-card-pattern2.svg') }}" alt="">
      <span class="sd-fcard__icon"><img class="ic-full" src="{{ asset('assets/icons/sd-ic-24x7.svg') }}" alt=""></span>
      <h3>24X7 Expert Assistance</h3>
      <p>Our experts are available round the clock to assist you and value your time.</p>
    </div>
    <div class="sd-fcard" style="left:35.8125rem; top:49.625rem;">
      <img class="sd-fcard__pattern" src="{{ asset('assets/images/sd-card-pattern2.svg') }}" alt="">
      <span class="sd-fcard__icon">
        <img class="ic-circle" src="{{ asset('assets/icons/sd-ellipse.svg') }}" alt="">
        <img class="ic-glyph" src="{{ asset('assets/icons/sd-ic-device.svg') }}" alt="">
      </span>
      <h3>Multiple Device Access</h3>
      <p>Access QuickBooks anytime, on any device&mdash;laptop, tablet, or phone.</p>
    </div>
    <div class="sd-fcard" style="left:61rem; top:49.625rem;">
      <img class="sd-fcard__pattern" src="{{ asset('assets/images/sd-card-pattern2.svg') }}" alt="">
      <span class="sd-fcard__icon"><img class="ic-full" src="{{ asset('assets/icons/sd-ic-backup.svg') }}" alt=""></span>
      <h3>Backup</h3>
      <p>Fast Cloud Global&rsquo;s expert team performs daily data backups to keep your data safe and secure.</p>
    </div>
    </div>
    <div class="sd-features__callrow">
      <a href="tel:18448711393" class="sd-callbtn">
        <img src="{{ asset('assets/icons/sd-call.svg') }}" alt="">
        Call Us: 1 (844) 871 1393
      </a>
    </div>
  </section>
  @endif

  <!-- ================= SERVICES BAR ================= -->
  @if ($allServices->count())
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
  @endif

  <!-- ================= COMPANY STATS ================= -->
  @if ($stats->count())
  <section class="sd-company">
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

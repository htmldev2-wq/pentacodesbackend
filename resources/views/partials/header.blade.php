  <!-- ================= HEADER ================= -->
  <header class="site-header{{ $innerHeader ?? false ? ' site-header--inner' : '' }}">
    <div class="container">
      <a href="{{ route('home') }}" class="logo" aria-label="Pentacodes">
        <img class="logo__img" src="{{ \App\Support\Media::url(\App\Models\SiteSetting::get('site_logo') ?: 'assets/icons/logo-full.svg') }}" alt="Pentacodes — We take you furthermore">
      </a>
      <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <nav class="main-nav">
        <ul class="main-nav__list">
          <li class="main-nav__item main-nav__item--about">
            <a href="{{ route('about') }}"><img src="{{ asset('assets/icons/nav-about.svg') }}" alt="">About Us</a>
          </li>
          <li class="main-nav__item main-nav__item--services">
            <a href="{{ route('services.index') }}"><img src="{{ asset('assets/icons/nav-services.svg') }}" alt="">SERVICES</a>
          </li>
          <li class="main-nav__item main-nav__item--contact">
            <a href="{{ route('contact') }}"><img src="{{ asset('assets/icons/nav-contact.svg') }}" alt="">CONTACT US</a>
          </li>
        </ul>
        <x-cta-button button-key="header_get_a_quote" class="btn btn--white" />
      </nav>
    </div>
    <div class="nav-backdrop" aria-hidden="true"></div>
  </header>

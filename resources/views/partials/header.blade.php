  <!-- ================= HEADER ================= -->
  <header class="site-header{{ $innerHeader ?? false ? ' site-header--inner' : '' }}">
    <div class="container">
      <a href="{{ route('home') }}" class="logo" aria-label="Pentacodes">
        <img class="logo__mark" src="{{ asset('assets/icons/logo-mark.svg') }}" alt="">
        <img class="logo__text" src="{{ asset('assets/icons/logo-text.svg') }}" alt="Pentacodes">
        <img class="logo__tagline" src="{{ asset('assets/icons/logo-tagline.svg') }}" alt="We take you furthermore">
      </a>
      <button class="nav-toggle" aria-label="Toggle menu">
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
        <a href="{{ route('contact') }}" class="btn btn--white">GET A QUOTE</a>
      </nav>
    </div>
  </header>

@php
    $branches = \App\Models\Branch::orderBy('sort_order')->get();
    $setting = fn (string $key, $default = null) => \App\Models\SiteSetting::get($key, $default);
@endphp
  <!-- ================= FOOTER ================= -->
  <footer class="site-footer {{ $footerClass ?? 'site-footer--overlap' }}">
    <div class="footer-cta">
      <img class="footer-cta__blob" src="{{ asset('assets/images/footer-card-blob.svg') }}" alt="">
      <div class="footer-cta__inner">
        <div class="footer-cta__left">
          <p class="footer-cta__kicker">Contact</p>
          <p class="footer-cta__title">Lets&rsquo;s Talk</p>
          <form class="footer-form" data-lead-form data-form-id="footer-cta" novalidate>
            <input type="text" name="name" placeholder="Full Name*" required>
            <div class="footer-form__row">
              <input type="email" name="email" placeholder="Email*" required>
              <input type="tel" name="phone" placeholder="Phone No*" required>
            </div>
            <textarea name="message" rows="1" placeholder="Message"></textarea>
            <input type="text" name="company" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
            <button type="submit" class="btn btn--green">SUBMIT</button>
            <p class="form-feedback" role="status" aria-live="polite"></p>
          </form>
        </div>
        <div class="footer-cta__right">
          <div class="footer-cta__person">
            <img class="footer-cta__photo" src="{{ asset('assets/images/afsal.png') }}" alt="{{ $setting('footer_cta_person_name') }}">
            <div>
              <p class="footer-cta__name">{{ $setting('footer_cta_person_name') }}</p>
              <p class="footer-cta__role">{{ $setting('footer_cta_person_role') }}</p>
            </div>
          </div>
          <p class="footer-cta__desc">{{ $setting('footer_cta_description') }}</p>
          <a class="footer-cta__call" href="tel:{{ str_replace(' ', '', $setting('contact_phone', '')) }}">
            <p class="footer-cta__callnow">Call Now</p>
            <p class="footer-cta__phone">
              <img src="{{ asset('assets/icons/icon-callnow.svg') }}" alt="">
              {{ $setting('contact_phone') }}
            </p>
          </a>
        </div>
      </div>
    </div>

    <div class="footer-black">
      <div class="footer-ab-logo">
        <img src="{{ asset('assets/images/across-borders-logo.png') }}" alt="Across Borders — Beyond Expectations">
      </div>
      <hr class="footer-divider">
      <div class="footer-main">
        <h3 class="footer-main__heading">Our <b>Branches</b></h3>
        <div class="footer-branches">
          @foreach ($branches->chunk(3) as $row)
            <div class="footer-branches__row">
              @foreach ($row as $branch)
                <div class="footer-branch{{ $branch->country === 'Poland' ? ' footer-branch--poland' : '' }}">
                  <div class="footer-branch__head">
                    <img src="{{ $branch->flag_icon_path ? asset($branch->flag_icon_path) : '' }}" alt=""><span>{{ $branch->country }}</span>
                  </div>
                  <p class="footer-branch__addr">{{ $branch->company_line ? $branch->company_line."\n" : '' }}{{ $branch->address }}</p>
                </div>
              @endforeach
            </div>
          @endforeach
          <hr class="footer-branches__hr">
        </div>
        <aside class="footer-expert">
          <p class="footer-expert__title">Talk to our <b>expert today</b></p>
          <a href="tel:{{ str_replace(' ', '', $setting('contact_toll_free', '')) }}" class="footer-expert__btn footer-expert__btn--call">
            <img src="{{ asset('assets/icons/icon-call.svg') }}" alt="">
            <span class="label">Toll Free :&nbsp;</span>
            <span class="number">{{ $setting('contact_toll_free') }}</span>
          </a>
          <a href="https://wa.me/{{ $setting('whatsapp_number') }}" class="footer-expert__btn footer-expert__btn--wa">
            <img src="{{ asset('assets/icons/icon-whatsapp-round.svg') }}" alt="">
            Whatsapp Enquiry
          </a>
        </aside>
      </div>
      <hr class="footer-divider footer-divider--bottom">
      <div class="footer-social-row">
        <div class="footer-socials">
          <a href="{{ $setting('social_facebook_url') ?: '#' }}" aria-label="Facebook"><img src="{{ asset('assets/icons/icon-facebook.svg') }}" alt=""></a>
          <a href="{{ $setting('social_twitter_url') ?: '#' }}" aria-label="Twitter"><img src="{{ asset('assets/icons/icon-twitter.svg') }}" alt=""></a>
          <a href="{{ $setting('social_linkedin_url') ?: '#' }}" aria-label="LinkedIn"><img src="{{ asset('assets/icons/icon-linkedin.svg') }}" alt=""></a>
          <a href="{{ $setting('social_instagram_url') ?: '#' }}" aria-label="Instagram"><img src="{{ asset('assets/icons/icon-instagram.svg') }}" alt=""></a>
          <a href="{{ $setting('social_pinterest_url') ?: '#' }}" aria-label="Pinterest"><img src="{{ asset('assets/icons/icon-pinterest.svg') }}" alt=""></a>
          <a href="{{ $setting('social_youtube_url') ?: '#' }}" aria-label="YouTube"><img src="{{ asset('assets/icons/icon-youtube.svg') }}" alt=""></a>
        </div>
      </div>
    </div>
    <div class="footer-bottombar">
      <img src="{{ asset('assets/icons/mw-mini-logo.png') }}" alt="Mighty Warner">
      <span>Mighty Warner @ {{ date('Y') }}. All Rights Reserved.</span>
    </div>
  </footer>

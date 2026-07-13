  <!-- ================= SIDE FLOAT ================= -->
  @php
    $socialLinks = [
      ['key' => 'social_facebook_url',  'icon' => 'icon-facebook.svg',  'label' => 'Facebook'],
      ['key' => 'social_twitter_url',   'icon' => 'icon-twitter.svg',   'label' => 'Twitter'],
      ['key' => 'social_linkedin_url',  'icon' => 'icon-linkedin.svg',  'label' => 'LinkedIn'],
      ['key' => 'social_instagram_url', 'icon' => 'icon-instagram.svg', 'label' => 'Instagram'],
      ['key' => 'social_pinterest_url', 'icon' => 'icon-pinterest.svg', 'label' => 'Pinterest'],
      ['key' => 'social_youtube_url',   'icon' => 'icon-youtube.svg',   'label' => 'YouTube'],
    ];
    $floatShare = filter_var(\App\Models\SiteSetting::get('float_share_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
    $floatCall = filter_var(\App\Models\SiteSetting::get('float_call_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
    $floatWhatsapp = filter_var(\App\Models\SiteSetting::get('float_whatsapp_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
  @endphp
  @if ($floatShare || $floatCall || $floatWhatsapp)
  <div class="side-float">
    @if ($floatShare)
    <a href="#" class="side-float__btn side-float__btn--full" aria-label="Share" aria-expanded="false" aria-controls="side-share-menu">
      <img src="{{ asset('assets/icons/side-share.svg') }}" alt="">
    </a>
    @endif
    @if ($floatCall)
    <a href="tel:{{ str_replace(' ', '', \App\Models\SiteSetting::get('contact_phone', '+918848668892')) }}" class="side-float__btn side-float__btn--full" aria-label="Call">
      <img src="{{ asset('assets/icons/side-phone.svg') }}" alt="">
    </a>
    @endif
    @if ($floatWhatsapp)
    <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number', '918848668892') }}" class="side-float__btn side-float__btn--wa" aria-label="WhatsApp">
      <img src="{{ asset('assets/icons/side-whatsapp.svg') }}" alt="">
    </a>
    @endif

    @if ($floatShare)
    <div class="side-float__share-menu" id="side-share-menu" role="menu" aria-label="Social media">
      @foreach ($socialLinks as $social)
        <a href="{{ \App\Models\SiteSetting::get($social['key']) ?: '#' }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}">
          <img src="{{ asset('assets/icons/'.$social['icon']) }}" alt="{{ $social['label'] }}">
        </a>
      @endforeach
    </div>
    @endif
  </div>
  @endif

  <!-- ================= SIDE FLOAT ================= -->
  <div class="side-float">
    <a href="#" class="side-float__btn side-float__btn--full" aria-label="Share">
      <img src="{{ asset('assets/icons/side-share.svg') }}" alt="">
    </a>
    <a href="tel:{{ str_replace(' ', '', \App\Models\SiteSetting::get('contact_phone', '+918848668892')) }}" class="side-float__btn side-float__btn--full" aria-label="Call">
      <img src="{{ asset('assets/icons/side-phone.svg') }}" alt="">
    </a>
    <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number', '918848668892') }}" class="side-float__btn side-float__btn--wa" aria-label="WhatsApp">
      <img src="{{ asset('assets/icons/side-whatsapp.svg') }}" alt="">
    </a>
  </div>

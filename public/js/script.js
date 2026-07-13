/* Penta Tech — shared interactions
   1. Mobile hamburger menu
   2. Contact page India/UAE tabs
   3. Home testimonial slider: dots page through pairs (instant swap, no fade)
   4. Home "Our Services" card slider
   5. Dark services bar: hover highlight + prev/next navigation
      (used on both the Home banner and the Service Details bar)
   6. Testimonial quote text: scrollable overflow, synced to the bar thumb (both cards)
   7. Side floating "Share" button
   8. Lead-capture forms: submit via fetch to /api/leads (see server/)
   9. Phone country-code dropdown (Service Details enquiry banner)
*/
(function () {
  /* ---------- 1. hamburger → off-canvas drawer ---------- */
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.main-nav');
  var navBackdrop = document.querySelector('.nav-backdrop');
  if (toggle && nav) {
    function openMenu() {
      nav.classList.add('is-open');
      toggle.classList.add('is-active');
      if (navBackdrop) navBackdrop.classList.add('is-open');
      document.body.classList.add('nav-open');
      toggle.setAttribute('aria-expanded', 'true');
    }
    function closeMenu() {
      nav.classList.remove('is-open');
      toggle.classList.remove('is-active');
      if (navBackdrop) navBackdrop.classList.remove('is-open');
      document.body.classList.remove('nav-open');
      toggle.setAttribute('aria-expanded', 'false');
    }
    toggle.addEventListener('click', function () {
      if (nav.classList.contains('is-open')) closeMenu(); else openMenu();
    });
    if (navBackdrop) navBackdrop.addEventListener('click', closeMenu);
    nav.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', closeMenu);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeMenu();
    });
  }

  /* ---------- 2. contact country tabs ---------- */
  var tabs = document.querySelectorAll('[data-country-tab]');
  var panels = document.querySelectorAll('[data-country-panel]');
  var tabHalves = document.querySelectorAll('[data-country-half]');
  function setCountry(key) {
    tabs.forEach(function (t) { t.classList.toggle('is-active', t.getAttribute('data-country-tab') === key); });
    panels.forEach(function (p) {
      p.classList.toggle('is-active', p.getAttribute('data-country-panel') === key);
    });
    tabHalves.forEach(function (h) {
      h.classList.toggle('is-active', h.getAttribute('data-country-half') === key);
    });
  }
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      setCountry(tab.getAttribute('data-country-tab'));
    });
  });
  tabHalves.forEach(function (half) {
    half.addEventListener('click', function () {
      setCountry(half.getAttribute('data-country-half'));
    });
  });

  /* ---------- 3. home sliders ----------
     Desktop (>=1025px) keeps the original hand-built sliders untouched.
     Phones & tablets (<=1024px) use Slick. Crossing the breakpoint
     reloads so the right implementation initialises for the new width. */
  var sliderMq = window.matchMedia('(max-width: 1024px)');

  /* --- desktop: original testimonial / services / about-feature sliders --- */
  function initDesktopSliders() {
    /* testimonial slider (2 per slide, instant swap — no fade, so slides never overlap) */
    var tstSlider = document.querySelector('.tst-slider');
    var tstDotsWrap = document.querySelector('.tst-dots');
    if (tstSlider && tstDotsWrap) {
      var tstSlides = tstSlider.querySelectorAll('.tst-slide');
      var tstDots = tstDotsWrap.querySelectorAll('.dot');
      var tstIndex = 0;
      var tstTimer = setInterval(tstNext, 6000);

      function tstSetActive(i) {
        tstIndex = i;
        tstSlides.forEach(function (s, j) { s.classList.toggle('is-active', j === i); });
        tstDots.forEach(function (d, j) {
          d.classList.toggle('dot--active', j === i);
          d.classList.toggle('dot--white', j === i);
        });
      }
      function tstNext() { tstSetActive((tstIndex + 1) % tstSlides.length); }

      tstDots.forEach(function (d, i) {
        d.style.cursor = 'pointer';
        d.addEventListener('click', function () {
          clearInterval(tstTimer);
          tstSetActive(i);
          tstTimer = setInterval(tstNext, 6000);
        });
      });
    }

    /* Home "Our Services" card slider — one page = up to 4 cards in the 2x2 grid.
       The slider only runs when there is MORE than one page (i.e. more than 4
       services); with 4 or fewer there is a single static grid and no dots. */
    var hsCards = document.querySelector('.hs-cards');
    if (hsCards) {
      var hsSlides = hsCards.querySelectorAll('.hs-slide');
      var hsDots = hsCards.querySelectorAll('.hs-dots .dot');
      if (hsSlides.length > 1) {
        var hsIndex = 0;
        var hsSetActive = function (i) {
          hsIndex = i;
          hsSlides.forEach(function (slide, j) {
            slide.classList.toggle('is-active', j === i);
          });
          hsDots.forEach(function (d, j) {
            d.classList.toggle('dot--active', j === i);
          });
        };
        var hsNext = function () { hsSetActive((hsIndex + 1) % hsSlides.length); };
        var hsTimer = setInterval(hsNext, 5000);

        hsDots.forEach(function (d, i) {
          d.style.cursor = 'pointer';
          d.addEventListener('click', function () {
            clearInterval(hsTimer);
            hsSetActive(i);
            hsTimer = setInterval(hsNext, 5000);
          });
        });
      }
    }

    /* Home About feature slider */
    var haFeatureSlider = document.querySelector('.ha-feature-slider');
    if (haFeatureSlider) {
      var haFeatureTrack = haFeatureSlider.querySelector('.ha-feature-track');
      var haFeatureCards = haFeatureSlider.querySelectorAll('.ha-feature');
      var haFeatureDots = haFeatureSlider.querySelectorAll('.ha-feature-dot');

      function setFeatureDot(index) {
        haFeatureDots.forEach(function (dot, i) {
          dot.classList.toggle('is-active', i === index);
        });
      }

      haFeatureDots.forEach(function (dot, i) {
        dot.addEventListener('click', function () {
          if (!haFeatureTrack || !haFeatureCards[i]) return;
          haFeatureTrack.scrollTo({
            left: haFeatureCards[i].offsetLeft - haFeatureTrack.offsetLeft,
            behavior: 'smooth'
          });
          setFeatureDot(i);
        });
      });

      if (haFeatureTrack) {
        haFeatureTrack.addEventListener('scroll', function () {
          var nearestIndex = 0;
          var nearestDistance = Infinity;
          haFeatureCards.forEach(function (card, i) {
            var targetLeft = card.offsetLeft - haFeatureTrack.offsetLeft;
            var distance = Math.abs(haFeatureTrack.scrollLeft - targetLeft);
            if (distance < nearestDistance) {
              nearestDistance = distance;
              nearestIndex = i;
            }
          });
          setFeatureDot(nearestIndex);
        });
      }
    }
  }

  /* --- phones & tablets: Slick --- */
  function initMobileSliders() {
    var $ = window.jQuery;
    if (!($ && $.fn && $.fn.slick)) return;

    // Testimonials: each slide stays the original pair of cards (stacked via CSS).
    if ($('.tst-slider').children('.tst-slide').length) {
      $('.tst-slider').slick({
        slidesToShow: 1, slidesToScroll: 1, dots: true, arrows: false,
        infinite: true, autoplay: true, autoplaySpeed: 6000, speed: 500,
      });
    }

    // Our Services: flatten every page's cards into one list for the mobile carousel.
    var $hs = $('.hs-cards');
    var $hsSlides = $hs.children('.hs-slide');
    if ($hsSlides.length) {
      $hs.children('.hs-dots').remove();
      $hsSlides.children('.hs-card').appendTo($hs);
      $hsSlides.remove();
      $hs.slick({
        slidesToShow: 1, slidesToScroll: 1, dots: true, arrows: false,
        infinite: true, autoplay: true, autoplaySpeed: 5000, speed: 500,
      });
    }

    // About: the two feature cards become slides.
    var $track = $('.ha-feature-track');
    if ($track.children('.ha-feature').length) {
      $track.slick({
        slidesToShow: 1, slidesToScroll: 1, dots: true, arrows: false,
        infinite: true, autoplay: true, autoplaySpeed: 4500, speed: 500,
        appendDots: $('.ha-feature-slider'),
      });
    }

    // Company stats: the scroll-strip becomes an infinite, auto-looping carousel.
    // variableWidth keeps each card's exact CSS width (so the recent sizing fixes
    // — blob, counters — are untouched); it just loops the cards forever.
    var $hc = $('.hc-cards');
    if ($hc.children('.hc-card').length) {
      $hc.slick({
        variableWidth: true, slidesToShow: 1, slidesToScroll: 1,
        infinite: true, autoplay: true, autoplaySpeed: 3500, speed: 500,
        arrows: false, dots: false, swipeToSlide: true,
      });
    }

    // Home services strip: drop the desktop-only divider spans, then loop forever.
    var $bs = $('.banner-services');
    if ($bs.children('.bs-item').length) {
      $bs.children('.bs-divider').remove();
      $bs.slick({
        variableWidth: true, slidesToShow: 1, slidesToScroll: 1,
        infinite: true, autoplay: true, autoplaySpeed: 3000, speed: 500,
        arrows: false, dots: false, swipeToSlide: true,
      });
    }

    // Service-details bar: same treatment (also strip its desktop dividers + arrows).
    var $sd = $('.sd-bar');
    if ($sd.children('.bs-item').length) {
      $sd.children('.bs-divider, .sd-bar__arrow').remove();
      $sd.slick({
        variableWidth: true, slidesToShow: 1, slidesToScroll: 1,
        infinite: true, autoplay: true, autoplaySpeed: 3000, speed: 500,
        arrows: false, dots: false, swipeToSlide: true,
      });
    }

    // Slick caches each slide's width at init. If it initialises before the grid,
    // fonts or images finish settling, that width can be stale — the slide then
    // renders shifted, clipping its leading circle/text at the left. Re-measure
    // once the page has fully loaded so every slide snaps back into alignment.
    $(window).on('load.pentaSliders', function () {
      ['.tst-slider', '.hs-cards', '.ha-feature-track', '.hc-cards', '.banner-services', '.sd-bar'].forEach(function (sel) {
        var $s = $(sel);
        if ($s.hasClass('slick-initialized')) $s.slick('setPosition');
      });
    });
  }

  if (sliderMq.matches) { initMobileSliders(); } else { initDesktopSliders(); }
  var onSliderMqChange = function () { window.location.reload(); };
  if (sliderMq.addEventListener) { sliderMq.addEventListener('change', onSliderMqChange); }
  else if (sliderMq.addListener) { sliderMq.addListener(onSliderMqChange); }

  /* ---------- Home hero headline slider ----------
     Rendered only when enabled in the admin. The slides are stacked in one CSS
     grid cell (see .banner-title-slider), so we just cross-fade between them on a
     timer — infinite loop, every breakpoint, no layout shift. */
  (function () {
    var heroSlider = document.querySelector('.banner-title-slider');
    if (!heroSlider) return;
    var heroSlides = heroSlider.querySelectorAll('.banner-title');
    if (!heroSlides.length) return;
    heroSlides[0].classList.add('is-active');
    if (heroSlides.length < 2) return;   // one slide → just static
    var heroIdx = 0;
    setInterval(function () {
      heroSlides[heroIdx].classList.remove('is-active');
      heroIdx = (heroIdx + 1) % heroSlides.length;
      heroSlides[heroIdx].classList.add('is-active');
    }, 4000);
  })();

  /* ---------- 4c. Company stat counters: count up when scrolled into view ---------- */
  var hcNums = document.querySelectorAll('.hc-card__num');
  if (hcNums.length) {
    var runCount = function (el) {
      var text = el.getAttribute('data-count-target') || el.textContent.trim();
      el.setAttribute('data-count-target', text);
      var m = text.match(/^(\d+(?:\.\d+)?)(.*)$/);   // leading number + suffix (e.g. "1K+")
      if (!m) return;
      var target = parseFloat(m[1]);
      var decimals = (m[1].split('.')[1] || '').length;
      var suffix = m[2] || '';
      // count DOWN from a higher start to the target (bigger span = smoother tick:
      // 1→ from 20, 6→ from 26, 10→ from 30)
      var startOverrides = { '1': 20, '6': 26, '10': 30 };
      var from = startOverrides[m[1]] !== undefined ? startOverrides[m[1]] : target + 20;
      var duration = 1600, startTs = null;
      el.textContent = from.toFixed(decimals) + suffix;
      function frame(ts) {
        if (startTs === null) startTs = ts;
        var p = Math.min((ts - startTs) / duration, 1);
        var eased = 1 - Math.pow(1 - p, 3);           // easeOutCubic
        if (p < 1) {
          el.textContent = (from + (target - from) * eased).toFixed(decimals) + suffix;
          requestAnimationFrame(frame);
        } else {
          el.textContent = m[1] + suffix;             // land on the exact original value
        }
      }
      requestAnimationFrame(frame);
    };
    if ('IntersectionObserver' in window) {
      var hcObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            runCount(entry.target);
            hcObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.4 });
      hcNums.forEach(function (el) { hcObserver.observe(el); });
    } else {
      hcNums.forEach(runCount);
    }
  }

  /* ---------- 5. dark services bar: hover highlight + prev/next navigation ---------- */
  function initServiceBar(barSelector) {
    var bar = document.querySelector(barSelector);
    if (!bar) return;
    var items = Array.prototype.slice.call(bar.querySelectorAll('.bs-item'));
    if (!items.length) return;

    var current = items.findIndex(function (it) { return it.classList.contains('is-highlight'); });
    if (current < 0) current = 0;

    function show(index) {
      current = (index + items.length) % items.length;
      items.forEach(function (it, i) { it.classList.toggle('is-highlight', i === current); });
    }

    items.forEach(function (it, i) {
      it.addEventListener('mouseenter', function () {
        items.forEach(function (other, j) { other.classList.toggle('is-highlight', j === i); });
      });
    });
    /* leaving the bar settles back on whichever item prev/next last selected */
    bar.addEventListener('mouseleave', function () { show(current); });

    var prevBtn = bar.querySelector('.sd-bar__arrow--prev');
    var nextBtn = bar.querySelector('.sd-bar__arrow--next');
    if (prevBtn) prevBtn.addEventListener('click', function () { show(current - 1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { show(current + 1); });
  }
  initServiceBar('.banner-services');
  initServiceBar('.sd-bar');

  /* ---------- 6. testimonial quote text scroll (drives the decorative bar) ---------- */
  document.querySelectorAll('.tst-card__bar').forEach(function (bar) {
    var card = bar.closest('.tst-card');
    var text = card && card.querySelector('.tst-card__quote-text');
    var thumb = bar.querySelector('span');
    if (!text || !thumb) return;

    function syncThumb() {
      var scrollable = text.scrollHeight - text.clientHeight;
      if (scrollable <= 1) return;   /* content fits — leave the default resting position */
      var maxTravel = bar.clientHeight - thumb.offsetHeight;
      var progress = text.scrollTop / scrollable;
      thumb.style.bottom = 'auto';
      thumb.style.top = (maxTravel * progress) + 'px';
    }

    text.addEventListener('scroll', syncThumb);
    window.addEventListener('resize', syncThumb);
    syncThumb();
  });

  /* ---------- 7. side-float share button: toggle the social-icon flyout ---------- */
  var shareBtn = document.querySelector('.side-float__btn[aria-label="Share"]');
  var sideFloat = document.querySelector('.side-float');
  if (shareBtn && sideFloat) {
    var closeShare = function () {
      sideFloat.classList.remove('is-share-open');
      shareBtn.setAttribute('aria-expanded', 'false');
    };
    shareBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var open = sideFloat.classList.toggle('is-share-open');
      shareBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    // close when clicking anywhere outside the widget, or on Escape
    document.addEventListener('click', function (e) {
      if (!sideFloat.contains(e.target)) closeShare();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeShare();
    });
  }

  /* ---------- 8. lead-capture forms ---------- */
  document.querySelectorAll('[data-lead-form]').forEach(function (form) {
    var feedback = form.querySelector('.form-feedback');
    var submitBtn = form.querySelector('button[type="submit"]');

    /* Field constraints (shared by every lead form):
       - Name: letters & spaces only, max 500
       - Email: valid email, max 255 (any valid domain accepted)
       - Phone: digits and a single leading +, max 15
       - Message: max 1000 */
    var nameField = form.querySelector('[name="name"]');
    var phoneField = form.querySelector('[name="phone"]');
    var emailField = form.querySelector('[name="email"]');
    var messageField = form.querySelector('[name="message"]');

    if (nameField) {
      nameField.setAttribute('maxlength', '500');
      nameField.addEventListener('input', function () {
        var cleaned = this.value.replace(/[^\p{L}\s]/gu, '');
        if (cleaned !== this.value) this.value = cleaned;
      });
    }
    if (phoneField) {
      phoneField.setAttribute('maxlength', '15');
      phoneField.setAttribute('inputmode', 'tel');
      phoneField.addEventListener('input', function () {
        var cleaned = this.value.replace(/[^\d+]/g, '');   // digits and +
        cleaned = cleaned.replace(/(?!^)\+/g, '');          // only a leading +
        if (cleaned !== this.value) this.value = cleaned;
      });
    }
    if (emailField) { emailField.setAttribute('maxlength', '255'); }
    if (messageField) { messageField.setAttribute('maxlength', '1000'); }

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var data = Object.fromEntries(new FormData(form).entries());
      data.formId = form.dataset.formId || '';
      data.sourcePage = window.location.href; // full page link, sent silently — not shown in the form UI

      // Prefix the dial code. Prefer the intl-tel-input widget when present,
      // otherwise fall back to the legacy custom code dropdown.
      var itiInput = form.querySelector('.f-phone__input');
      if (itiInput && itiInput._iti && data.phone) {
        var cd = itiInput._iti.getSelectedCountryData();
        if (cd && cd.dialCode) { data.phone = '+' + cd.dialCode + ' ' + data.phone; }
      } else {
        var codeEl = form.querySelector('.f-phone__code-value');
        if (codeEl && data.phone) { data.phone = codeEl.textContent.trim() + ' ' + data.phone; }
      }

      if (submitBtn) submitBtn.disabled = true;
      if (feedback) { feedback.textContent = 'Sending…'; feedback.removeAttribute('data-state'); }

      var apiBase = window.PENTACODES_API_BASE || '';
      fetch(apiBase + '/api/leads', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data),
      })
        .then(function (res) { return res.json().then(function (body) { return { ok: res.ok, body: body }; }); })
        .then(function (result) {
          if (result.ok && result.body.ok) {
            if (feedback) { feedback.textContent = 'Thanks! Redirecting…'; feedback.setAttribute('data-state', 'success'); }
            form.reset();
            // Send the visitor to the Thank You page after a successful submission.
            window.location.href = '/thank-you';
            return;
          } else {
            if (feedback) { feedback.textContent = (result.body && result.body.error) || 'Something went wrong. Please try again.'; feedback.setAttribute('data-state', 'error'); }
          }
        })
        .catch(function () {
          if (feedback) { feedback.textContent = 'Could not reach the server. Please try again in a moment.'; feedback.setAttribute('data-state', 'error'); }
        })
        .finally(function () {
          if (submitBtn) submitBtn.disabled = false;
        });
    });
  });

  /* ---------- 9. phone country selector (intl-tel-input, with flags) ---------- */
  document.querySelectorAll('.f-phone__input').forEach(function (input) {
    if (!window.intlTelInput) return;
    var iti = window.intlTelInput(input, {
      initialCountry: 'ae',
      separateDialCode: true,
      countryOrder: ['ae', 'in', 'us', 'ca', 'gb'],
    });
    input._iti = iti;
  });
})();

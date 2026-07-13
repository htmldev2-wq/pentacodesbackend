<!DOCTYPE html>
<html lang="en">
<head>
  @php
    $seoTitle = $seo->meta_title ?? $title ?? \App\Models\SiteSetting::get('meta_default_title');
    $seoDescription = $seo->meta_description ?? $metaDescription ?? \App\Models\SiteSetting::get('meta_default_description');
    $seoKeywords = $seo->meta_keywords ?? null;
    $ogTitle = $seo->og_title ?? $seoTitle;
    $ogDescription = $seo->og_description ?? $seoDescription;
    $ogKeywords = $seo->og_keywords ?? $seoKeywords;
    $ogImage = $seo->og_image ?? null;
    $canonicalUrl = $seo->canonical_url ?? url()->current();
    $robotsIndex = $seo->robots_index ?? true;
    $robotsFollow = $seo->robots_follow ?? true;
    $schemaJsonLd = $seo->schema_jsonld ?? null;
  @endphp
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $seoTitle }}</title>
  <meta name="description" content="{{ $seoDescription }}">
  @if ($seoKeywords)
    <meta name="keywords" content="{{ $seoKeywords }}">
  @endif
  <meta name="robots" content="{{ $robotsIndex ? 'index' : 'noindex' }}, {{ $robotsFollow ? 'follow' : 'nofollow' }}">
  <link rel="canonical" href="{{ $canonicalUrl }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Pentacodes IT Solutions">
  <meta property="og:title" content="{{ $ogTitle }}">
  <meta property="og:description" content="{{ $ogDescription }}">
  @if ($ogKeywords)
    <meta property="og:keywords" content="{{ $ogKeywords }}">
  @endif
  @if ($ogImage)
    <meta property="og:image" content="{{ url(\App\Support\Media::url($ogImage)) }}">
  @endif
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta name="twitter:card" content="summary_large_image">
  @if ($schemaJsonLd)
    <script type="application/ld+json">{!! $schemaJsonLd !!}</script>
  @endif
  @php $siteFavicon = \App\Models\SiteSetting::get('site_favicon'); @endphp
  @if ($siteFavicon)
    <link rel="icon" href="{{ \App\Support\Media::url($siteFavicon) }}">
  @else
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/logo-mark.svg') }}">
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Noto+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25/build/css/intlTelInput.css">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}?v=23">
  @stack('styles')
</head>
<body>

  @include('partials.header', ['innerHeader' => $innerHeader ?? false])

  @include('partials.side-float')

  @yield('content')

  @include('partials.footer', ['footerClass' => $footerClass ?? null, 'hideFooterCta' => $hideFooterCta ?? false])

  <script>window.PENTACODES_API_BASE = @js(url('/'));</script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25/build/js/intlTelInput.min.js"></script>
  <script src="{{ asset('js/script.js') }}?v=18"></script>
</body>
</html>

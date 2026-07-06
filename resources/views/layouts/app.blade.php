<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? \App\Models\SiteSetting::get('meta_default_title') }}</title>
  <meta name="description" content="{{ $metaDescription ?? \App\Models\SiteSetting::get('meta_default_description') }}">
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Pentacodes IT Solutions">
  <meta property="og:title" content="{{ $title ?? \App\Models\SiteSetting::get('meta_default_title') }}">
  <meta property="og:description" content="{{ $metaDescription ?? \App\Models\SiteSetting::get('meta_default_description') }}">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/icons/logo-mark.svg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Noto+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}?v=1">
  @stack('styles')
</head>
<body>

  @include('partials.header', ['innerHeader' => $innerHeader ?? false])

  @include('partials.side-float')

  @yield('content')

  @include('partials.footer', ['footerClass' => $footerClass ?? null])

  <script src="{{ asset('js/script.js') }}?v=1"></script>
</body>
</html>

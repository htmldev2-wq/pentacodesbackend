@props(['buttonKey'])
@php
    $ctaButton = \App\Models\CtaButton::get($buttonKey);
@endphp
@if ($ctaButton && $ctaButton->is_active)
    <a href="{{ $ctaButton->url }}"
       {{ $attributes }}
       @if ($ctaButton->open_new_tab) target="_blank" rel="noopener" @endif
    >{{ $ctaButton->text }}</a>
@endif

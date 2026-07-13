@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/thank-you.css') }}?v=2">
@endpush

@php
  $innerHeader = true;
  $hideFooterCta = true;
@endphp

@section('content')
  <section class="thankyou">
    <div class="thankyou__inner">
      <span class="thankyou__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M20 6 9 17l-5-5" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </span>
      <p class="thankyou__kicker">Message Received</p>
      <h1 class="thankyou__title">Thank&nbsp;You!</h1>
      <p class="thankyou__text">
        Your enquiry has been submitted successfully. Our team will review your
        message and get back to you shortly. We appreciate you reaching out to
        Pentacodes IT Solutions.
      </p>
      <div class="thankyou__actions">
        <a href="{{ route('home') }}" class="btn btn--green thankyou__btn">BACK TO HOME</a>
        <a href="{{ route('services.index') }}" class="btn btn--white thankyou__btn">OUR SERVICES</a>
      </div>
    </div>
  </section>
@endsection

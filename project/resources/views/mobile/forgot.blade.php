@extends('layouts.mobile')

@section('title', __('Forgot Password'))

@section('contents')
<div class="container custom-container lead-news-container">
  <div class="row custom-row">
    <div class="col-12 custom-padding">
      <div class="mobile-details" style="padding:15px 0;">
        <div class="text-center mb-3">
          <a href="{{ front_route('frontend.index') }}">
            <img src="{{ asset('assets/images/logo/'.$gs->logo) }}" alt="{{ $gs->title }}" style="max-height:60px;">
          </a>
        </div>
        <h1 style="font-size:22px;text-align:center;">{{ __('Forgot Password') }}</h1>
        <p class="text-center text-muted mb-3" style="font-size:14px;">{{ __('Enter your email address and we’ll send you a reset link.') }}</p>
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @include('includes.validation.form_validation')
        <form id="forgotform" action="{{ route('front.forgot.submit') }}" method="POST">
          @csrf
          <div class="form-group mb-3">
            <input type="email" name="email" class="form-control" placeholder="{{ __('Email Address') }}" required>
          </div>
          <button type="submit" class="more-news btn w-100">{{ __('Send Reset Link') }}</button>
          <div class="text-center mt-3">
            <a href="{{ front_route('front.LogReg') }}" style="color:var(--site-theme-color,#009135);"><i class="fa fa-arrow-left"></i> {{ __('Back to Login') }}</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

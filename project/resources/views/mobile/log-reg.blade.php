@extends('layouts.mobile')

@section('title', __('লগইন'))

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
        <h1 style="font-size:22px;text-align:center;margin-bottom:15px;">{{ __('Sign Into Your Account') }}</h1>
        @include('includes.validation.form_validation')
        <form class="mloginform" action="{{ route('front.login') }}" method="POST">
          @csrf
          <div class="form-group mb-3">
            <input name="email" type="email" class="form-control" id="userLoginEmail" placeholder="{{ __('Type Email Address') }}" required>
          </div>
          <div class="form-group mb-3">
            <input name="password" type="password" class="form-control" id="userLoginPassword" placeholder="{{ __('Type Password') }}" required>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3" style="font-size:14px;">
            <label><input type="checkbox" name="remember"> {{ __('Remember Password') }}</label>
            <a href="{{ front_route('front.forgot') }}" style="color:var(--site-theme-color,#009135);">{{ __('Forgot your password?') }}</a>
          </div>
          <input class="mauthdata" type="hidden" value="Authenticating...">
          <button type="submit" class="more-news btn w-100">{{ __('Login') }}</button>
          @if(\App\Support\DemoMode::enabled())
          <div class="mt-3 pt-3" style="border-top:1px solid #e5e7eb;">
            <div style="font-size:13px;font-weight:600;margin-bottom:8px;">ডেমো একাউন্ট</div>
            <button type="button" class="more-news btn w-100" id="demoUserUseBtn">Use Demo</button>
          </div>
          @endif
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/front/js/login.js') }}"></script>
@if(\App\Support\DemoMode::enabled())
<script>
document.getElementById('demoUserUseBtn')?.addEventListener('click', function () {
  document.getElementById('userLoginEmail').value = @json(\App\Support\DemoMode::userEmail());
  document.getElementById('userLoginPassword').value = @json(\App\Support\DemoMode::userPassword());
});
</script>
@endif
@endpush

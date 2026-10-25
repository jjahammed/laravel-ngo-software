@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
@include('admin.socialsettings.partials.social-settings-pro-styles')
@endsection

@section('content')
@php
    $fbRedirect = url('/auth/facebook/callback');
    $fbRedirect = preg_replace('/^http:/i', 'https:', $fbRedirect);
@endphp

<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">Facebook Login</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="javascript:;">সোশ্যাল সেটিংস</a></li>
                    <li><a href="{{ route('social.settings.facebook') }}">Facebook Login</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--social-fb">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fab fa-facebook-f"></i></div>
            <div class="gs-hero__text">
                <h1>Facebook Login সেটিংস</h1>
                <p>Facebook OAuth দিয়ে ইউজার লগইন চালু করতে App ID ও App Secret সেট করুন।</p>
            </div>
        </div>
    </div>

    <div class="gocover" style=""></div>

    <div class="gs-wrap">
        <form id="geniusform" action="{{ route('social.settings.update') }}" method="POST">
            @csrf

            <div class="gs-card">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--blue"><i class="fab fa-facebook-f"></i></div>
                        <div>
                            <h3 class="gs-card__title">Facebook App Credentials</h3>
                            <p class="gs-card__desc">developers.facebook.com থেকে App ID ও Secret নিন</p>
                        </div>
                    </div>
                </div>

                <div class="gs-card__body">
                    <div class="gs-field">
                        <label>App ID *</label>
                        <input type="text" name="fclient_id" value="{{ $data->fclient_id }}" placeholder="Facebook App ID" required>
                        <small>Meta for Developers → My Apps → Settings → Basic</small>
                    </div>

                    <div class="gs-field">
                        <label>App Secret *</label>
                        <input type="password" name="fclient_secret" value="{{ $data->fclient_secret }}" placeholder="••••••••" required>
                    </div>

                    <div class="gs-field">
                        <label>Website URL</label>
                        <input type="text" class="ss-readonly" value="{{ url('/') }}" readonly>
                    </div>

                    <div class="gs-field">
                        <label>Valid OAuth Redirect URI</label>
                        <div class="ss-copy-row">
                            <input type="text" class="ss-readonly" id="fRedirect" name="fredirect" value="{{ $fbRedirect }}" readonly>
                            <button type="button" class="ss-copy-btn" data-copy="fRedirect">কপি</button>
                        </div>
                        <small>Facebook App → Facebook Login → Settings → Valid OAuth Redirect URIs</small>
                    </div>

                    <div class="gs-alert">
                        <strong>গাইড:</strong> Facebook Developer Console-এ Valid OAuth Redirect URIs-এ উপরের URL যোগ করুন।
                    </div>
                </div>
            </div>

            <div class="gs-foot">
                <button type="submit" class="gs-save gs-save--fb addProductSubmit-btn">
                    <i class="fas fa-save"></i> সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.querySelectorAll('.ss-copy-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var el = document.getElementById(btn.getAttribute('data-copy'));
        if (!el) return;
        el.select();
        document.execCommand('copy');
        btn.textContent = 'কপি হয়েছে!';
        setTimeout(function () { btn.textContent = 'কপি'; }, 1500);
    });
});
</script>
@endsection

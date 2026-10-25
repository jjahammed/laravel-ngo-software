@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
@include('admin.socialsettings.partials.social-settings-pro-styles')
@endsection

@section('content')
<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">Google Login</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="javascript:;">সোশ্যাল সেটিংস</a></li>
                    <li><a href="{{ route('social.settings.google') }}">Google Login</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--social-google">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fab fa-google"></i></div>
            <div class="gs-hero__text">
                <h1>Google Login সেটিংস</h1>
                <p>Google OAuth দিয়ে ইউজার লগইন/রেজিস্ট্রেশন চালু করতে Client ID ও Secret সেট করুন।</p>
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
                        <div class="gs-card__icon gs-card__icon--red"><i class="fab fa-google"></i></div>
                        <div>
                            <h3 class="gs-card__title">Google OAuth কredentials</h3>
                            <p class="gs-card__desc">console.cloud.google.com থেকে Client ID ও Secret নিন</p>
                        </div>
                    </div>
                </div>

                <div class="gs-card__body">
                    <div class="gs-field">
                        <label>Client ID *</label>
                        <input type="text" name="gclient_id" value="{{ $data->gclient_id }}" placeholder="xxxxxxxx.apps.googleusercontent.com" required>
                        <small>Google Cloud Console → APIs & Services → Credentials</small>
                    </div>

                    <div class="gs-field">
                        <label>Client Secret *</label>
                        <input type="password" name="gclient_secret" value="{{ $data->gclient_secret }}" placeholder="••••••••" required>
                    </div>

                    <div class="gs-field">
                        <label>Website URL</label>
                        <input type="text" class="ss-readonly" value="{{ url('/') }}" readonly>
                    </div>

                    <div class="gs-field">
                        <label>Redirect URL (Callback)</label>
                        <div class="ss-copy-row">
                            <input type="text" class="ss-readonly" id="gRedirect" name="gredirect" value="{{ url('/auth/google/callback') }}" readonly>
                            <button type="button" class="ss-copy-btn" data-copy="gRedirect">কপি</button>
                        </div>
                        <small>Google Console-এ Authorized redirect URIs-এ এই URL পেস্ট করুন</small>
                    </div>

                    <div class="gs-alert">
                        <strong>গাইড:</strong> Google Cloud Console → OAuth 2.0 Client → Authorized redirect URIs-এ উপরের Callback URL যোগ করুন।
                    </div>
                </div>
            </div>

            <div class="gs-foot">
                <button type="submit" class="gs-save gs-save--google addProductSubmit-btn">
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

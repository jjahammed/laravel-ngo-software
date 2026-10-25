@extends('layouts.load')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@include('admin.sociallink.partials.social-link-pro-styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/brands.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection

@section('content')
<div class="adm-form">
    @include('includes.admin.form-both')

    <div class="gocover" style=""></div>

    <p class="adm-form__hint">প্ল্যাটফর্ম: <strong>{{ ucfirst($data->name) }}</strong> — লিংক ও আইকন আপডেট করুন।</p>

    <form id="geniusformdata" action="{{ route('social.link.update', $data->id) }}" method="POST">
        @csrf

        <div class="adm-form__field adm-form__field--full adm-form__field--select">
            <label>সোশ্যাল মিডিয়া *</label>
            @include('admin.sociallink.partials.platform-select', ['selected' => $data->name])
            <small>প্ল্যাটফর্ম পরিবর্তন করলে আইকনও আপডেট হতে পারে</small>
        </div>

        <div class="adm-form__field adm-form__field--full">
            <label>লিংক URL *</label>
            <input type="url" class="input-field" name="link" placeholder="https://facebook.com/yourpage" required value="{{ $data->link }}">
        </div>

        <div class="adm-form__field adm-form__field--full">
            <label>আইকন ক্লাস *</label>
            <div class="sl-icon-field">
                <div class="sl-icon-preview"><i id="icn" class="{{ \App\Models\SocialLink::resolveIcon($data->icon, $data->name) }}"></i></div>
                <input type="text" id="icons" class="input-field" name="icon" placeholder="fab fa-facebook-f" required value="{{ \App\Models\SocialLink::resolveIcon($data->icon, $data->name) }}">
            </div>
        </div>

        <div class="adm-form__actions">
            <button class="adm-form__submit adm-form__submit--edit addProductSubmit-btn" type="submit">আপডেট করুন</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/admin/js/iconpicker.js') }}"></script>
<script src="{{ asset('assets/admin/js/icon.js') }}"></script>
<script>
(function () {
    var platform = document.getElementById('socialPlatform');
    var iconInput = document.getElementById('icons');
    var iconPreview = document.getElementById('icn');

    function setIcon(cls) {
        if (!iconInput || !iconPreview) return;
        iconInput.value = cls || '';
        iconPreview.className = cls || '';
    }

    if (platform) {
        platform.addEventListener('change', function () {
            var opt = platform.options[platform.selectedIndex];
            var cls = opt ? opt.getAttribute('data-icon') : '';
            if (cls) setIcon(cls);
        });
    }

    if (iconInput) {
        iconInput.addEventListener('input', function () {
            if (iconPreview) iconPreview.className = iconInput.value.trim();
        });
    }
})();
</script>
@endsection

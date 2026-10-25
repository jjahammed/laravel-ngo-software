@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
@endsection

@section('content')
<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Website Settings') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.websiteContent') }}">{{ __('Website Settings') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-cog"></i></div>
            <div class="gs-hero__text">
                <h1>{{ __('Website Settings') }}</h1>
                <p>{{ __('Configure site title, colors, timezone, Facebook integration and other global options.') }}</p>
            </div>
        </div>
        <div class="gs-hero__stats">
            <div class="gs-stat">
                <span>{{ __('Timezone') }}</span>
                <strong>{{ $data->time_zone ?: __('Not Set') }}</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <form id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="gs-grid">
            <div class="gs-card">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--blue"><i class="fas fa-globe"></i></div>
                        <div>
                            <h3 class="gs-card__title">{{ __('Site Information') }}</h3>
                            <p class="gs-card__desc">{{ __('Basic website identity and timezone.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="gs-card__body">
                    <div class="gs-field">
                        <label>{{ __('Website Title') }} *</label>
                        <input type="text" name="title" value="{{ $data->title }}" placeholder="{{ __('Write your site title') }}" required>
                    </div>
                    <div class="gs-field">
                        <label>{{ __('TimeZone') }} *</label>
                        @php
                            $timezone_identifiers = DateTimeZone::listIdentifiers(DateTimeZone::ALL);
                        @endphp
                        <select name="time_zone" required>
                            <option value="" disabled {{ empty($data->time_zone) ? 'selected' : '' }}>{{ __('Please Select Timezone') }}</option>
                            @foreach($timezone_identifiers as $tz)
                                <option value="{{ $tz }}" {{ $data->time_zone == $tz ? 'selected' : '' }}>{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="gs-card">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--purple"><i class="fas fa-palette"></i></div>
                        <div>
                            <h3 class="gs-card__title">{{ __('Theme Colors') }}</h3>
                            <p class="gs-card__desc">{{ __('Primary, secondary and footer color scheme.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="gs-card__body">
                    <div class="gs-field gs-color-field">
                        <label>{{ __('Primary Color') }} *</label>
                        <div class="input-group colorpicker-component cp">
                            <input type="text" class="form-control color-field cp" name="theme_color" value="{{ $data->theme_color }}">
                            <span class="input-group-addon"><i></i></span>
                        </div>
                    </div>
                    <div class="gs-field gs-color-field">
                        <label>{{ __('Secondary Color') }} *</label>
                        <div class="input-group colorpicker-component cp">
                            <input type="text" class="form-control color-field cp" name="footer_color" value="{{ $data->footer_color }}">
                            <span class="input-group-addon"><i></i></span>
                        </div>
                    </div>
                    <div class="gs-field gs-color-field">
                        <label>{{ __('Footer Color') }} *</label>
                        <div class="input-group colorpicker-component cp">
                            <input type="text" class="form-control color-field cp" name="copyright_color" value="{{ $data->copyright_color }}">
                            <span class="input-group-addon"><i></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="gs-card">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--indigo"><i class="fab fa-facebook"></i></div>
                        <div>
                            <h3 class="gs-card__title">{{ __('Facebook Page') }}</h3>
                            <p class="gs-card__desc">{{ __('Facebook page link and visibility on frontend.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="gs-card__body">
                    <div class="gs-field">
                        <label>{{ __('Facebook Page URL or Username') }}</label>
                        <input type="text" name="facebook_page_link" value="{{ $data->facebookPageUsername() }}" placeholder="https://facebook.com/yourpage or yourpage">
                        <small style="display:block;margin-top:6px;color:#64748b;font-size:0.76rem;">{{ __('Full link or page username both are accepted.') }}</small>
                    </div>
                    <div class="gs-toggle-row">
                        <div>
                            <strong>{{ __('Facebook Page') }}</strong>
                            <small>{{ __('Show Facebook page section on site') }}</small>
                        </div>
                        <label class="gs-switch">
                            <input type="hidden" name="is_facebook" value="0">
                            <input type="checkbox" name="is_facebook" value="1" {{ (int) $data->is_facebook === 1 ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ (int) $data->is_facebook === 1 ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="gs-card">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--teal"><i class="fas fa-sliders-h"></i></div>
                        <div>
                            <h3 class="gs-card__title">{{ __('Site Features') }}</h3>
                            <p class="gs-card__desc">{{ __('Enable or disable optional frontend modules.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="gs-card__body">
                    <div class="gs-toggle-row">
                        <div>
                            <strong>{{ __('Our National Anthem') }}</strong>
                            <small>{{ __('Show national anthem section') }}</small>
                        </div>
                        <label class="gs-switch">
                            <input type="hidden" name="is_national" value="0">
                            <input type="checkbox" name="is_national" value="1" {{ (int) $data->is_national === 1 ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ (int) $data->is_national === 1 ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                    <div class="gs-toggle-row">
                        <div>
                            <strong>{{ __('Poll') }}</strong>
                            <small>{{ __('Show poll widget on website') }}</small>
                        </div>
                        <label class="gs-switch">
                            <input type="hidden" name="is_pool_on" value="0">
                            <input type="checkbox" name="is_pool_on" value="1" {{ (int) $data->is_pool_on === 1 ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ (int) $data->is_pool_on === 1 ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="gs-card gs-card--full">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--pink"><i class="fas fa-search"></i></div>
                        <div>
                            <h3 class="gs-card__title">{{ __('SEO & Verification') }}</h3>
                            <p class="gs-card__desc">{{ __('Google Search Console and advertisement settings.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="gs-card__body">
                    <div class="gs-field">
                        <label>{{ __('Search Console Verification Code') }}</label>
                        <textarea name="search_console" placeholder="{{ __('Paste meta tag or verification code') }}">{{ $data->search_console }}</textarea>
                    </div>
                    <div class="gs-alert">
                        {{ __('Website ad codes and banner images are managed from') }}
                        <a href="{{ route('admin.website-ads.index') }}">{{ __('Ads') }}</a>.
                        {{ __('Live TV and Notice are managed separately from') }}
                        <a href="{{ route('admin.generalsettings.liveTv') }}">{{ __('Live TV') }}</a>
                        {{ __('and') }}
                        <a href="{{ route('admin.generalsettings.notice') }}">{{ __('Notice') }}</a>.
                        <a href="{{ route('admin.generalsettings.epaper') }}">{{ __('E-Paper') }}</a>.
                        {{ __('Footer contact details are managed from') }}
                        <a href="{{ route('admin.generalsettings.contact') }}">{{ __('Contact') }}</a>.
                        {{ __('Editorial team names are managed from') }}
                        <a href="{{ route('admin.generalsettings.editorial') }}">{{ __('Editor & Publisher') }}</a>.
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="gs-foot">
        <button type="submit" form="geniusform" class="gs-save">
            <i class="fas fa-save"></i> {{ __('Save Settings') }}
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/admin/js/notify.js') }}"></script>
<script>
(function () {
    document.querySelectorAll('.gs-switch input[type="checkbox"]').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            var text = toggle.parentElement.querySelector('.gs-switch__text');
            if (text) text.textContent = toggle.checked ? 'On' : 'Off';
        });
    });

    $(document).off('submit', '#geniusform').on('submit', '#geniusform', function (e) {
        e.preventDefault();
        var form = this;
        var fd = new FormData(form);
        $('.gocover').show();
        $('.gs-save').prop('disabled', true);

        $.ajax({
            method: 'POST',
            url: form.action,
            data: fd,
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                $('.gocover').hide();
                $('.gs-save').prop('disabled', false);

                if (data.errors) {
                    $('.alert-danger').show();
                    $('.alert-success').hide();
                    $('.alert-danger ul').html('');
                    var errs = Array.isArray(data.errors) ? data.errors : Object.values(data.errors).flat();
                    errs.forEach(function (err) {
                        $('.alert-danger ul').append('<li>' + err + '</li>');
                    });
                    return;
                }

                window.location.reload();
            },
            error: function (xhr) {
                $('.gocover').hide();
                $('.gs-save').prop('disabled', false);
                $('.alert-danger').show();
                $('.alert-success').hide();
                $('.alert-danger ul').html('');
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed. Please try again.';
                $('.alert-danger ul').append('<li>' + msg + '</li>');
            }
        });
    });
})();
</script>
@endsection

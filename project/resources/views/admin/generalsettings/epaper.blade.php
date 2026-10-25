@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
<style>
.gs-pro .gs-hero--epaper::before { background: linear-gradient(180deg, #1d4ed8, #1B75BA); }
.gs-pro .gs-hero--epaper .gs-hero__icon { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1d4ed8; }
.gs-pro .gs-save--epaper { background: linear-gradient(135deg, #1d4ed8, #1B75BA); border-color: #1d4ed8; }
.gs-pro .gs-card__icon--epaper { background: #dbeafe; color: #1d4ed8; }

.gs-pro .ep-preview {
    border: 1px solid var(--c-border);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 16px;
    background: #fff;
}

.gs-pro .ep-preview__label {
    padding: 8px 14px;
    background: #f8fafc;
    border-bottom: 1px solid var(--c-border);
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.gs-pro .ep-preview__menu {
    padding: 14px 16px;
    background: #00061e;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.gs-pro .ep-preview__item {
    color: #fff;
    font-size: 0.9rem;
    font-weight: 600;
    padding: 8px 12px;
    border-radius: 4px;
    background: rgba(255, 255, 255, 0.08);
}

.gs-pro .ep-preview__item--epaper {
    background: #1B75BA;
}
</style>
@endsection

@section('content')
@php
    $isOn = (int) ($data->is_epaper ?? 0) === 1;
    $title = $data->epaper_title ?: 'ইপেপার';
@endphp

<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('E-Paper') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.epaper') }}">{{ __('E-Paper') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--epaper">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-newspaper"></i></div>
            <div class="gs-hero__text">
                <h1>{{ __('E-Paper Menu Settings') }}</h1>
                <p>{{ __('Show an E-Paper link in the main navigation menu and set where it opens.') }}</p>
            </div>
        </div>
        <div class="gs-hero__stats">
            <div class="gs-stat">
                <span>{{ __('Status') }}</span>
                <strong>{{ $isOn ? __('Active') : __('Inactive') }}</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <div class="gs-wrap">
        <div class="gs-card">
            <div class="gs-card__head">
                <div class="gs-card__title-wrap">
                    <div class="gs-card__icon gs-card__icon--epaper"><i class="fas fa-link"></i></div>
                    <div>
                        <h3 class="gs-card__title">{{ __('Navigation Menu Link') }}</h3>
                        <p class="gs-card__desc">{{ __('Appears at the end of the main menu, before the search icon.') }}</p>
                    </div>
                </div>
            </div>

            <div class="gs-card__body">
                <form id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST">
                    @csrf

                    <div class="gs-toggle-row">
                        <div>
                            <strong>{{ __('E-Paper Menu') }}</strong>
                            <small>{{ __('Show E-Paper option in website header menu') }}</small>
                        </div>
                        <label class="gs-switch">
                            <input type="hidden" name="is_epaper" value="0">
                            <input type="checkbox" name="is_epaper" value="1" id="epaperToggle" {{ $isOn ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text" id="epaperToggleText">{{ $isOn ? __('On') : __('Off') }}</span>
                        </label>
                    </div>

                    <div class="ep-preview">
                        <div class="ep-preview__label">{{ __('Menu Preview') }}</div>
                        <div class="ep-preview__menu">
                            <span class="ep-preview__item">{{ __('Category') }}</span>
                            <span class="ep-preview__item">{{ __('Category') }}</span>
                            <span class="ep-preview__item ep-preview__item--epaper" id="epaperPreviewTitle">{{ $title }}</span>
                        </div>
                    </div>

                    <div class="gs-field">
                        <label>{{ __('Menu Title') }}</label>
                        <input type="text" name="epaper_title" id="epaperTitle" value="{{ $data->epaper_title }}" placeholder="ইপেপার">
                        <small>{{ __('Example: ইপেপার, E-Paper') }}</small>
                    </div>

                    <div class="gs-field">
                        <label>{{ __('E-Paper Link (URL)') }}</label>
                        <input type="url" name="epaper_link" value="{{ $data->epaper_link }}" placeholder="https://epaper.yoursite.com">
                        <small>{{ __('Full link to your e-paper page or PDF viewer.') }}</small>
                    </div>

                    <button type="submit" class="gs-save gs-save--epaper">
                        <i class="fas fa-save"></i> {{ __('Save E-Paper Settings') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var toggle = document.getElementById('epaperToggle');
    var toggleText = document.getElementById('epaperToggleText');
    var title = document.getElementById('epaperTitle');
    var previewTitle = document.getElementById('epaperPreviewTitle');
    var fallback = @json('ইপেপার');

    if (toggle) {
        toggle.addEventListener('change', function () {
            if (toggleText) toggleText.textContent = toggle.checked ? 'On' : 'Off';
        });
    }

    if (title && previewTitle) {
        title.addEventListener('input', function () {
            previewTitle.textContent = title.value.trim() !== '' ? title.value : fallback;
        });
    }
})();
</script>
@endsection

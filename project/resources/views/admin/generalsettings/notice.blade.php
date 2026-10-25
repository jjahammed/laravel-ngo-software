@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
<style>
.gs-pro .nt-preview {
    border: 1px solid var(--c-border);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 16px;
    background: #fff;
}

.gs-pro .nt-preview__label {
    padding: 8px 14px;
    background: #f8fafc;
    border-bottom: 1px solid var(--c-border);
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.gs-pro .nt-preview__bar {
    padding: 12px 16px;
    background: linear-gradient(90deg, #fff7ed, #ffedd5);
    border-left: 4px solid #ea580c;
    color: #9a3412;
    font-size: 0.88rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.gs-pro .nt-preview__bar i {
    color: #ea580c;
}

.gs-pro .gs-field textarea {
    min-height: 120px;
}
</style>
@endsection

@section('content')
@php $isOn = (int) $data->is_notice === 1; @endphp

<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Notice') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.notice') }}">{{ __('Notice') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--amber">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-bullhorn"></i></div>
            <div class="gs-hero__text">
                <h1>{{ __('Notice Settings') }}</h1>
                <p>{{ __('Display an important announcement or breaking news notice on the website footer.') }}</p>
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
                    <div class="gs-card__icon gs-card__icon--amber"><i class="fas fa-exclamation-circle"></i></div>
                    <div>
                        <h3 class="gs-card__title">{{ __('Footer Notice Text') }}</h3>
                        <p class="gs-card__desc">{{ __('Write notice in any language. Shown when notice is enabled.') }}</p>
                    </div>
                </div>
            </div>

            <div class="gs-card__body">
                <form id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST">
                    @csrf

                    <div class="gs-toggle-row">
                        <div>
                            <strong>{{ __('Notice') }}</strong>
                            <small>{{ __('Show notice bar on website footer') }}</small>
                        </div>
                        <label class="gs-switch">
                            <input type="hidden" name="is_notice" value="0">
                            <input type="checkbox" name="is_notice" value="1" id="noticeToggle" {{ $isOn ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text" id="noticeToggleText">{{ $isOn ? __('On') : __('Off') }}</span>
                        </label>
                    </div>

                    <div class="nt-preview">
                        <div class="nt-preview__label">{{ __('Footer Preview') }}</div>
                        <div class="nt-preview__bar" id="noticePreview">
                            <i class="lar la-dot-circle"></i>
                            <span id="noticePreviewText">{{ $data->notice_text ?: __('Your notice text will appear here...') }}</span>
                        </div>
                    </div>

                    <div class="gs-field">
                        <label>{{ __('Notice Text') }}</label>
                        <textarea name="notice_text" id="noticeText" placeholder="{{ __('Write your notice message...') }}" required>{{ $data->notice_text }}</textarea>
                    </div>

                    <button type="submit" class="gs-save gs-save--amber">
                        <i class="fas fa-save"></i> {{ __('Save Notice') }}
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
    var toggle = document.getElementById('noticeToggle');
    var toggleText = document.getElementById('noticeToggleText');
    var text = document.getElementById('noticeText');
    var previewText = document.getElementById('noticePreviewText');
    var fallback = @json(__('Your notice text will appear here...'));

    if (toggle) {
        toggle.addEventListener('change', function () {
            if (toggleText) toggleText.textContent = toggle.checked ? 'On' : 'Off';
        });
    }

    if (text && previewText) {
        text.addEventListener('input', function () {
            previewText.textContent = text.value.trim() !== '' ? text.value : fallback;
        });
    }
})();
</script>
@endsection

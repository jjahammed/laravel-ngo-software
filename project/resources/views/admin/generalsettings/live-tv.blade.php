@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
<style>
.gs-pro .lt-preview {
    border: 2px dashed var(--c-border);
    border-radius: 12px;
    background: #0f172a;
    min-height: 220px;
    overflow: hidden;
    margin-bottom: 16px;
}

.gs-pro .lt-preview__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    background: linear-gradient(90deg, #b80000, #ff3b3b);
    color: #fff;
    font-size: 0.82rem;
    font-weight: 700;
}

.gs-pro .lt-preview__live {
    color: #fecaca;
    font-size: 0.72rem;
}

.gs-pro .lt-preview__body {
    padding: 12px;
}

.gs-pro .lt-preview__empty {
    color: #94a3b8;
    text-align: center;
    padding: 40px 16px;
    font-size: 0.84rem;
}

.gs-pro .lt-code textarea {
    min-height: 160px;
    font-family: Consolas, Monaco, monospace;
    font-size: 0.82rem;
}
</style>
@endsection

@section('content')
@php $isOn = (int) $data->is_live_tv === 1; @endphp

<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Live TV') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.liveTv') }}">{{ __('Live TV') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--red">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-tv"></i></div>
            <div class="gs-hero__text">
                <h1>{{ __('Live TV Settings') }}</h1>
                <p>{{ __('Embed live stream iframe or player code on the homepage when enabled.') }}</p>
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
                    <div class="gs-card__icon gs-card__icon--red"><i class="fas fa-broadcast-tower"></i></div>
                    <div>
                        <h3 class="gs-card__title">{{ __('Live TV Embed Code') }}</h3>
                        <p class="gs-card__desc">{{ __('Paste YouTube, Facebook or any iframe embed code.') }}</p>
                    </div>
                </div>
            </div>

            <div class="gs-card__body">
                <form id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST">
                    @csrf

                    <div class="gs-toggle-row">
                        <div>
                            <strong>{{ __('Live TV') }}</strong>
                            <small>{{ __('Show live TV section on homepage') }}</small>
                        </div>
                        <label class="gs-switch">
                            <input type="hidden" name="is_live_tv" value="0">
                            <input type="checkbox" name="is_live_tv" value="1" id="liveTvToggle" {{ $isOn ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text" id="liveTvToggleText">{{ $isOn ? __('On') : __('Off') }}</span>
                        </label>
                    </div>

                    <div class="lt-preview" id="liveTvPreview">
                        <div class="lt-preview__head">
                            <span>🔴 {{ __('Live TV') }}</span>
                            <span class="lt-preview__live">● LIVE</span>
                        </div>
                        <div class="lt-preview__body" id="liveTvPreviewBody">
                            @if(trim((string) $data->live_tv) !== '')
                                {!! $data->live_tv !!}
                            @else
                                <div class="lt-preview__empty">{{ __('Preview will appear here after adding embed code') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="gs-field lt-code">
                        <label>{{ __('Embed Code (HTML)') }}</label>
                        <textarea name="live_tv" id="liveTvCode" placeholder="<iframe ...></iframe>">{{ $data->live_tv }}</textarea>
                    </div>

                    <button type="submit" class="gs-save gs-save--red">
                        <i class="fas fa-save"></i> {{ __('Save Live TV') }}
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
    var toggle = document.getElementById('liveTvToggle');
    var toggleText = document.getElementById('liveTvToggleText');
    var code = document.getElementById('liveTvCode');
    var previewBody = document.getElementById('liveTvPreviewBody');

    function updatePreview() {
        var html = code ? code.value.trim() : '';
        if (!previewBody) return;
        previewBody.innerHTML = html !== ''
            ? html
            : '<div class="lt-preview__empty">{{ __('Preview will appear here after adding embed code') }}</div>';
    }

    if (toggle) {
        toggle.addEventListener('change', function () {
            if (toggleText) toggleText.textContent = toggle.checked ? 'On' : 'Off';
        });
    }

    if (code) {
        code.addEventListener('input', updatePreview);
    }
})();
</script>
@endsection

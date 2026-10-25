@extends('layouts.admin')

@section('styles')
<style>
.fav-pro {
    --c-bg: #f4f6f9;
    --c-card: #ffffff;
    --c-text: #0f172a;
    --c-muted: #64748b;
    --c-border: #e2e8f0;
    --c-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 8px 24px rgba(15, 23, 42, 0.04);
    --c-primary: #2563eb;
}

.fav-pro .content-area {
    background: var(--c-bg);
    padding: 22px 22px 40px;
    min-height: calc(100vh - 70px);
}

.fav-pro .fv-hero {
    background: var(--c-card);
    border: 1px solid var(--c-border);
    border-radius: 16px;
    box-shadow: var(--c-shadow);
    padding: 24px 28px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
}

.fav-pro .fv-hero::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #059669, #2563eb);
}

.fav-pro .fv-hero__left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.fav-pro .fv-hero__icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #d1fae5, #dbeafe);
    color: #047857;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

.fav-pro .fv-hero__text h1 {
    margin: 0 0 6px;
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--c-text);
}

.fav-pro .fv-hero__text p {
    margin: 0;
    color: var(--c-muted);
    font-size: 0.9rem;
    max-width: 560px;
}

.fav-pro .fv-hero__stats {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.fav-pro .fv-stat {
    background: #f8fafc;
    border: 1px solid var(--c-border);
    border-radius: 10px;
    padding: 10px 14px;
    min-width: 110px;
}

.fav-pro .fv-stat span {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.fav-pro .fv-stat strong {
    display: block;
    margin-top: 2px;
    font-size: 0.92rem;
    color: var(--c-text);
}

.fav-pro .fv-wrap {
    max-width: 720px;
    margin: 0 auto;
}

.fav-pro .fv-card {
    background: var(--c-card);
    border: 1px solid var(--c-border);
    border-radius: 14px;
    box-shadow: var(--c-shadow);
    overflow: hidden;
}

.fav-pro .fv-card__head {
    padding: 18px 22px 14px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.fav-pro .fv-card__title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.fav-pro .fv-card__icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #d1fae5;
    color: #047857;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.fav-pro .fv-card__title {
    margin: 0 0 3px;
    font-size: 0.98rem;
    font-weight: 700;
    color: var(--c-text);
}

.fav-pro .fv-card__desc {
    margin: 0;
    font-size: 0.78rem;
    color: var(--c-muted);
    line-height: 1.45;
}

.fav-pro .fv-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 999px;
    white-space: nowrap;
}

.fav-pro .fv-badge--ok { background: #dcfce7; color: #15803d; }
.fav-pro .fv-badge--empty { background: #f1f5f9; color: #64748b; }

.fav-pro .fv-card__body {
    padding: 22px;
}

.fav-pro .fv-preview-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 20px;
}

.fav-pro .fv-preview-box {
    border: 2px dashed var(--c-border);
    border-radius: 12px;
    background: #fafbfc;
    padding: 20px;
    text-align: center;
}

.fav-pro .fv-preview-box span {
    display: block;
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 12px;
}

.fav-pro .fv-preview-box img {
    border-radius: 8px;
    object-fit: contain;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.1);
}

.fav-pro .fv-preview-box--large img {
    width: 64px;
    height: 64px;
}

.fav-pro .fv-preview-box--small img {
    width: 16px;
    height: 16px;
}

.fav-pro .fv-preview-box--tab {
    background: #fff;
    border-style: solid;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-align: left;
}

.fav-pro .fv-preview-box--tab img {
    width: 16px;
    height: 16px;
    box-shadow: none;
}

.fav-pro .fv-preview-box--tab em {
    font-style: normal;
    font-size: 0.82rem;
    color: var(--c-text);
    font-weight: 600;
}

.fav-pro .fv-preview__empty {
    color: var(--c-muted);
    font-size: 0.8rem;
    font-weight: 600;
    padding: 18px 0;
}

.fav-pro .fv-upload {
    position: relative;
    margin-bottom: 18px;
}

.fav-pro .fv-upload input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    z-index: 2;
}

.fav-pro .fv-upload__box {
    border: 1px solid var(--c-border);
    border-radius: 10px;
    padding: 14px 16px;
    background: #fff;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.15s ease;
}

.fav-pro .fv-upload:hover .fv-upload__box {
    border-color: #86efac;
    background: #f0fdf4;
}

.fav-pro .fv-upload__icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #d1fae5;
    color: #047857;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.fav-pro .fv-upload__text strong {
    display: block;
    font-size: 0.82rem;
    color: var(--c-text);
    margin-bottom: 2px;
}

.fav-pro .fv-upload__text small {
    font-size: 0.74rem;
    color: var(--c-muted);
}

.fav-pro .fv-save {
    width: 100%;
    border: 0;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 0.9rem;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: linear-gradient(135deg, #059669, #047857);
    box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    transition: transform 0.15s ease;
}

.fav-pro .fv-save:hover { transform: translateY(-1px); }

.fav-pro .fv-tip {
    margin-top: 22px;
    background: #fff;
    border: 1px solid var(--c-border);
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    box-shadow: var(--c-shadow);
}

.fav-pro .fv-tip i {
    color: #059669;
    font-size: 1.1rem;
    margin-top: 2px;
}

.fav-pro .fv-tip p {
    margin: 0;
    font-size: 0.84rem;
    color: var(--c-muted);
    line-height: 1.55;
}

.fav-pro .fv-tip strong { color: var(--c-text); }

@media (max-width: 767px) {
    .fav-pro .fv-preview-row { grid-template-columns: 1fr; }
    .fav-pro .fv-hero__left { flex-direction: column; align-items: flex-start; }
    .fav-pro .fv-hero { padding: 20px; }
}
</style>
@endsection

@section('content')
@php
    $hasFavicon = !empty($data->favicon);
    $imgUrl = $hasFavicon
        ? asset('assets/images/'.$data->favicon)
        : asset('assets/images/noimage.png');
@endphp

<div class="content-area fav-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Website Favicon') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.favicon') }}">{{ __('Website Favicon') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="fv-hero">
        <div class="fv-hero__left">
            <div class="fv-hero__icon"><i class="fas fa-star"></i></div>
            <div class="fv-hero__text">
                <h1>{{ __('Website Favicon') }}</h1>
                <p>{{ __('Small icon shown in browser tabs, bookmarks and mobile home screen for your news website.') }}</p>
            </div>
        </div>
        <div class="fv-hero__stats">
            <div class="fv-stat">
                <span>{{ __('Status') }}</span>
                <strong>{{ $hasFavicon ? __('Uploaded') : __('Not Set') }}</strong>
            </div>
            <div class="fv-stat">
                <span>{{ __('Recommended') }}</span>
                <strong>32 × 32 px</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <div class="fv-wrap">
        <div class="fv-card">
            <div class="fv-card__head">
                <div class="fv-card__title-wrap">
                    <div class="fv-card__icon"><i class="fas fa-globe"></i></div>
                    <div>
                        <h3 class="fv-card__title">{{ __('Site Favicon') }}</h3>
                        <p class="fv-card__desc">{{ __('Upload a square PNG or ICO file for best results across all browsers.') }}</p>
                    </div>
                </div>
                <span class="fv-badge {{ $hasFavicon ? 'fv-badge--ok' : 'fv-badge--empty' }}">
                    {{ $hasFavicon ? __('Uploaded') : __('Not Set') }}
                </span>
            </div>

            <div class="fv-card__body">
                <form id="geniusform" class="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="fv-preview-row">
                        <div class="fv-preview-box fv-preview-box--large" id="fvPreviewLarge" data-label="{{ __('Large Preview') }}">
                            <span>{{ __('Large Preview') }}</span>
                            @if($hasFavicon)
                                <img src="{{ $imgUrl }}?v={{ time() }}" alt="Favicon">
                            @else
                                <div class="fv-preview__empty">{{ __('No favicon uploaded') }}</div>
                            @endif
                        </div>
                        <div class="fv-preview-box fv-preview-box--small" id="fvPreviewSmall" data-label="{{ __('Tab Size (16px)') }}">
                            <span>{{ __('Tab Size (16px)') }}</span>
                            @if($hasFavicon)
                                <img src="{{ $imgUrl }}?v={{ time() }}" alt="Favicon small">
                            @else
                                <div class="fv-preview__empty">{{ __('No favicon uploaded') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="fv-preview-box fv-preview-box--tab" id="fvPreviewTab" data-site-title="{{ $gs->title ?? __('Your Website') }}">
                        <img src="{{ $imgUrl }}?v={{ time() }}" alt="">
                        <em>{{ $gs->title ?? __('Your Website') }}</em>
                    </div>

                    <div class="fv-upload" style="margin-top: 18px;">
                        <input type="file" name="favicon" id="faviconInput" accept="image/jpeg,image/jpg,image/png,image/svg+xml,image/x-icon,image/vnd.microsoft.icon,.ico,.png,.jpg,.jpeg,.webp,.gif,.svg">
                        <div class="fv-upload__box">
                            <div class="fv-upload__icon"><i class="fas fa-upload"></i></div>
                            <div class="fv-upload__text">
                                <strong>{{ __('Choose Favicon') }}</strong>
                                <small>PNG, ICO, SVG — {{ __('square image recommended') }}</small>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="fv-save">
                        <i class="fas fa-save"></i> {{ __('Save Favicon') }}
                    </button>
                </form>
            </div>
        </div>

        <div class="fv-tip">
            <i class="fas fa-info-circle"></i>
            <p>
                <strong>{{ __('Tip:') }}</strong>
                {{ __('Use a simple, recognizable icon that looks clear at 16×16 pixels. After saving, clear your browser cache or hard-refresh to see the new favicon.') }}
            </p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var input = document.getElementById('faviconInput');
    if (!input) return;

    input.addEventListener('change', function () {
        if (!input.files || !input.files[0]) return;

        var reader = new FileReader();
        reader.onload = function (e) {
            var src = e.target.result;
            ['fvPreviewLarge', 'fvPreviewSmall', 'fvPreviewTab'].forEach(function (id) {
                var box = document.getElementById(id);
                if (!box) return;

                if (id === 'fvPreviewTab') {
                    var title = box.getAttribute('data-site-title') || '';
                    box.innerHTML = '<img src="' + src + '" alt=""><em>' + title + '</em>';
                    return;
                }

                var label = box.getAttribute('data-label') || '';
                box.innerHTML = '<span>' + label + '</span><img src="' + src + '" alt="">';
            });
        };
        reader.readAsDataURL(input.files[0]);
    });
})();
</script>
@endsection

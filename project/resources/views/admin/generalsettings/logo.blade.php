@extends('layouts.admin')

@section('styles')
<style>
.logo-pro {
    --c-bg: #f4f6f9;
    --c-card: #ffffff;
    --c-text: #0f172a;
    --c-muted: #64748b;
    --c-border: #e2e8f0;
    --c-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 8px 24px rgba(15, 23, 42, 0.04);
    --c-primary: #2563eb;
}

.logo-pro .content-area {
    background: var(--c-bg);
    padding: 22px 22px 40px;
    min-height: calc(100vh - 70px);
}

.logo-pro .lg-hero {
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

.logo-pro .lg-hero::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #2563eb, #0d9488);
}

.logo-pro .lg-hero__left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.logo-pro .lg-hero__icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #dbeafe, #ccfbf1);
    color: #1d4ed8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

.logo-pro .lg-hero__text h1 {
    margin: 0 0 6px;
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--c-text);
}

.logo-pro .lg-hero__text p {
    margin: 0;
    color: var(--c-muted);
    font-size: 0.9rem;
    max-width: 560px;
}

.logo-pro .lg-hero__stats {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.logo-pro .lg-stat {
    background: #f8fafc;
    border: 1px solid var(--c-border);
    border-radius: 10px;
    padding: 10px 14px;
    min-width: 110px;
}

.logo-pro .lg-stat span {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.logo-pro .lg-stat strong {
    display: block;
    margin-top: 2px;
    font-size: 0.92rem;
    color: var(--c-text);
}

.logo-pro .lg-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.logo-pro .lg-card {
    background: var(--c-card);
    border: 1px solid var(--c-border);
    border-radius: 14px;
    box-shadow: var(--c-shadow);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.logo-pro .lg-card__head {
    padding: 18px 20px 14px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.logo-pro .lg-card__title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-pro .lg-card__icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.logo-pro .lg-card--header .lg-card__icon { background: #dbeafe; color: #1d4ed8; }
.logo-pro .lg-card--footer .lg-card__icon { background: #e0e7ff; color: #4338ca; }
.logo-pro .lg-card--lazy .lg-card__icon { background: #fef3c7; color: #b45309; }
.logo-pro .lg-card--og .lg-card__icon { background: #fce7f3; color: #be185d; }
.logo-pro .lg-card--social .lg-card__icon { background: #ccfbf1; color: #0f766e; }

.logo-pro .lg-card__title {
    margin: 0 0 3px;
    font-size: 0.98rem;
    font-weight: 700;
    color: var(--c-text);
}

.logo-pro .lg-card__desc {
    margin: 0;
    font-size: 0.78rem;
    color: var(--c-muted);
    line-height: 1.45;
}

.logo-pro .lg-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 999px;
    white-space: nowrap;
}

.logo-pro .lg-badge--ok { background: #dcfce7; color: #15803d; }
.logo-pro .lg-badge--empty { background: #f1f5f9; color: #64748b; }

.logo-pro .lg-card__body {
    padding: 18px 20px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.logo-pro .lg-preview {
    border: 2px dashed var(--c-border);
    border-radius: 12px;
    background: #fafbfc;
    min-height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 14px;
    margin-bottom: 16px;
    overflow: hidden;
    transition: border-color 0.2s ease;
}

.logo-pro .lg-card:hover .lg-preview { border-color: #cbd5e1; }

.logo-pro .lg-preview img {
    max-width: 100%;
    max-height: 130px;
    width: auto;
    height: auto;
    border-radius: 8px;
    object-fit: contain;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
}

.logo-pro .lg-preview__empty {
    text-align: center;
    color: var(--c-muted);
}

.logo-pro .lg-preview__empty i {
    font-size: 1.6rem;
    opacity: 0.45;
    margin-bottom: 8px;
    display: block;
}

.logo-pro .lg-preview__empty span {
    font-size: 0.8rem;
    font-weight: 600;
}

.logo-pro .lg-upload {
    position: relative;
    margin-bottom: 16px;
}

.logo-pro .lg-upload input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    z-index: 2;
}

.logo-pro .lg-upload__box {
    border: 1px solid var(--c-border);
    border-radius: 10px;
    padding: 14px 16px;
    background: #fff;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.15s ease;
}

.logo-pro .lg-upload:hover .lg-upload__box {
    border-color: #93c5fd;
    background: #f8fbff;
}

.logo-pro .lg-upload__icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #eff6ff;
    color: var(--c-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.logo-pro .lg-upload__text strong {
    display: block;
    font-size: 0.82rem;
    color: var(--c-text);
    margin-bottom: 2px;
}

.logo-pro .lg-upload__text small {
    font-size: 0.74rem;
    color: var(--c-muted);
}

.logo-pro .lg-save {
    width: 100%;
    border: 0;
    border-radius: 10px;
    padding: 11px 16px;
    font-size: 0.88rem;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.logo-pro .lg-save:hover { transform: translateY(-1px); }

.logo-pro .lg-card--header .lg-save {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.logo-pro .lg-card--footer .lg-save {
    background: linear-gradient(135deg, #4f46e5, #4338ca);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
}

.logo-pro .lg-card--lazy .lg-save {
    background: linear-gradient(135deg, #d97706, #b45309);
    box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25);
}

.logo-pro .lg-card--og .lg-save {
    background: linear-gradient(135deg, #db2777, #be185d);
    box-shadow: 0 4px 12px rgba(219, 39, 119, 0.25);
}

.logo-pro .lg-card--social .lg-save {
    background: linear-gradient(135deg, #0d9488, #0f766e);
    box-shadow: 0 4px 12px rgba(13, 148, 136, 0.25);
}

.logo-pro .lg-tip {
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

.logo-pro .lg-tip i {
    color: var(--c-primary);
    font-size: 1.1rem;
    margin-top: 2px;
}

.logo-pro .lg-tip p {
    margin: 0;
    font-size: 0.84rem;
    color: var(--c-muted);
    line-height: 1.55;
}

.logo-pro .lg-tip strong { color: var(--c-text); }

@media (max-width: 1199px) {
    .logo-pro .lg-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 767px) {
    .logo-pro .lg-grid { grid-template-columns: 1fr; }
    .logo-pro .lg-hero__left { flex-direction: column; align-items: flex-start; }
    .logo-pro .lg-hero { padding: 20px; }
}
</style>
@endsection

@section('content')
@php
    $items = [
        [
            'key'   => 'logo',
            'class' => 'lg-card--header',
            'icon'  => 'fas fa-heading',
            'title' => __('Header Logo'),
            'desc'  => __('Main logo shown in website header and navigation.'),
            'file'  => $data->logo,
        ],
        [
            'key'   => 'footer_logo',
            'class' => 'lg-card--footer',
            'icon'  => 'fas fa-shoe-prints',
            'title' => __('Footer Logo'),
            'desc'  => __('Logo displayed in the website footer section.'),
            'file'  => $data->footer_logo,
        ],
        [
            'key'   => 'lazy_baner',
            'class' => 'lg-card--lazy',
            'icon'  => 'fas fa-image',
            'title' => __('Lazy Banner'),
            'desc'  => __('Placeholder image used while content is loading.'),
            'file'  => $data->lazy_baner,
        ],
        [
            'key'   => 'og_baner',
            'class' => 'lg-card--og',
            'icon'  => 'fas fa-share-alt',
            'title' => __('OG Banner'),
            'desc'  => __('Default image for Facebook, WhatsApp and social sharing.'),
            'file'  => $data->og_baner,
        ],
        [
            'key'   => 'social_logo',
            'class' => 'lg-card--social',
            'icon'  => 'fas fa-hashtag',
            'title' => __('Social Share Logo'),
            'desc'  => __('Logo used when sharing posts on social media.'),
            'file'  => $data->social_logo,
        ],
    ];
    $uploadedCount = collect($items)->filter(fn ($i) => !empty($i['file']))->count();
@endphp

<div class="content-area logo-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Website Logo') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.logo') }}">{{ __('Website Logo') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="lg-hero">
        <div class="lg-hero__left">
            <div class="lg-hero__icon"><i class="fas fa-images"></i></div>
            <div class="lg-hero__text">
                <h1>{{ __('Website Logo Settings') }}</h1>
                <p>{{ __('Manage header, footer, lazy-load, OG and social share images for your news website.') }}</p>
            </div>
        </div>
        <div class="lg-hero__stats">
            <div class="lg-stat">
                <span>{{ __('Uploaded') }}</span>
                <strong>{{ $uploadedCount }}/{{ count($items) }}</strong>
            </div>
            <div class="lg-stat">
                <span>{{ __('Formats') }}</span>
                <strong>JPG, PNG, SVG</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <div class="lg-grid">
        @foreach($items as $item)
            @php
                $hasFile = !empty($item['file']);
                $imgUrl = $hasFile
                    ? asset('assets/images/logo/'.$item['file'])
                    : asset('assets/images/noimage.png');
            @endphp
            <div class="lg-card {{ $item['class'] }}">
                <div class="lg-card__head">
                    <div class="lg-card__title-wrap">
                        <div class="lg-card__icon"><i class="{{ $item['icon'] }}"></i></div>
                        <div>
                            <h3 class="lg-card__title">{{ $item['title'] }}</h3>
                            <p class="lg-card__desc">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    <span class="lg-badge {{ $hasFile ? 'lg-badge--ok' : 'lg-badge--empty' }}">
                        {{ $hasFile ? __('Uploaded') : __('Not Set') }}
                    </span>
                </div>

                <div class="lg-card__body">
                    <form id="geniusform-{{ $item['key'] }}" class="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="lg-preview">
                            @if($hasFile)
                                <img src="{{ $imgUrl }}?v={{ time() }}" alt="{{ $item['title'] }}">
                            @else
                                <div class="lg-preview__empty">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>{{ __('No image uploaded yet') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="lg-upload">
                            <input type="file" name="{{ $item['key'] }}" accept="image/jpeg,image/jpg,image/png,image/svg+xml,image/webp,image/gif">
                            <div class="lg-upload__box">
                                <div class="lg-upload__icon"><i class="fas fa-upload"></i></div>
                                <div class="lg-upload__text">
                                    <strong>{{ __('Choose Image') }}</strong>
                                    <small>JPG, PNG, SVG — {{ __('recommended transparent PNG for logos') }}</small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="lg-save">
                            <i class="fas fa-save"></i> {{ __('Save') }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="lg-tip">
        <i class="fas fa-info-circle"></i>
        <p>
            <strong>{{ __('Tip:') }}</strong>
            {{ __('Photo Card settings are managed separately under General Settings → Photo Card. Save each logo section individually after selecting a file.') }}
            <a href="{{ route('admin.generalsettings.photoCard') }}">{{ __('Go to Photo Card') }}</a>
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    document.querySelectorAll('.lg-upload input[type="file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (!input.files || !input.files[0]) return;

            var preview = input.closest('.lg-card__body').querySelector('.lg-preview');
            if (!preview) return;

            var reader = new FileReader();
            reader.onload = function (e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="preview">';
            };
            reader.readAsDataURL(input.files[0]);
        });
    });
})();
</script>
@endsection

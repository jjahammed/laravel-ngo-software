@extends('layouts.admin')

@section('styles')
<style>
.pc-pro {
    --c-bg: #f4f6f9;
    --c-card: #ffffff;
    --c-text: #0f172a;
    --c-muted: #64748b;
    --c-border: #e2e8f0;
    --c-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 8px 24px rgba(15, 23, 42, 0.04);
    --c-primary: #2563eb;
    --c-purple: #7c3aed;
    --c-amber: #d97706;
    --c-teal: #0d9488;
}

.pc-pro .content-area {
    background: var(--c-bg);
    padding: 22px 22px 40px;
    min-height: calc(100vh - 70px);
}

.pc-pro .pc-hero {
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

.pc-pro .pc-hero::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #7c3aed, #2563eb);
}

.pc-pro .pc-hero__icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #ede9fe, #dbeafe);
    color: #5b21b6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

.pc-pro .pc-hero__text h1 {
    margin: 0 0 6px;
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--c-text);
}

.pc-pro .pc-hero__text p {
    margin: 0;
    color: var(--c-muted);
    font-size: 0.9rem;
    max-width: 560px;
}

.pc-pro .pc-hero__left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.pc-pro .pc-hero__stats {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.pc-pro .pc-stat {
    background: #f8fafc;
    border: 1px solid var(--c-border);
    border-radius: 10px;
    padding: 10px 14px;
    min-width: 110px;
}

.pc-pro .pc-stat span {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.pc-pro .pc-stat strong {
    display: block;
    margin-top: 2px;
    font-size: 0.92rem;
    color: var(--c-text);
}

.pc-pro .pc-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.pc-pro .pc-card {
    background: var(--c-card);
    border: 1px solid var(--c-border);
    border-radius: 14px;
    box-shadow: var(--c-shadow);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    position: relative;
}

.pc-pro .pc-card__head {
    padding: 18px 20px 14px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}

.pc-pro .pc-card__title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.pc-pro .pc-card__icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.pc-pro .pc-card--bg .pc-card__icon {
    background: #ede9fe;
    color: #6d28d9;
}

.pc-pro .pc-card--logo .pc-card__icon {
    background: #dbeafe;
    color: #1d4ed8;
}

.pc-pro .pc-card--ads .pc-card__icon {
    background: #fef3c7;
    color: #b45309;
}

.pc-pro .pc-card__title {
    margin: 0 0 3px;
    font-size: 0.98rem;
    font-weight: 700;
    color: var(--c-text);
}

.pc-pro .pc-card__desc {
    margin: 0;
    font-size: 0.78rem;
    color: var(--c-muted);
    line-height: 1.45;
}

.pc-pro .pc-badge {
    font-size: 0.68rem;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 999px;
    white-space: nowrap;
}

.pc-pro .pc-badge--ok {
    background: #dcfce7;
    color: #15803d;
}

.pc-pro .pc-badge--empty {
    background: #f1f5f9;
    color: #64748b;
}

.pc-pro .pc-card__body {
    padding: 18px 20px 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.pc-pro .pc-preview {
    border: 2px dashed var(--c-border);
    border-radius: 12px;
    background: #fafbfc;
    min-height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 14px;
    margin-bottom: 16px;
    position: relative;
    overflow: hidden;
    transition: border-color 0.2s ease;
}

.pc-pro .pc-card:hover .pc-preview {
    border-color: #cbd5e1;
}

.pc-pro .pc-preview img {
    max-width: 100%;
    max-height: 160px;
    width: auto;
    height: auto;
    border-radius: 8px;
    object-fit: contain;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
}

.pc-pro .pc-preview__empty {
    text-align: center;
    color: var(--c-muted);
}

.pc-pro .pc-preview__empty i {
    font-size: 1.6rem;
    opacity: 0.45;
    margin-bottom: 8px;
    display: block;
}

.pc-pro .pc-preview__empty span {
    font-size: 0.8rem;
    font-weight: 600;
}

.pc-pro .pc-upload {
    position: relative;
    margin-bottom: 16px;
}

.pc-pro .pc-upload input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
    z-index: 2;
}

.pc-pro .pc-upload__box {
    border: 1px solid var(--c-border);
    border-radius: 10px;
    padding: 14px 16px;
    background: #fff;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.15s ease;
}

.pc-pro .pc-upload:hover .pc-upload__box {
    border-color: #93c5fd;
    background: #f8fbff;
}

.pc-pro .pc-upload__icon {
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

.pc-pro .pc-upload__text strong {
    display: block;
    font-size: 0.82rem;
    color: var(--c-text);
    margin-bottom: 2px;
}

.pc-pro .pc-upload__text small {
    font-size: 0.74rem;
    color: var(--c-muted);
}

.pc-pro .pc-save {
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

.pc-pro .pc-save:hover {
    transform: translateY(-1px);
}

.pc-pro .pc-card--bg .pc-save {
    background: linear-gradient(135deg, #7c3aed, #6d28d9);
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25);
}

.pc-pro .pc-card--logo .pc-save {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.pc-pro .pc-card--ads .pc-save {
    background: linear-gradient(135deg, #d97706, #b45309);
    box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25);
}

.pc-pro .pc-tip {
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

.pc-pro .pc-tip i {
    color: var(--c-primary);
    font-size: 1.1rem;
    margin-top: 2px;
}

.pc-pro .pc-tip p {
    margin: 0;
    font-size: 0.84rem;
    color: var(--c-muted);
    line-height: 1.55;
}

.pc-pro .pc-tip strong {
    color: var(--c-text);
}

@media (max-width: 1199px) {
    .pc-pro .pc-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767px) {
    .pc-pro .pc-hero__left {
        flex-direction: column;
        align-items: flex-start;
    }

    .pc-pro .pc-hero {
        padding: 20px;
    }
}
</style>
@endsection

@section('content')
@php
    $items = [
        [
            'key'   => 'photo_card',
            'class' => 'pc-card--bg',
            'icon'  => 'fas fa-image',
            'title' => __('Photo Card Background'),
            'desc'  => __('Full card background image behind news content.'),
            'file'  => $data->photo_card,
        ],
        [
            'key'   => 'photo_card_logo',
            'class' => 'pc-card--logo',
            'icon'  => 'fas fa-id-badge',
            'title' => __('Photo Card Logo'),
            'desc'  => __('Brand logo displayed on the generated photo card.'),
            'file'  => $data->photo_card_logo,
        ],
        [
            'key'   => 'photo_card_ads',
            'class' => 'pc-card--ads',
            'icon'  => 'fas fa-ad',
            'title' => __('Photo Card Ads'),
            'desc'  => __('Advertisement banner shown on the photo card.'),
            'file'  => $data->photo_card_ads,
        ],
    ];
    $uploadedCount = collect($items)->filter(fn ($i) => !empty($i['file']))->count();
@endphp

<div class="content-area pc-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Photo Card Settings') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.photoCard') }}">{{ __('Photo Card') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="pc-hero">
        <div class="pc-hero__left">
            <div class="pc-hero__icon"><i class="fas fa-id-card"></i></div>
            <div class="pc-hero__text">
                <h1>{{ __('Photo Card Settings') }}</h1>
                <p>{{ __('Upload and manage background, logo and advertisement images used when visitors generate news photo cards.') }}</p>
            </div>
        </div>
        <div class="pc-hero__stats">
            <div class="pc-stat">
                <span>{{ __('Uploaded') }}</span>
                <strong>{{ $uploadedCount }}/3</strong>
            </div>
            <div class="pc-stat">
                <span>{{ __('Card Size') }}</span>
                <strong>360 × 360</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <div class="pc-grid">
        @foreach($items as $item)
            @php
                $imgUrl = $item['file']
                    ? asset('assets/images/logo/'.$item['file'])
                    : asset('assets/images/noimage.png');
                $hasFile = !empty($item['file']);
            @endphp
            <div class="pc-card {{ $item['class'] }}">
                <div class="pc-card__head">
                    <div class="pc-card__title-wrap">
                        <div class="pc-card__icon"><i class="{{ $item['icon'] }}"></i></div>
                        <div>
                            <h3 class="pc-card__title">{{ $item['title'] }}</h3>
                            <p class="pc-card__desc">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    <span class="pc-badge {{ $hasFile ? 'pc-badge--ok' : 'pc-badge--empty' }}">
                        {{ $hasFile ? __('Uploaded') : __('Not Set') }}
                    </span>
                </div>

                <div class="pc-card__body">
                    <form class="pc-form" id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="pc-preview">
                            @if($hasFile)
                                <img src="{{ $imgUrl }}" alt="{{ $item['title'] }}">
                            @else
                                <div class="pc-preview__empty">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>{{ __('No image uploaded yet') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="pc-upload">
                            <input type="file" name="{{ $item['key'] }}" accept="image/jpeg,image/jpg,image/png,image/svg+xml,image/webp">
                            <div class="pc-upload__box">
                                <div class="pc-upload__icon"><i class="fas fa-upload"></i></div>
                                <div class="pc-upload__text">
                                    <strong>{{ __('Choose Image') }}</strong>
                                    <small>JPG, PNG, SVG — {{ __('max 4MB') }}</small>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="pc-save">
                            <i class="fas fa-save"></i> {{ __('Save') }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pc-tip">
        <i class="fas fa-info-circle"></i>
        <p>
            <strong>{{ __('Tip:') }}</strong>
            {{ __('Background covers the full card area. Logo appears at the center-bottom of the card. Ads banner is shown at the bottom section. Save each section separately after choosing a file.') }}
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    document.querySelectorAll('.pc-upload input[type="file"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (!input.files || !input.files[0]) return;

            var preview = input.closest('.pc-card__body').querySelector('.pc-preview');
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

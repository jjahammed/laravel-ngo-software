@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
<style>
.gs-pro .ed-preview {
    border: 1px solid var(--c-border);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 18px;
    background: #fff;
}

.gs-pro .ed-preview__label {
    padding: 8px 14px;
    background: #f8fafc;
    border-bottom: 1px solid var(--c-border);
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.gs-pro .ed-preview__body {
    padding: 18px 20px;
    color: #333;
    font-size: 0.92rem;
    line-height: 1.9;
}

.gs-pro .ed-preview__body p {
    margin: 0;
}

.gs-pro .gs-hero--editorial::before {
    background: linear-gradient(180deg, #7c3aed, #4338ca);
}

.gs-pro .gs-hero--editorial .gs-hero__icon {
    background: linear-gradient(135deg, #ede9fe, #e0e7ff);
    color: #6d28d9;
}

.gs-pro .gs-card__icon--violet {
    background: #ede9fe;
    color: #6d28d9;
}

.gs-pro .gs-save--violet {
    background: linear-gradient(135deg, #7c3aed, #6d28d9);
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.25);
}
</style>
@endsection

@section('content')
<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Editor & Publisher') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.editorial') }}">{{ __('Editor & Publisher') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--editorial">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-user-edit"></i></div>
            <div class="gs-hero__text">
                <h1>{{ __('Editor & Publisher') }}</h1>
                <p>{{ __('Manage editorial team names shown in the website footer Editorial section.') }}</p>
            </div>
        </div>
        <div class="gs-hero__stats">
            <div class="gs-stat">
                <span>{{ __('Fields') }}</span>
                <strong>3/3</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <div class="gs-wrap">
        <div class="gs-card">
            <div class="gs-card__head">
                <div class="gs-card__title-wrap">
                    <div class="gs-card__icon gs-card__icon--violet"><i class="fas fa-newspaper"></i></div>
                    <div>
                        <h3 class="gs-card__title">{{ __('Editorial Team') }}</h3>
                        <p class="gs-card__desc">{{ __('Names displayed under Editorial in the frontend footer.') }}</p>
                    </div>
                </div>
            </div>

            <div class="gs-card__body">
                <form id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST">
                    @csrf

                    <div class="ed-preview">
                        <div class="ed-preview__label">{{ __('Footer Preview') }}</div>
                        <div class="ed-preview__body">
                            <p><strong>{{ __('Editor and Publisher') }} :</strong> <span id="previewPublisher">{{ $data->editor_publisher ?: __('Sompadok & Prokasok') }}</span></p>
                            <p><strong>{{ __('Executive Editor') }} :</strong> <span id="previewExecutive">{{ $data->executive_editor ?: __('Nirbahi Sompadok') }}</span></p>
                            <p><strong>{{ __('Message editor') }} :</strong> <span id="previewNews">{{ $data->news_editor ?: __('Barta Sompadok') }}</span></p>
                        </div>
                    </div>

                    <div class="gs-field">
                        <label>{{ __('Editor and Publisher') }}</label>
                        <input type="text" name="editor_publisher" id="editorPublisher" value="{{ $data->editor_publisher }}" placeholder="{{ __('Sompadok & Prokasok') }}">
                    </div>

                    <div class="gs-field">
                        <label>{{ __('Executive Editor') }}</label>
                        <input type="text" name="executive_editor" id="executiveEditor" value="{{ $data->executive_editor }}" placeholder="{{ __('Nirbahi Sompadok') }}">
                    </div>

                    <div class="gs-field">
                        <label>{{ __('Message editor') }}</label>
                        <input type="text" name="news_editor" id="newsEditor" value="{{ $data->news_editor }}" placeholder="{{ __('Barta Sompadok') }}">
                    </div>

                    <button type="submit" class="gs-save gs-save--violet">
                        <i class="fas fa-save"></i> {{ __('Save Editorial') }}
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
    var fields = [
        { input: 'editorPublisher', preview: 'previewPublisher', fallback: @json(__('Sompadok & Prokasok')) },
        { input: 'executiveEditor', preview: 'previewExecutive', fallback: @json(__('Nirbahi Sompadok')) },
        { input: 'newsEditor', preview: 'previewNews', fallback: @json(__('Barta Sompadok')) }
    ];

    fields.forEach(function (item) {
        var input = document.getElementById(item.input);
        var preview = document.getElementById(item.preview);
        if (!input || !preview) return;

        input.addEventListener('input', function () {
            preview.textContent = input.value.trim() !== '' ? input.value : item.fallback;
        });
    });
})();
</script>
@endsection

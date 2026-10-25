@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
<style>
.gs-pro .ct-preview {
    border: 1px solid var(--c-border);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 18px;
    background: #212121;
}

.gs-pro .ct-preview__label {
    padding: 8px 14px;
    background: #f8fafc;
    border-bottom: 1px solid var(--c-border);
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.gs-pro .ct-preview__body {
    padding: 18px 20px;
    color: #fff;
    font-size: 0.92rem;
    line-height: 1.9;
}

.gs-pro .ct-preview__body p {
    margin: 0;
}

.gs-pro .gs-hero--contact::before {
    background: linear-gradient(180deg, #0891b2, #2563eb);
}

.gs-pro .gs-hero--contact .gs-hero__icon {
    background: linear-gradient(135deg, #cffafe, #dbeafe);
    color: #0e7490;
}

.gs-pro .gs-card__icon--cyan {
    background: #cffafe;
    color: #0e7490;
}

.gs-pro .gs-save--cyan {
    background: linear-gradient(135deg, #0891b2, #0e7490);
    box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);
}
</style>
@endsection

@section('content')
<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Contact') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.contact') }}">{{ __('Contact') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--contact">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-address-book"></i></div>
            <div class="gs-hero__text">
                <h1>{{ __('Contact Information') }}</h1>
                <p>{{ __('Manage office address, email and mobile number shown in the website footer.') }}</p>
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
                    <div class="gs-card__icon gs-card__icon--cyan"><i class="fas fa-building"></i></div>
                    <div>
                        <h3 class="gs-card__title">{{ __('Footer Contact Details') }}</h3>
                        <p class="gs-card__desc">{{ __('These details appear under the Office section in the frontend footer.') }}</p>
                    </div>
                </div>
            </div>

            <div class="gs-card__body">
                <form id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST">
                    @csrf

                    <div class="ct-preview">
                        <div class="ct-preview__label">{{ __('Footer Preview') }}</div>
                        <div class="ct-preview__body">
                            <p><strong>{{ __('Office') }} :</strong> <span id="previewAddress">{{ $data->contact_address ?: __('Office Address') }}</span></p>
                            <p><strong>{{ __('Email') }} :</strong> <span id="previewEmail">{{ $data->email ?: 'info@example.com' }}</span></p>
                            <p><strong>{{ __('Mob') }} :</strong> <span id="previewPhone">{{ $data->contact_phone ?: __('Mobile Number') }}</span></p>
                        </div>
                    </div>

                    <div class="gs-field">
                        <label>{{ __('Office Address') }}</label>
                        <textarea name="contact_address" id="contactAddress" rows="3" placeholder="{{ __('Write office address...') }}">{{ $data->contact_address }}</textarea>
                    </div>

                    <div class="gs-field-row">
                        <div class="gs-field">
                            <label>{{ __('Email') }} *</label>
                            <input type="email" name="email" id="contactEmail" value="{{ $data->email }}" placeholder="info@example.com" required>
                        </div>
                        <div class="gs-field">
                            <label>{{ __('Mobile Number') }}</label>
                            <input type="text" name="contact_phone" id="contactPhone" value="{{ $data->contact_phone }}" placeholder="{{ __('Mobile Number') }}">
                        </div>
                    </div>

                    <button type="submit" class="gs-save gs-save--cyan">
                        <i class="fas fa-save"></i> {{ __('Save Contact') }}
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
    var address = document.getElementById('contactAddress');
    var email = document.getElementById('contactEmail');
    var phone = document.getElementById('contactPhone');
    var previewAddress = document.getElementById('previewAddress');
    var previewEmail = document.getElementById('previewEmail');
    var previewPhone = document.getElementById('previewPhone');
    var fallbackAddress = @json(__('Office Address'));
    var fallbackPhone = @json(__('Mobile Number'));

    if (address && previewAddress) {
        address.addEventListener('input', function () {
            previewAddress.textContent = address.value.trim() !== '' ? address.value : fallbackAddress;
        });
    }

    if (email && previewEmail) {
        email.addEventListener('input', function () {
            previewEmail.textContent = email.value.trim() !== '' ? email.value : 'info@example.com';
        });
    }

    if (phone && previewPhone) {
        phone.addEventListener('input', function () {
            previewPhone.textContent = phone.value.trim() !== '' ? phone.value : fallbackPhone;
        });
    }
})();
</script>
@endsection

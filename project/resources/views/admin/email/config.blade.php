@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
@include('admin.email.partials.email-pro-styles')
@endsection

@section('content')
<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">ইমেইল সেটিংস</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="javascript:;">ইমেইল সেটিংস</a></li>
                    <li><a href="{{ route('admin.email.config') }}">SMTP কনফিগারেশন</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--email">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-envelope-open-text"></i></div>
            <div class="gs-hero__text">
                <h1>SMTP ইমেইল সেটিংস</h1>
                <p>সাইট থেকে ইমেইল পাঠানোর জন্য SMTP সার্ভার কনফিগার করুন। সঠিক সেটিং দিলে নিউজলেটার, নোটিফিকেশন ও যোগাযোগ মেইল সঠিকভাবে কাজ করবে।</p>
            </div>
        </div>
        <div class="gs-hero__stats">
            <div class="gs-stat">
                <span>SMTP স্ট্যাটাস</span>
                <strong>{{ (int) $data->is_smtp === 1 ? 'চালু' : 'বন্ধ' }}</strong>
            </div>
            <div class="gs-stat">
                <span>Driver</span>
                <strong>{{ $data->driver ?: 'smtp' }}</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style=""></div>

    <div class="gs-wrap">
        <form id="geniusform" action="{{ route('admin.generalsettings.update') }}" method="POST">
            @csrf
            <input type="hidden" name="is_smtp" id="is_smtp" value="{{ (int) $data->is_smtp }}">

            <div class="gs-card">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--email"><i class="fas fa-paper-plane"></i></div>
                        <div>
                            <h3 class="gs-card__title">ইমেইল কনফিগারেশন</h3>
                            <p class="gs-card__desc">SMTP সার্ভার, লগইন ও প্রেরকের তথ্য এক জায়গায় সেট করুন</p>
                        </div>
                    </div>
                </div>

                <div class="gs-card__body">
                    <div class="em-preview">
                        <div class="em-preview__label">প্রেরক প্রিভিউ</div>
                        <div class="em-preview__body">
                            <p><strong>From Name:</strong> <span class="em-preview__from" id="previewFromName">{{ $data->from_name ?: 'আপনার সাইট' }}</span></p>
                            <p><strong>From Email:</strong> <span id="previewFromEmail">{{ $data->from_email ?: 'noreply@example.com' }}</span></p>
                            <p><strong>SMTP Host:</strong> <span id="previewHost">{{ $data->smtp_host ?: 'smtp.example.com' }}</span></p>
                        </div>
                    </div>

                    <div class="gs-toggle-row">
                        <div>
                            <strong>SMTP চালু করুন</strong>
                            <small>বন্ধ থাকলে সাইট থেকে কোনো ইমেইল পাঠানো হবে না</small>
                        </div>
                        <label class="gs-switch">
                            <input type="checkbox" id="is_smtp_toggle" {{ (int) $data->is_smtp === 1 ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text" id="is_smtp_label">{{ (int) $data->is_smtp === 1 ? 'চালু' : 'বন্ধ' }}</span>
                        </label>
                    </div>

                    <div class="em-section">
                        <h4 class="em-section__title"><i class="fas fa-server"></i> সার্ভার তথ্য</h4>
                        <div class="gs-field-row">
                            <div class="gs-field">
                                <label>Driver *</label>
                                <input type="text" name="driver" value="{{ $data->driver }}" placeholder="smtp" required>
                                <small>সাধারণত <code>smtp</code></small>
                            </div>
                            <div class="gs-field">
                                <label>SMTP Host *</label>
                                <input type="text" name="smtp_host" id="smtpHost" value="{{ $data->smtp_host }}" placeholder="smtp.gmail.com" required>
                            </div>
                        </div>
                        <div class="gs-field-row">
                            <div class="gs-field">
                                <label>SMTP Port *</label>
                                <input type="text" name="smtp_port" value="{{ $data->smtp_port }}" placeholder="587" required>
                                <small>TLS: 587 | SSL: 465</small>
                            </div>
                            <div class="gs-field">
                                <label>Encryption *</label>
                                <input type="text" name="email_encryption" value="{{ $data->email_encryption }}" placeholder="tls" required>
                                <small>tls বা ssl</small>
                            </div>
                        </div>
                    </div>

                    <div class="em-section">
                        <h4 class="em-section__title"><i class="fas fa-key"></i> লগইন তথ্য</h4>
                        <div class="gs-field-row">
                            <div class="gs-field">
                                <label>SMTP Username *</label>
                                <input type="text" name="smtp_user" value="{{ $data->smtp_user }}" placeholder="your@email.com" required>
                            </div>
                            <div class="gs-field">
                                <label>SMTP Password *</label>
                                <input type="password" name="smtp_pass" value="{{ $data->smtp_pass }}" placeholder="••••••••" required>
                            </div>
                        </div>
                    </div>

                    <div class="em-section">
                        <h4 class="em-section__title"><i class="fas fa-user-tag"></i> প্রেরক তথ্য</h4>
                        <div class="gs-field-row">
                            <div class="gs-field">
                                <label>From Name *</label>
                                <input type="text" name="from_name" id="fromName" value="{{ $data->from_name }}" placeholder="আপনার সাইটের নাম" required>
                            </div>
                            <div class="gs-field">
                                <label>From Email *</label>
                                <input type="email" name="from_email" id="fromEmail" value="{{ $data->from_email }}" placeholder="noreply@yoursite.com" required>
                            </div>
                        </div>
                    </div>

                    <div class="gs-alert">
                        <strong>Gmail টিপ:</strong> Host <code>smtp.gmail.com</code>, Port <code>587</code>, Encryption <code>tls</code> —
                        2-Step Verification চালু থাকলে App Password ব্যবহার করুন।
                    </div>
                </div>
            </div>

            <div class="gs-foot">
                <button type="submit" class="gs-save gs-save--email addProductSubmit-btn">
                    <i class="fas fa-save"></i> সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var toggle = document.getElementById('is_smtp_toggle');
    var hidden = document.getElementById('is_smtp');
    var label = document.getElementById('is_smtp_label');
    var fromName = document.getElementById('fromName');
    var fromEmail = document.getElementById('fromEmail');
    var smtpHost = document.getElementById('smtpHost');
    var previewFromName = document.getElementById('previewFromName');
    var previewFromEmail = document.getElementById('previewFromEmail');
    var previewHost = document.getElementById('previewHost');

    if (toggle && hidden) {
        toggle.addEventListener('change', function () {
            hidden.value = toggle.checked ? '1' : '0';
            if (label) {
                label.textContent = toggle.checked ? 'চালু' : 'বন্ধ';
            }
        });
    }

    if (fromName && previewFromName) {
        fromName.addEventListener('input', function () {
            previewFromName.textContent = fromName.value.trim() || 'আপনার সাইট';
        });
    }

    if (fromEmail && previewFromEmail) {
        fromEmail.addEventListener('input', function () {
            previewFromEmail.textContent = fromEmail.value.trim() || 'noreply@example.com';
        });
    }

    if (smtpHost && previewHost) {
        smtpHost.addEventListener('input', function () {
            previewHost.textContent = smtpHost.value.trim() || 'smtp.example.com';
        });
    }
})();
</script>
@endsection

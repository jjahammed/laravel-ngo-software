@extends('layouts.admin')

@section('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
.cd-pro {
    --cd-bg: #f0f4f8;
    --cd-card: #ffffff;
    --cd-text: #0f172a;
    --cd-muted: #64748b;
    --cd-border: #e2e8f0;
    --cd-primary: #4f46e5;
    --cd-success: #059669;
    --cd-danger: #dc2626;
    font-family: 'Inter', system-ui, sans-serif;
}

.cd-pro.content-area {
    background: var(--cd-bg);
    padding: 24px;
    min-height: calc(100vh - 70px);
}

.cd-pro .cd-page-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.cd-pro .cd-page-head h3 {
    margin: 0;
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--cd-text);
    letter-spacing: -0.02em;
}

.cd-pro .cd-live-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.cd-pro .cd-live-badge--on {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
}

.cd-pro .cd-live-badge--off {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}

.cd-pro .cd-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    position: relative;
}

.cd-pro .cd-live-dot--on {
    background: #10b981;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5);
    animation: cdPulse 2s infinite;
}

.cd-pro .cd-live-dot--off { background: #ef4444; }

@keyframes cdPulse {
    0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.45); }
    70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
    100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

@keyframes cdShimmer {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.cd-pro .cd-hero {
    border-radius: 20px;
    padding: 42px 36px;
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
    margin-bottom: 22px;
    box-shadow: 0 20px 40px -12px rgba(15, 23, 42, 0.25);
}

.cd-pro .cd-hero--valid {
    background: linear-gradient(-45deg, #059669, #10b981, #047857, #34d399);
    background-size: 300% 300%;
    animation: cdShimmer 8s ease infinite;
}

.cd-pro .cd-hero--invalid {
    background: linear-gradient(-45deg, #b91c1c, #ef4444, #dc2626, #f87171);
    background-size: 300% 300%;
    animation: cdShimmer 8s ease infinite;
}

.cd-pro .cd-hero__bg-icon {
    position: absolute;
    right: -30px;
    bottom: -40px;
    font-size: 220px;
    opacity: 0.12;
    transform: rotate(-12deg);
}

.cd-pro .cd-hero__icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 16px;
    border-radius: 20px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    border: 1px solid rgba(255,255,255,0.25);
}

.cd-pro .cd-hero h2 {
    font-size: 1.65rem;
    font-weight: 800;
    margin-bottom: 8px;
}

.cd-pro .cd-hero p {
    margin: 0;
    opacity: 0.92;
    font-size: 0.95rem;
    max-width: 520px;
    margin-inline: auto;
}

.cd-pro .cd-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 22px;
}

.cd-pro .cd-stat {
    background: var(--cd-card);
    border: 1px solid var(--cd-border);
    border-radius: 14px;
    padding: 16px 18px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    transition: transform 0.2s, box-shadow 0.2s;
}

.cd-pro .cd-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
}

.cd-pro .cd-stat__label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--cd-muted);
    margin-bottom: 8px;
}

.cd-pro .cd-stat__value {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--cd-text);
}

.cd-pro .cd-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
}

.cd-pro .cd-chip--green { background: #ecfdf5; color: #047857; }
.cd-pro .cd-chip--blue { background: #eff6ff; color: #1d4ed8; }
.cd-pro .cd-chip--red { background: #fef2f2; color: #b91c1c; }
.cd-pro .cd-chip--amber { background: #fffbeb; color: #b45309; }

.cd-pro .cd-card {
    background: var(--cd-card);
    border: 1px solid var(--cd-border);
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    height: 100%;
    overflow: hidden;
    transition: box-shadow 0.25s;
}

.cd-pro .cd-card:hover { box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08); }

.cd-pro .cd-card__head {
    padding: 18px 22px;
    border-bottom: 1px solid #f1f5f9;
    font-weight: 700;
    font-size: 0.95rem;
    color: var(--cd-text);
    display: flex;
    align-items: center;
    gap: 10px;
}

.cd-pro .cd-card__head i {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
}

.cd-pro .cd-card__head i.icon-blue { background: #eff6ff; color: #2563eb; }
.cd-pro .cd-card__head i.icon-purple { background: #f5f3ff; color: #7c3aed; }

.cd-pro .cd-card__body { padding: 22px; }

.cd-pro .cd-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px dashed #e8edf3;
    flex-wrap: wrap;
}

.cd-pro .cd-row:last-child { border-bottom: 0; padding-bottom: 0; }

.cd-pro .cd-row__label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--cd-muted);
}

.cd-pro .cd-row__value {
    font-weight: 600;
    color: var(--cd-text);
    font-size: 0.92rem;
}

.cd-pro .cd-key-box {
    margin-top: 8px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.cd-pro .cd-key-box code {
    font-family: ui-monospace, monospace;
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--cd-primary);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    flex: 1;
    background: none;
    padding: 0;
}

.cd-pro .cd-copy-btn {
    border: 1px solid var(--cd-border);
    background: #fff;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    cursor: pointer;
    color: var(--cd-muted);
    transition: all 0.2s;
    flex-shrink: 0;
}

.cd-pro .cd-copy-btn:hover {
    color: var(--cd-primary);
    border-color: #c7d2fe;
    background: #eef2ff;
}

.cd-pro .cd-vendor {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px;
    background: #f8fafc;
    border-radius: 12px;
    margin-bottom: 18px;
    border: 1px solid #f1f5f9;
}

.cd-pro .cd-vendor img {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    object-fit: cover;
    border: 2px solid #e0e7ff;
}

.cd-pro .cd-contact {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    color: var(--cd-text);
    font-size: 0.9rem;
    font-weight: 500;
}

.cd-pro .cd-contact__icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #eff6ff;
    color: var(--cd-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.cd-pro .cd-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px 16px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.88rem;
    text-decoration: none;
    transition: all 0.2s;
    margin-bottom: 10px;
    border: none;
}

.cd-pro .cd-action--wa {
    background: linear-gradient(135deg, #25D366, #1ebe5d);
    color: #fff;
    box-shadow: 0 6px 16px rgba(37, 211, 102, 0.25);
}

.cd-pro .cd-action--wa:hover { color: #fff; transform: translateY(-1px); }

.cd-pro .cd-action--outline {
    background: #fff;
    color: #334155;
    border: 1px solid var(--cd-border);
}

.cd-pro .cd-action--outline:hover {
    background: #f8fafc;
    color: var(--cd-text);
}

.cd-pro .cd-action--primary {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    box-shadow: 0 6px 16px rgba(79, 70, 229, 0.22);
}

.cd-pro .cd-action--primary:hover { color: #fff; transform: translateY(-1px); }

.cd-pro .cd-footer {
    text-align: center;
    margin-top: 28px;
    font-size: 0.78rem;
    color: #94a3b8;
}

@media (max-width: 768px) {
    .cd-pro .cd-stats { grid-template-columns: 1fr; }
    .cd-pro .cd-hero { padding: 32px 20px; }
}
</style>
@endsection

@section('content')
@php
    $isValid = isset($licenseData['status']) && $licenseData['status'] === 'valid';
    $expiryRaw = $licenseData['expiry_date'] ?? null;
    $isLifetime = $expiryRaw && strtolower(trim((string) $expiryRaw)) === 'lifetime';
    $expiryFormatted = null;
    if (!$isLifetime && !empty($expiryRaw)) {
        try {
            $expiryFormatted = \Carbon\Carbon::parse($expiryRaw)->format('d M, Y');
        } catch (\Exception $e) {
            $expiryFormatted = $expiryRaw;
        }
    }
    $licenseKey = env('LICENSE_KEY', 'NO_KEY_FOUND_IN_ENV');
    $cacheStatus = $cacheStatus ?? [];
    $displayScriptName = $scriptName ?? 'Newspaper';
    $displayVersion = $currentVersion ?? '1.0.0';
@endphp

<div class="content-area cd-pro" data-demo-page="license">
    <div class="container-fluid px-0">

        <div class="cd-page-head">
            <h3><i class="fas fa-shield-alt text-primary me-2"></i>{{ __('License Management') }}</h3>
            <span class="cd-live-badge {{ $isValid ? 'cd-live-badge--on' : 'cd-live-badge--off' }}">
                <span class="cd-live-dot {{ $isValid ? 'cd-live-dot--on' : 'cd-live-dot--off' }}"></span>
                {{ $isValid ? __('System Running') : __('System Blocked') }}
            </span>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">

                <div class="cd-hero {{ $isValid ? 'cd-hero--valid' : 'cd-hero--invalid' }}">
                    <i class="fas {{ $isValid ? 'fa-shield-alt' : 'fa-exclamation-triangle' }} cd-hero__bg-icon"></i>
                    <div class="cd-hero__icon">
                        <i class="fas {{ $isValid ? 'fa-check' : 'fa-times' }}"></i>
                    </div>
                    <h2>{{ $isValid ? __('System Fully Activated') : __('License Invalid or Expired') }}</h2>
                    <p>{{ $displayScriptName }} — v{{ $displayVersion }}</p>
                    <p class="mb-0 mt-1">{{ $isValid ? __('Your application is running on a verified authorized license.') : __('Please contact support immediately to restore service.') }}</p>
                </div>

                <div class="cd-stats">
                    <div class="cd-stat">
                        <div class="cd-stat__label">{{ __('Script Name') }}</div>
                        <div class="cd-stat__value">
                            <span class="cd-chip cd-chip--blue"><i class="fas fa-box"></i> {{ $displayScriptName }}</span>
                        </div>
                    </div>
                    <div class="cd-stat">
                        <div class="cd-stat__label">{{ __('Version') }}</div>
                        <div class="cd-stat__value">
                            <span class="cd-chip cd-chip--blue"><i class="fas fa-code-branch"></i> v{{ $displayVersion }}</span>
                        </div>
                    </div>
                    <div class="cd-stat">
                        <div class="cd-stat__label">{{ __('License Status') }}</div>
                        <div class="cd-stat__value">
                            @if($isValid)
                                <span class="cd-chip cd-chip--green"><i class="fas fa-check"></i> {{ __('Active') }}</span>
                            @else
                                <span class="cd-chip cd-chip--red"><i class="fas fa-ban"></i> {{ __('Invalid') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="cd-stat">
                        <div class="cd-stat__label">{{ __('Expiry') }}</div>
                        <div class="cd-stat__value">
                            @if($isLifetime)
                                <span class="cd-chip cd-chip--green"><i class="fas fa-infinity"></i> {{ __('Lifetime') }}</span>
                            @elseif($expiryFormatted)
                                <span class="cd-chip cd-chip--blue"><i class="fas fa-calendar-alt"></i> {{ $expiryFormatted }}</span>
                            @else
                                <span class="cd-chip cd-chip--amber">{{ __('Unknown') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="cd-stat">
                        <div class="cd-stat__label">{{ __('Verification') }}</div>
                        <div class="cd-stat__value">
                            @if(!empty($cacheStatus['active']))
                                <span class="cd-chip cd-chip--blue"><i class="fas fa-bolt"></i> {{ __('Cached') }}</span>
                            @else
                                <span class="cd-chip cd-chip--amber"><i class="fas fa-sync"></i> {{ __('Live API') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="cd-card">
                            <div class="cd-card__head">
                                <i class="fas fa-server icon-blue"></i>
                                {{ __('Configuration Details') }}
                            </div>
                            <div class="cd-card__body">
                                <div class="cd-row">
                                    <div>
                                        <div class="cd-row__label">{{ __('Environment Host') }}</div>
                                        <div class="cd-row__value">{{ request()->getHost() }}</div>
                                    </div>
                                </div>
                                <div class="cd-row">
                                    <div>
                                        <div class="cd-row__label">{{ __('Registered Domain') }}</div>
                                        <div class="cd-row__value text-primary">{{ $licenseData['domain_name'] ?? $licenseData['domain'] ?? __('Unverified') }}</div>
                                    </div>
                                </div>
                                @if(!empty($cacheStatus['expires_at']))
                                    <div class="cd-row">
                                        <div>
                                            <div class="cd-row__label">{{ __('Cache Valid Until') }}</div>
                                            <div class="cd-row__value">{{ $cacheStatus['expires_at'] }}</div>
                                        </div>
                                    </div>
                                @endif
                                <div class="mt-3">
                                    <div class="cd-row__label mb-2">{{ __('License Key') }}</div>
                                    <div class="cd-key-box">
                                        <code id="licenseKeyText">{{ $licenseKey }}</code>
                                        <button type="button" class="cd-copy-btn" data-demo-strict-block="1" onclick="copyLicense()" title="{{ __('Copy') }}">
                                            <i class="far fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="cd-card">
                            <div class="cd-card__head">
                                <i class="fas fa-headset icon-purple"></i>
                                {{ __('Premium Support') }}
                            </div>
                            <div class="cd-card__body">
                                <div class="cd-vendor">
                                    <img src="https://www.creativedesign.com.bd/assets/images/1766157302fav.png" alt="Creative Design">
                                    <div>
                                        <h6 class="fw-bold mb-0">Creative Design BD</h6>
                                        <small class="text-muted">{{ __('Official Vendor') }}</small>
                                    </div>
                                </div>
                                <div class="cd-contact">
                                    <div class="cd-contact__icon"><i class="fas fa-envelope"></i></div>
                                    info@creativedesign.com.bd
                                </div>
                                <div class="cd-contact">
                                    <div class="cd-contact__icon"><i class="fas fa-globe"></i></div>
                                    www.creativedesign.com.bd
                                </div>
                                <div class="mt-3">
                                    <a href="https://wa.me/8801849832178" target="_blank" class="cd-action cd-action--wa">
                                        <i class="fab fa-whatsapp"></i> {{ __('Chat on WhatsApp') }}
                                    </a>
                                    <a href="https://creativedesign.com.bd/user/support-tickets" target="_blank" class="cd-action cd-action--outline">
                                        <i class="fas fa-ticket-alt"></i> {{ __('Open Support Ticket') }}
                                    </a>
                                    <a href="{{ route('admin.license.check') }}" class="cd-action cd-action--primary" data-demo-strict-block="1">
                                        <i class="fas fa-sync-alt"></i> {{ __('Recheck License') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cd-footer">
                    <i class="fas fa-lock me-1"></i> {{ __('Secured by Creative Design Licensing System v2.0') }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function copyLicense() {
    if (window.DEMO_MODE) {
        if (typeof window.showDemoPopup === 'function') {
            window.showDemoPopup();
        }
        return;
    }
    const keyText = document.getElementById('licenseKeyText').innerText.trim();
    navigator.clipboard.writeText(keyText).then(function () {
        const btn = document.querySelector('.cd-copy-btn');
        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        setTimeout(function () { btn.innerHTML = '<i class="far fa-copy"></i>'; }, 2000);
    });
}
</script>
@endsection

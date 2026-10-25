@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
@php
    $isOn = !empty($settings['enabled']);
    $hasKeys = !empty($settings['vapid_public_key']) && !empty($settings['vapid_private_key']);
    $isReady = $isOn && $hasKeys;
@endphp
<style>
.wp-pro { --wp-accent: #7c3aed; --wp-accent-2: #6366f1; }

.wp-pro .sm-banner {
    background: linear-gradient(135deg, #4c1d95 0%, #6d28d9 42%, #6366f1 100%);
}

.wp-pro .sm-step__num {
    background: #ede9fe;
    color: #6d28d9;
}

.wp-pro .sm-nav button.active {
    background: linear-gradient(135deg, #f5f3ff, #ede9fe);
    border-color: #c4b5fd;
    box-shadow: 0 1px 2px rgba(124, 58, 237, 0.1);
}

.wp-pro .sm-token-input-box:focus-within {
    border-color: #a78bfa;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
}

.wp-pro .sm-token-input-box__btn:hover {
    background: #f5f3ff;
    color: #6d28d9;
}

.wp-pro .gs-save--webpush {
    background: linear-gradient(135deg, #7c3aed, #6366f1);
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.28);
}

.wp-pro .wp-generate-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #c4b5fd;
    background: #f5f3ff;
    color: #6d28d9;
    border-radius: 10px;
    padding: 10px 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
}

.wp-pro .wp-generate-btn:hover {
    background: #ede9fe;
    border-color: #a78bfa;
}

.wp-pro .wp-info-card {
    border-radius: 12px;
    padding: 14px 16px;
    font-size: 0.84rem;
    line-height: 1.65;
    margin-bottom: 18px;
}

.wp-pro .wp-info-card--warn {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
}

.wp-pro .wp-info-card--ok {
    background: #ecfdf5;
    border: 1px solid #bbf7d0;
    color: #166534;
}

.wp-pro .wp-preview {
    border: 1px solid var(--c-border);
    border-radius: 14px;
    overflow: hidden;
    background: #fff;
}

.wp-pro .wp-preview__head {
    padding: 10px 14px;
    background: #f8fafc;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--c-muted);
}

.wp-pro .wp-preview__body {
    padding: 16px;
    display: flex;
    gap: 12px;
    align-items: flex-start;
}

.wp-pro .wp-preview__icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #ede9fe;
    color: #6d28d9;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
}

.wp-pro .wp-preview__content strong {
    display: block;
    font-size: 0.88rem;
    color: var(--c-text);
    margin-bottom: 4px;
}

.wp-pro .wp-preview__content span {
    display: block;
    font-size: 0.8rem;
    color: var(--c-muted);
    line-height: 1.5;
}

.wp-pro .wp-key-input {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.82rem;
    word-break: break-all;
}

/* sm-pro shared layout (matches social-media page) */
.sm-pro .sm-banner {
    position: relative;
    overflow: hidden;
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.12);
    color: #fff;
    padding: 28px 30px;
    margin-bottom: 22px;
    box-shadow: 0 18px 40px rgba(76, 29, 149, 0.22);
}

.sm-pro .sm-banner::after {
    content: '';
    position: absolute;
    right: -40px;
    top: -40px;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
    pointer-events: none;
}

.sm-pro .sm-banner__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    position: relative;
    z-index: 1;
}

.sm-pro .sm-banner__title {
    display: flex;
    align-items: center;
    gap: 16px;
}

.sm-pro .sm-banner__icon {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: rgba(255,255,255,0.14);
    backdrop-filter: blur(8px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
}

.sm-pro .sm-banner__title h1 {
    margin: 0 0 6px;
    font-size: 1.55rem;
    font-weight: 800;
    color: #fff;
}

.sm-pro .sm-banner__title p {
    margin: 0;
    max-width: 620px;
    font-size: 0.92rem;
    line-height: 1.65;
    color: rgba(255,255,255,0.82);
}

.sm-pro .sm-banner__chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 18px;
    position: relative;
    z-index: 1;
}

.sm-pro .sm-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
    border: 1px solid rgba(255,255,255,0.18);
    background: rgba(255,255,255,0.1);
    color: #fff;
}

.sm-pro .sm-chip--ok { background: rgba(34,197,94,0.18); border-color: rgba(34,197,94,0.35); }
.sm-pro .sm-chip--warn { background: rgba(251,191,36,0.18); border-color: rgba(251,191,36,0.35); }
.sm-pro .sm-chip--muted { background: rgba(255,255,255,0.08); }

.sm-pro .sm-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(90px, 1fr));
    gap: 10px;
    position: relative;
    z-index: 1;
}

.sm-pro .sm-stat {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 14px;
    padding: 12px 14px;
    text-align: center;
}

.sm-pro .sm-stat span {
    display: block;
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    opacity: 0.75;
    margin-bottom: 4px;
}

.sm-pro .sm-stat strong {
    font-size: 1.15rem;
    font-weight: 800;
}

.sm-pro .sm-shell {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    gap: 18px;
    align-items: start;
}

.sm-pro .sm-sidebar,
.sm-pro .sm-main {
    background: #fff;
    border: 1px solid var(--c-border);
    border-radius: 16px;
    box-shadow: var(--c-shadow);
    overflow: hidden;
}

.sm-pro .sm-sidebar__head {
    padding: 16px 18px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--c-muted);
}

.sm-pro .sm-nav {
    list-style: none;
    margin: 0;
    padding: 10px;
}

.sm-pro .sm-nav li + li { margin-top: 4px; }

.sm-pro .sm-nav button {
    width: 100%;
    border: 1px solid transparent;
    background: transparent;
    border-radius: 12px;
    padding: 11px 12px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-align: left;
    cursor: pointer;
    transition: all 0.15s ease;
}

.sm-pro .sm-nav button:hover {
    background: #f8fafc;
    border-color: #e2e8f0;
}

.sm-pro .sm-nav__icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
}

.sm-pro .sm-nav__text strong {
    display: block;
    font-size: 0.84rem;
    color: var(--c-text);
}

.sm-pro .sm-nav__text small {
    display: block;
    font-size: 0.72rem;
    color: var(--c-muted);
    margin-top: 1px;
}

.sm-pro .sm-nav__dot {
    margin-left: auto;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #cbd5e1;
    flex-shrink: 0;
}

.sm-pro .sm-nav__dot--on { background: #22c55e; box-shadow: 0 0 0 3px rgba(34,197,94,0.18); }

.sm-pro .sm-sidebar__foot {
    padding: 14px 16px 16px;
    border-top: 1px solid #f1f5f9;
}

.sm-pro .sm-pane { display: none; }
.sm-pro .sm-pane.active { display: block; }

.sm-pro .sm-pane__head {
    padding: 22px 24px 16px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.sm-pro .sm-pane__title {
    display: flex;
    align-items: center;
    gap: 14px;
}

.sm-pro .sm-pane__title-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.sm-pro .sm-pane__title h2 {
    margin: 0 0 4px;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--c-text);
}

.sm-pro .sm-pane__title p {
    margin: 0;
    font-size: 0.84rem;
    color: var(--c-muted);
}

.sm-pro .sm-pane__body { padding: 22px 24px 26px; }

.sm-pro .sm-steps {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.sm-pro .sm-step {
    border: 1px solid var(--c-border);
    border-radius: 12px;
    padding: 14px;
    background: #fafbfc;
}

.sm-pro .sm-step__num {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
}

.sm-pro .sm-step strong {
    display: block;
    font-size: 0.82rem;
    margin-bottom: 4px;
    color: var(--c-text);
}

.sm-pro .sm-step span {
    font-size: 0.76rem;
    color: var(--c-muted);
    line-height: 1.55;
}

.sm-pro .sm-field-group {
    border: 1px solid var(--c-border);
    border-radius: 14px;
    overflow: hidden;
    margin-bottom: 16px;
}

.sm-pro .sm-field-group__head {
    padding: 12px 16px;
    background: #f8fafc;
    border-bottom: 1px solid #f1f5f9;
    font-size: 0.76rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--c-muted);
}

.sm-pro .sm-field-group__body { padding: 16px; }

.sm-pro .sm-token-field { margin-bottom: 4px; }

.sm-pro .sm-token-field__label-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
}

.sm-pro .sm-token-field__label-row label {
    margin: 0;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--c-text);
}

.sm-pro .sm-token-field__status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    background: #ecfdf5;
    border: 1px solid #bbf7d0;
    color: #166534;
    font-size: 0.72rem;
    font-weight: 700;
}

.sm-pro .sm-token-saved {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    margin-bottom: 10px;
    border: 1px solid #bbf7d0;
    border-radius: 12px;
    background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
}

.sm-pro .sm-token-saved.is-hidden { display: none; }

.sm-pro .sm-token-saved__icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #fff;
    border: 1px solid #bbf7d0;
    color: #16a34a;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.sm-pro .sm-token-saved__info { flex: 1; min-width: 0; }

.sm-pro .sm-token-saved__info strong {
    display: block;
    font-size: 0.82rem;
    color: #14532d;
    margin-bottom: 3px;
}

.sm-pro .sm-token-saved__info code {
    display: block;
    font-size: 0.8rem;
    color: #166534;
    background: transparent;
    padding: 0;
    word-break: break-all;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
}

.sm-pro .sm-token-saved__replace {
    border: 1px solid #86efac;
    background: #fff;
    color: #15803d;
    border-radius: 9px;
    padding: 8px 12px;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
}

.sm-pro .sm-token-saved__replace:hover {
    background: #15803d;
    border-color: #15803d;
    color: #fff;
}

.sm-pro .sm-token-input-box {
    display: flex;
    align-items: stretch;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.sm-pro .sm-token-input-box.is-hidden { display: none; }

.sm-pro .sm-token-input-box__prefix {
    width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border-right: 1px solid #e2e8f0;
    color: #64748b;
    flex-shrink: 0;
}

.sm-pro .sm-token-input-box input {
    flex: 1;
    min-width: 0;
    border: 0;
    outline: none;
    padding: 12px 14px;
    font-size: 0.86rem;
    color: var(--c-text);
    background: transparent;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
}

.sm-pro .sm-token-input-box__actions {
    display: flex;
    border-left: 1px solid #e2e8f0;
    flex-shrink: 0;
}

.sm-pro .sm-token-input-box__btn {
    width: 46px;
    border: 0;
    background: #f8fafc;
    color: #64748b;
    cursor: pointer;
}

.sm-pro .sm-token-field__hint {
    margin: 8px 0 0;
    font-size: 0.75rem;
    color: var(--c-muted);
    line-height: 1.55;
}

.sm-pro .gs-foot {
    margin-top: 18px;
    display: flex;
    justify-content: flex-end;
}

@media (max-width: 1100px) {
    .sm-pro .sm-shell { grid-template-columns: 1fr; }
    .sm-pro .sm-stats { grid-template-columns: repeat(3, 1fr); }
    .sm-pro .sm-steps { grid-template-columns: 1fr; }
}

@media (max-width: 767px) {
    .sm-pro .sm-banner { padding: 22px 18px; }
    .sm-pro .sm-banner__top { flex-direction: column; }
    .sm-pro .sm-stats { grid-template-columns: 1fr 1fr; }
}
</style>
@endsection

@section('content')
<div class="content-area gs-pro sm-pro wp-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Push Notifications') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.webpush') }}">{{ __('Push Notifications') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="sm-banner">
        <div class="sm-banner__top">
            <div>
                <div class="sm-banner__title">
                    <div class="sm-banner__icon"><i class="fas fa-bell"></i></div>
                    <div>
                        <h1>{{ __('Web Push Notifications') }}</h1>
                        <p>{{ __('Send browser alerts when new news is published. Visitors subscribe from the bell icon on your website.') }}</p>
                    </div>
                </div>
                <div class="sm-banner__chips">
                    <span class="sm-chip {{ $isReady ? 'sm-chip--ok' : 'sm-chip--muted' }}">
                        <i class="fas fa-power-off"></i>
                        {{ $isReady ? __('Push Active') : __('Push Inactive') }}
                    </span>
                    <span class="sm-chip {{ $hasKeys ? 'sm-chip--ok' : 'sm-chip--warn' }}">
                        <i class="fas fa-key"></i>
                        {{ $hasKeys ? __('VAPID Configured') : __('VAPID Missing') }}
                    </span>
                    <span class="sm-chip sm-chip--ok">
                        <i class="fas fa-users"></i>
                        {{ $stats['active'] }} {{ __('Subscribers') }}
                    </span>
                </div>
            </div>
            <div class="sm-stats">
                <div class="sm-stat">
                    <span>{{ __('Active') }}</span>
                    <strong>{{ $stats['active'] }}</strong>
                </div>
                <div class="sm-stat">
                    <span>{{ __('Total') }}</span>
                    <strong>{{ $stats['total'] }}</strong>
                </div>
                <div class="sm-stat">
                    <span>{{ __('Status') }}</span>
                    <strong>{{ $isReady ? __('On') : __('Off') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <form id="geniusform" action="{{ route('admin.generalsettings.webpush.update') }}" method="POST">
        @csrf

        <div class="sm-shell">
            <aside class="sm-sidebar">
                <div class="sm-sidebar__head">{{ __('Configuration') }}</div>
                <ul class="sm-nav" id="wpNav">
                    <li>
                        <button type="button" class="active" data-pane="general">
                            <span class="sm-nav__icon" style="background:#ede9fe;color:#6d28d9;"><i class="fas fa-sliders-h"></i></span>
                            <span class="sm-nav__text">
                                <strong>{{ __('General') }}</strong>
                                <small>{{ __('Enable & notification text') }}</small>
                            </span>
                            <span class="sm-nav__dot {{ $isOn ? 'sm-nav__dot--on' : '' }}"></span>
                        </button>
                    </li>
                    <li>
                        <button type="button" data-pane="vapid">
                            <span class="sm-nav__icon" style="background:#fef3c7;color:#b45309;"><i class="fas fa-key"></i></span>
                            <span class="sm-nav__text">
                                <strong>{{ __('VAPID Keys') }}</strong>
                                <small>{{ __('Browser authentication keys') }}</small>
                            </span>
                            <span class="sm-nav__dot {{ $hasKeys ? 'sm-nav__dot--on' : '' }}"></span>
                        </button>
                    </li>
                    <li>
                        <button type="button" data-pane="preview">
                            <span class="sm-nav__icon" style="background:#dbeafe;color:#2563eb;"><i class="fas fa-eye"></i></span>
                            <span class="sm-nav__text">
                                <strong>{{ __('Preview') }}</strong>
                                <small>{{ __('How notifications look') }}</small>
                            </span>
                        </button>
                    </li>
                </ul>
                <div class="sm-sidebar__foot">
                    <div class="wp-info-card {{ $hasKeys ? 'wp-info-card--ok' : 'wp-info-card--warn' }}">
                        @if ($hasKeys)
                            <strong><i class="fas fa-check-circle"></i> {{ __('Ready to subscribe') }}</strong><br>
                            {{ __('Visitors can allow notifications from the bell icon on the website.') }}
                        @else
                            <strong><i class="fas fa-exclamation-triangle"></i> {{ __('Setup required') }}</strong><br>
                            {{ __('Generate VAPID keys from the VAPID Keys tab before enabling push.') }}
                        @endif
                    </div>
                </div>
            </aside>

            <div class="sm-main">
                {{-- General --}}
                <div class="sm-pane active" id="pane-general">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#ede9fe;color:#6d28d9;"><i class="fas fa-cog"></i></div>
                            <div>
                                <h2>{{ __('General Settings') }}</h2>
                                <p>{{ __('Control push notification behavior on the frontend.') }}</p>
                            </div>
                        </div>
                        <label class="gs-switch">
                            <input type="hidden" name="enabled" value="0">
                            <input type="checkbox" name="enabled" value="1" id="webpushToggle" {{ $isOn ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text" id="webpushToggleText">{{ $isOn ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                    <div class="sm-pane__body">
                        <div class="sm-steps">
                            <div class="sm-step">
                                <div class="sm-step__num">1</div>
                                <strong>{{ __('Generate VAPID Keys') }}</strong>
                                <span>{{ __('Create browser authentication keys from the VAPID tab.') }}</span>
                            </div>
                            <div class="sm-step">
                                <div class="sm-step__num">2</div>
                                <strong>{{ __('Enable Push') }}</strong>
                                <span>{{ __('Turn on the master switch and save settings.') }}</span>
                            </div>
                            <div class="sm-step">
                                <div class="sm-step__num">3</div>
                                <strong>{{ __('Publish News') }}</strong>
                                <span>{{ __('Subscribers receive alerts when new posts go live.') }}</span>
                            </div>
                        </div>

                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('Notification Content') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-field" style="margin-bottom:0;">
                                    <label>{{ __('Notification Title Prefix') }}</label>
                                    <input type="text" name="notification_title" id="notificationTitle" value="{{ $settings['notification_title'] ?? 'নতুন নিউজ' }}" placeholder="নতুন নিউজ">
                                    <small>{{ __('Shown as: "Prefix: Site Name" — site name is added automatically.') }}</small>
                                </div>
                            </div>
                        </div>

                        @if ($isReady && ($stats['active'] ?? 0) > 0)
                            <div class="wp-info-card wp-info-card--warn" style="margin-top:18px;">
                                <strong><i class="fas fa-info-circle"></i> গুরুত্বপূর্ণ</strong><br>
                                Admin test send মানে server push পাঠানো। Notification দেখাবে <strong>frontend site-এ bell থেকে subscribe করা browser</strong>-এ (Windows screen corner)। Admin panel-এ popup আসবে না।
                            </div>
                            <div class="wp-info-card wp-info-card--ok" style="margin-top:12px;">
                                <strong><i class="fas fa-paper-plane"></i> {{ __('Test Delivery') }}</strong><br>
                                {{ __('Send a test alert to all active subscribers using the latest published post.') }}
                                <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
                                    <button type="button" class="wp-generate-btn" id="testPushBtn">
                                        <i class="fas fa-bell"></i> {{ __('Send Test Notification') }}
                                    </button>
                                    <button type="button" class="wp-generate-btn" id="clearSubsBtn" style="background:#fff7ed;border-color:#fdba74;color:#c2410c;">
                                        <i class="fas fa-user-times"></i> {{ __('Clear Subscribers') }}
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- VAPID --}}
                <div class="sm-pane" id="pane-vapid">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#fef3c7;color:#b45309;"><i class="fas fa-key"></i></div>
                            <div>
                                <h2>{{ __('VAPID Keys') }}</h2>
                                <p>{{ __('Required for Chrome, Firefox, Edge and other push-enabled browsers.') }}</p>
                            </div>
                        </div>
                        <button type="button" class="wp-generate-btn" id="generateVapidBtn">
                            <i class="fas fa-magic"></i> {{ __('Generate Keys') }}
                        </button>
                    </div>
                    <div class="sm-pane__body">
                        @if (!$hasKeys)
                            <div class="wp-info-card wp-info-card--warn">
                                <strong><i class="fas fa-info-circle"></i> {{ __('No VAPID keys yet') }}</strong><br>
                                {{ __('Click "Generate Keys" above or paste your existing public/private keys below.') }}
                            </div>
                        @endif

                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('Authentication') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-field">
                                    <label>{{ __('VAPID Subject') }}</label>
                                    <input type="text" name="vapid_subject" value="{{ $settings['vapid_subject'] ?? config('app.url') }}" placeholder="mailto:admin@yoursite.com">
                                    <small>{{ __('Your site URL or mailto: email address.') }}</small>
                                </div>
                                <div class="gs-field">
                                    <label>{{ __('VAPID Public Key') }}</label>
                                    <input type="text" name="vapid_public_key" class="wp-key-input" value="{{ $settings['vapid_public_key'] ?? '' }}" placeholder="{{ __('Generate or paste public key') }}">
                                </div>
                                <div class="gs-field" style="margin-bottom:0;">
                                    @include('admin.generalsettings.partials.sm-token-field', [
                                        'name' => 'vapid_private_key',
                                        'label' => __('VAPID Private Key'),
                                        'masked' => !empty($settings['vapid_private_key'])
                                            ? \App\Services\WebPushSettings::maskSecret($settings['vapid_private_key'])
                                            : '',
                                        'placeholder' => __('Paste private key or generate new keys'),
                                        'hint' => __('Keep this secret. Never share the private key publicly.'),
                                    ])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Preview --}}
                <div class="sm-pane" id="pane-preview">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#dbeafe;color:#2563eb;"><i class="fas fa-eye"></i></div>
                            <div>
                                <h2>{{ __('Notification Preview') }}</h2>
                                <p>{{ __('Example of how a push alert appears in the browser.') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="sm-pane__body">
                        <div class="wp-preview">
                            <div class="wp-preview__head">{{ __('Browser Notification') }}</div>
                            <div class="wp-preview__body">
                                <div class="wp-preview__icon"><i class="fas fa-bell"></i></div>
                                <div class="wp-preview__content">
                                    <strong id="previewTitle">{{ ($settings['notification_title'] ?? 'নতুন নিউজ') . ': ' . ($data->title ?? config('app.name')) }}</strong>
                                    <span>{{ __('Example news headline will appear here when a post is published.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="sm-field-group" style="margin-top:16px;margin-bottom:0;">
                            <div class="sm-field-group__head">{{ __('Frontend Bell Icon') }}</div>
                            <div class="sm-field-group__body">
                                <p style="margin:0;font-size:0.84rem;color:var(--c-muted);line-height:1.65;">
                                    <i class="fas fa-bell" style="color:#6d28d9;margin-right:6px;"></i>
                                    {{ __('When enabled, a bell icon appears on the website. Visitors click Allow to subscribe for new post alerts.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="gs-foot">
        <button type="submit" form="geniusform" class="gs-save gs-save--webpush">
            <i class="fas fa-save"></i> {{ __('Save Push Settings') }}
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/admin/js/notify.js') }}"></script>
<script>
(function () {
    var nav = document.getElementById('wpNav');
    var toggle = document.getElementById('webpushToggle');
    var toggleText = document.getElementById('webpushToggleText');
    var generateBtn = document.getElementById('generateVapidBtn');
    var testPushBtn = document.getElementById('testPushBtn');
    var clearSubsBtn = document.getElementById('clearSubsBtn');
    var titleInput = document.getElementById('notificationTitle');
    var previewTitle = document.getElementById('previewTitle');
    var siteName = @json($data->title ?? config('app.name'));
    var fallbackPrefix = @json($settings['notification_title'] ?? 'নতুন নিউজ');

    if (nav) {
        nav.querySelectorAll('button[data-pane]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var pane = btn.getAttribute('data-pane');
                nav.querySelectorAll('button').forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');
                document.querySelectorAll('.sm-pane').forEach(function (p) { p.classList.remove('active'); });
                var target = document.getElementById('pane-' + pane);
                if (target) target.classList.add('active');
            });
        });
    }

    if (toggle && toggleText) {
        toggle.addEventListener('change', function () {
            toggleText.textContent = toggle.checked ? @json(__('On')) : @json(__('Off'));
        });
    }

    if (titleInput && previewTitle) {
        titleInput.addEventListener('input', function () {
            var prefix = titleInput.value.trim() || fallbackPrefix;
            previewTitle.textContent = prefix + ': ' + siteName;
        });
    }

    document.querySelectorAll('.gs-switch input[type="checkbox"]').forEach(function (sw) {
        sw.addEventListener('change', function () {
            var text = sw.parentElement.querySelector('.gs-switch__text');
            if (text) text.textContent = sw.checked ? @json(__('On')) : @json(__('Off'));
        });
    });

    document.querySelectorAll('[data-token-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var wrap = btn.closest('.sm-token-input-box');
            var input = wrap ? wrap.querySelector('.sm-token-input') : null;
            var icon = btn.querySelector('i');
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            if (icon) icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });

    document.querySelectorAll('[data-token-replace]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var field = btn.closest('.sm-token-field');
            if (!field) return;
            var saved = field.querySelector('[data-token-saved]');
            var inputWrap = field.querySelector('[data-token-input-wrap]');
            var input = field.querySelector('.sm-token-input');
            if (saved) saved.classList.add('is-hidden');
            if (inputWrap) {
                inputWrap.classList.remove('is-hidden');
                if (input) input.focus();
            }
        });
    });

    if (generateBtn) {
        generateBtn.addEventListener('click', function () {
            if (!confirm(@json(__('Generate new VAPID keys? Existing subscribers may need to re-subscribe.')))) {
                return;
            }

            $('.gocover').show();
            generateBtn.disabled = true;

            $.ajax({
                method: 'POST',
                url: @json(route('admin.generalsettings.webpush.generateVapid')),
                data: { _token: @json(csrf_token()) },
                success: function () {
                    window.location.reload();
                },
                error: function (xhr) {
                    $('.gocover').hide();
                    generateBtn.disabled = false;
                    var msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : @json(__('Could not generate VAPID keys. Check OpenSSL on the server.'));
                    alert(msg);
                }
            });
        });
    }

    if (testPushBtn) {
        testPushBtn.addEventListener('click', function () {
            $('.gocover').show();
            testPushBtn.disabled = true;

            $.ajax({
                method: 'POST',
                url: @json(route('admin.generalsettings.webpush.testSend')),
                data: { _token: @json(csrf_token()) },
                success: function (data) {
                    $('.gocover').hide();
                    testPushBtn.disabled = false;
                    var msg = (data && data.message) ? data.message : @json(__('Test notification sent.'));
                    if (data && data.hint) {
                        msg += '\n\n' + data.hint;
                    }
                    alert(msg);
                },
                error: function (xhr) {
                    $('.gocover').hide();
                    testPushBtn.disabled = false;
                    var msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : @json(__('Could not send test notification.'));
                    alert(msg);
                }
            });
        });
    }

    if (clearSubsBtn) {
        clearSubsBtn.addEventListener('click', function () {
            if (!confirm(@json(__('Clear all subscribers? Everyone must subscribe again from the website bell icon.')))) {
                return;
            }

            $('.gocover').show();
            clearSubsBtn.disabled = true;

            $.ajax({
                method: 'POST',
                url: @json(route('admin.generalsettings.webpush.clearSubscribers')),
                data: { _token: @json(csrf_token()) },
                success: function () {
                    window.location.reload();
                },
                error: function (xhr) {
                    $('.gocover').hide();
                    clearSubsBtn.disabled = false;
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : @json(__('Could not clear subscribers.')));
                }
            });
        });
    }

    $(document).off('submit', '#geniusform').on('submit', '#geniusform', function (e) {
        e.preventDefault();
        var form = this;
        var fd = new FormData(form);
        $('.gocover').show();
        $('.gs-save').prop('disabled', true);

        $.ajax({
            method: 'POST',
            url: form.action,
            data: fd,
            contentType: false,
            cache: false,
            processData: false,
            success: function (data) {
                $('.gocover').hide();
                $('.gs-save').prop('disabled', false);

                if (data && data.errors) {
                    $('.alert-danger').show();
                    $('.alert-success').hide();
                    $('.alert-danger ul').html('');
                    var errs = Array.isArray(data.errors) ? data.errors : Object.values(data.errors).flat();
                    errs.forEach(function (err) {
                        $('.alert-danger ul').append('<li>' + err + '</li>');
                    });
                    return;
                }

                window.location.reload();
            },
            error: function (xhr) {
                $('.gocover').hide();
                $('.gs-save').prop('disabled', false);
                $('.alert-danger').show();
                $('.alert-success').hide();
                $('.alert-danger ul').html('');
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : @json(__('Save failed. Please try again.'));
                $('.alert-danger ul').append('<li>' + msg + '</li>');
            }
        });
    });
})();
</script>
@endsection

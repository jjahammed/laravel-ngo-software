@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
@php
    $enabledPlatforms = collect($settings['platforms'] ?? [])->filter()->count();
    $isSyncQueue = $queueConnection === 'sync';
    $isMasterOn = !empty($settings['enabled']);
    $platformMeta = [
        'facebook' => [
            'label' => __('Facebook'),
            'icon' => 'fab fa-facebook-f',
            'accent' => '#1877F2',
            'soft' => '#eff6ff',
            'desc' => __('Graph API page feed posting'),
        ],
        'instagram' => [
            'label' => __('Instagram'),
            'icon' => 'fab fa-instagram',
            'accent' => '#E1306C',
            'soft' => '#fdf2f8',
            'desc' => __('Business account media publish'),
        ],
        'linkedin' => [
            'label' => __('LinkedIn'),
            'icon' => 'fab fa-linkedin-in',
            'accent' => '#0A66C2',
            'soft' => '#eff6ff',
            'desc' => __('Organization page REST API'),
        ],
        'twitter' => [
            'label' => __('Twitter (X)'),
            'icon' => 'fab fa-twitter',
            'accent' => '#0f172a',
            'soft' => '#f8fafc',
            'desc' => __('API v2 OAuth 1.0a tweets'),
        ],
    ];
@endphp
<style>
.sm-pro {
    --sm-accent: #6366f1;
    --sm-accent-2: #2563eb;
}

.sm-pro .sm-banner {
    position: relative;
    overflow: hidden;
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.12);
    background: linear-gradient(135deg, #312e81 0%, #4338ca 38%, #2563eb 100%);
    color: #fff;
    padding: 28px 30px;
    margin-bottom: 22px;
    box-shadow: 0 18px 40px rgba(49, 46, 129, 0.22);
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

.sm-pro .sm-nav button.active {
    background: linear-gradient(135deg, #eef2ff, #eff6ff);
    border-color: #c7d2fe;
    box-shadow: 0 1px 2px rgba(99, 102, 241, 0.08);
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

.sm-pro .sm-queue-card {
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 0.8rem;
    line-height: 1.65;
}

.sm-pro .sm-queue-card--ok {
    background: #ecfdf5;
    border: 1px solid #bbf7d0;
    color: #166534;
}

.sm-pro .sm-queue-card--warn {
    background: #fffbeb;
    border: 1px solid #fde68a;
    color: #92400e;
}

.sm-pro .sm-queue-card code {
    display: inline-block;
    margin-top: 4px;
    padding: 2px 7px;
    border-radius: 6px;
    background: rgba(255,255,255,0.65);
    font-size: 0.74rem;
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

.sm-pro .sm-pane__body {
    padding: 22px 24px 26px;
}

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
    background: #eef2ff;
    color: #4338ca;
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

.sm-pro .sm-field-group__body {
    padding: 16px;
}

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

.sm-pro .sm-token-saved__info {
    flex: 1;
    min-width: 0;
}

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
    transition: all 0.15s ease;
}

.sm-pro .sm-token-saved__replace:hover {
    background: #15803d;
    border-color: #15803d;
    color: #fff;
}

.sm-pro .sm-token-input-box {
    display: flex;
    align-items: stretch;
    min-height: 46px;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.sm-pro .sm-token-input-box.is-hidden { display: none; }

.sm-pro .sm-token-input-box:focus-within {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.12);
}

.sm-pro .sm-token-input-box__prefix {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    flex-shrink: 0;
    background: #f8fafc;
    border-right: 1px solid #e2e8f0;
    color: #64748b;
    font-size: 0.9rem;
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
    letter-spacing: 0.02em;
}

.sm-pro .sm-token-input-box input::placeholder {
    font-family: inherit;
    letter-spacing: 0;
    color: #94a3b8;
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
    transition: background 0.15s ease, color 0.15s ease;
}

.sm-pro .sm-token-input-box__btn:hover {
    background: #eef2ff;
    color: #4338ca;
}

.sm-pro .sm-token-field__hint {
    margin: 8px 0 0;
    font-size: 0.75rem;
    color: var(--c-muted);
    line-height: 1.55;
}

.sm-pro .sm-hint {
    margin-top: 6px;
    font-size: 0.76rem;
    color: var(--c-muted);
    line-height: 1.5;
}

.sm-pro .gs-save--social {
    background: linear-gradient(135deg, #6366f1, #2563eb);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.28);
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
    .sm-pro .sm-token-saved { flex-wrap: wrap; }
    .sm-pro .sm-token-saved__replace { width: 100%; text-align: center; }
}
</style>
@endsection

@section('content')
<div class="content-area gs-pro sm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Social Media Auto-Post') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li><a href="javascript:;">{{ __('General Settings') }}</a></li>
                    <li><a href="{{ route('admin.generalsettings.socialMedia') }}">{{ __('Social Media Auto-Post') }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="sm-banner">
        <div class="sm-banner__top">
            <div>
                <div class="sm-banner__title">
                    <div class="sm-banner__icon"><i class="fas fa-bolt"></i></div>
                    <div>
                        <h1>{{ __('Auto-Post to Social Media') }}</h1>
                        <p>{{ __('Publish news to Facebook, Instagram, LinkedIn and X automatically using Laravel Queue Jobs when a post goes live.') }}</p>
                    </div>
                </div>
                <div class="sm-banner__chips">
                    <span class="sm-chip {{ $isMasterOn ? 'sm-chip--ok' : 'sm-chip--muted' }}">
                        <i class="fas fa-power-off"></i>
                        {{ $isMasterOn ? __('Auto-Post Active') : __('Auto-Post Off') }}
                    </span>
                    <span class="sm-chip sm-chip--ok">
                        <i class="fas fa-check-circle"></i>
                        {{ $enabledPlatforms }}/4 {{ __('Platforms Enabled') }}
                    </span>
                    <span class="sm-chip {{ $isSyncQueue ? 'sm-chip--warn' : 'sm-chip--ok' }}">
                        <i class="fas fa-layer-group"></i>
                        {{ __('Queue') }}: {{ strtoupper($queueConnection) }}
                    </span>
                </div>
            </div>
            <div class="sm-stats">
                <div class="sm-stat">
                    <span>{{ __('Pending') }}</span>
                    <strong>{{ $pendingJobs }}</strong>
                </div>
                <div class="sm-stat">
                    <span>{{ __('Queue') }}</span>
                    <strong>{{ $settings['queue'] ?? 'default' }}</strong>
                </div>
                <div class="sm-stat">
                    <span>{{ __('Active') }}</span>
                    <strong>{{ $enabledPlatforms }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <form id="geniusform" action="{{ route('admin.generalsettings.socialMedia.update') }}" method="POST">
        @csrf

        <div class="sm-shell">
            {{-- Sidebar Navigation --}}
            <aside class="sm-sidebar">
                <div class="sm-sidebar__head">{{ __('Configuration') }}</div>
                <ul class="sm-nav" id="smNav">
                    <li>
                        <button type="button" class="active" data-pane="general">
                            <span class="sm-nav__icon" style="background:#eef2ff;color:#4338ca;"><i class="fas fa-sliders-h"></i></span>
                            <span class="sm-nav__text">
                                <strong>{{ __('General & Queue') }}</strong>
                                <small>{{ __('Master switch & worker') }}</small>
                            </span>
                            <span class="sm-nav__dot {{ $isMasterOn ? 'sm-nav__dot--on' : '' }}"></span>
                        </button>
                    </li>
                    @foreach($platformMeta as $key => $meta)
                        @php $isOn = !empty($settings['platforms'][$key]); @endphp
                        <li>
                            <button type="button" data-pane="{{ $key }}">
                                <span class="sm-nav__icon" style="background:{{ $meta['soft'] }};color:{{ $meta['accent'] }};"><i class="{{ $meta['icon'] }}"></i></span>
                                <span class="sm-nav__text">
                                    <strong>{{ $meta['label'] }}</strong>
                                    <small>{{ $meta['desc'] }}</small>
                                </span>
                                <span class="sm-nav__dot {{ $isOn ? 'sm-nav__dot--on' : '' }}"></span>
                            </button>
                        </li>
                    @endforeach
                </ul>
                <div class="sm-sidebar__foot">
                    <div class="sm-queue-card {{ $isSyncQueue ? 'sm-queue-card--warn' : 'sm-queue-card--ok' }}">
                        @if ($isSyncQueue)
                            <strong><i class="fas fa-exclamation-triangle"></i> {{ __('Sync Queue Warning') }}</strong><br>
                            {{ __('Use database queue for background posting.') }}
                        @else
                            <strong><i class="fas fa-terminal"></i> {{ __('Queue Worker') }}</strong><br>
                            {{ __('Run in terminal:') }}
                        @endif
                        <code>php artisan queue:work --queue={{ $settings['queue'] ?? 'default' }}</code>
                    </div>
                </div>
            </aside>

            {{-- Main Content Panes --}}
            <div class="sm-main">
                {{-- General Pane --}}
                <div class="sm-pane active" id="pane-general">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#eef2ff;color:#4338ca;"><i class="fas fa-cog"></i></div>
                            <div>
                                <h2>{{ __('General Settings') }}</h2>
                                <p>{{ __('Control auto-posting behavior and queue configuration.') }}</p>
                            </div>
                        </div>
                        <label class="gs-switch">
                            <input type="checkbox" name="enabled" value="1" {{ $isMasterOn ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ $isMasterOn ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                    <div class="sm-pane__body">
                        <div class="sm-steps">
                            <div class="sm-step">
                                <div class="sm-step__num">1</div>
                                <strong>{{ __('Enable Platforms') }}</strong>
                                <span>{{ __('Turn on Facebook, Instagram, LinkedIn or X from the sidebar.') }}</span>
                            </div>
                            <div class="sm-step">
                                <div class="sm-step__num">2</div>
                                <strong>{{ __('Add API Keys') }}</strong>
                                <span>{{ __('Save each platform credentials securely from admin panel.') }}</span>
                            </div>
                            <div class="sm-step">
                                <div class="sm-step__num">3</div>
                                <strong>{{ __('Run Queue Worker') }}</strong>
                                <span>{{ __('Keep queue:work running so posts publish in background.') }}</span>
                            </div>
                        </div>

                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('Queue Configuration') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-toggle-row" style="margin-bottom:0;">
                                    <div>
                                        <strong>{{ __('Auto-Post Master Switch') }}</strong>
                                        <small>{{ __('When off, no social jobs will be dispatched on publish.') }}</small>
                                    </div>
                                    <span class="sm-chip {{ $isMasterOn ? 'sm-chip--ok' : 'sm-chip--muted' }}" style="color:{{ $isMasterOn ? '#166534' : '#64748b' }};background:{{ $isMasterOn ? '#ecfdf5' : '#f1f5f9' }};border-color:{{ $isMasterOn ? '#bbf7d0' : '#e2e8f0' }};">
                                        {{ $isMasterOn ? __('Enabled') : __('Disabled') }}
                                    </span>
                                </div>
                                <div class="gs-field" style="margin-top:16px;margin-bottom:0;">
                                    <label>{{ __('Queue Name') }}</label>
                                    <input type="text" name="queue" value="{{ $settings['queue'] ?? 'default' }}" placeholder="default">
                                    <div class="sm-hint">{{ __('Set') }} <code>QUEUE_CONNECTION=database</code> {{ __('in .env and match this queue name in queue:work.') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="gs-alert" style="margin-top:0;">
                            <i class="fas fa-info-circle"></i>
                            {{ __('Published news (status live, not pending, not scheduled) triggers a unique queue job per post.') }}
                            {{ __('Instagram requires a publicly accessible image URL.') }}
                        </div>
                    </div>
                </div>

                {{-- Facebook --}}
                <div class="sm-pane" id="pane-facebook">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#eff6ff;color:#1877F2;"><i class="fab fa-facebook-f"></i></div>
                            <div>
                                <h2>{{ __('Facebook') }}</h2>
                                <p>{{ __('Post to your Facebook Page feed via Graph API.') }}</p>
                            </div>
                        </div>
                        <label class="gs-switch">
                            <input type="checkbox" name="platforms[facebook]" value="1" {{ !empty($settings['platforms']['facebook']) ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ !empty($settings['platforms']['facebook']) ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                    <div class="sm-pane__body">
                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('Page Credentials') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-field">
                                    <label>{{ __('Page ID') }}</label>
                                    <input type="text" name="facebook[page_id]" value="{{ $settings['facebook']['page_id'] ?? '' }}" placeholder="123456789012345">
                                </div>
                                <div class="gs-field">
                                    @include('admin.generalsettings.partials.sm-token-field', [
                                        'name' => 'facebook[access_token]',
                                        'label' => __('Page Access Token'),
                                        'masked' => !empty($settings['facebook']['access_token'])
                                            ? \App\Services\SocialMedia\SocialPostingSettings::maskSecret($settings['facebook']['access_token'])
                                            : '',
                                        'placeholder' => __('Paste Facebook Page Access Token'),
                                        'hint' => __('Get token from Meta Developer App or Graph API Explorer. Leave blank to keep saved token.'),
                                    ])
                                </div>
                                <div class="gs-field" style="margin-bottom:0;">
                                    <label>{{ __('Graph API Version') }}</label>
                                    <input type="text" name="facebook[graph_version]" value="{{ $settings['facebook']['graph_version'] ?? 'v21.0' }}" placeholder="v21.0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Instagram --}}
                <div class="sm-pane" id="pane-instagram">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#fdf2f8;color:#E1306C;"><i class="fab fa-instagram"></i></div>
                            <div>
                                <h2>{{ __('Instagram') }}</h2>
                                <p>{{ __('Publish image posts to your Business account.') }}</p>
                            </div>
                        </div>
                        <label class="gs-switch">
                            <input type="checkbox" name="platforms[instagram]" value="1" {{ !empty($settings['platforms']['instagram']) ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ !empty($settings['platforms']['instagram']) ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                    <div class="sm-pane__body">
                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('Business Account') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-field">
                                    <label>{{ __('Business Account ID') }}</label>
                                    <input type="text" name="instagram[business_account_id]" value="{{ $settings['instagram']['business_account_id'] ?? '' }}" placeholder="17841400000000000">
                                </div>
                                <div class="gs-field">
                                    @include('admin.generalsettings.partials.sm-token-field', [
                                        'name' => 'instagram[access_token]',
                                        'label' => __('Access Token'),
                                        'masked' => !empty($settings['instagram']['access_token'])
                                            ? \App\Services\SocialMedia\SocialPostingSettings::maskSecret($settings['instagram']['access_token'])
                                            : '',
                                        'placeholder' => __('Paste Instagram Access Token'),
                                        'hint' => __('Use a long-lived token with instagram_content_publish permission.'),
                                    ])
                                </div>
                                <div class="gs-field" style="margin-bottom:0;">
                                    <label>{{ __('Graph API Version') }}</label>
                                    <input type="text" name="instagram[graph_version]" value="{{ $settings['instagram']['graph_version'] ?? 'v21.0' }}" placeholder="v21.0">
                                </div>
                            </div>
                        </div>
                        <div class="gs-alert">{{ __('Image must be reachable via public URL — localhost URLs will not work.') }}</div>
                    </div>
                </div>

                {{-- LinkedIn --}}
                <div class="sm-pane" id="pane-linkedin">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#eff6ff;color:#0A66C2;"><i class="fab fa-linkedin-in"></i></div>
                            <div>
                                <h2>{{ __('LinkedIn') }}</h2>
                                <p>{{ __('Share posts to your organization page.') }}</p>
                            </div>
                        </div>
                        <label class="gs-switch">
                            <input type="checkbox" name="platforms[linkedin]" value="1" {{ !empty($settings['platforms']['linkedin']) ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ !empty($settings['platforms']['linkedin']) ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                    <div class="sm-pane__body">
                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('Organization API') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-field">
                                    <label>{{ __('Organization ID') }}</label>
                                    <input type="text" name="linkedin[organization_id]" value="{{ $settings['linkedin']['organization_id'] ?? '' }}" placeholder="12345678">
                                </div>
                                <div class="gs-field">
                                    @include('admin.generalsettings.partials.sm-token-field', [
                                        'name' => 'linkedin[access_token]',
                                        'label' => __('Access Token'),
                                        'masked' => !empty($settings['linkedin']['access_token'])
                                            ? \App\Services\SocialMedia\SocialPostingSettings::maskSecret($settings['linkedin']['access_token'])
                                            : '',
                                        'placeholder' => __('Paste LinkedIn Access Token'),
                                        'hint' => __('OAuth token with w_organization_social scope.'),
                                    ])
                                </div>
                                <div class="gs-field" style="margin-bottom:0;">
                                    <label>{{ __('API Version') }}</label>
                                    <input type="text" name="linkedin[api_version]" value="{{ $settings['linkedin']['api_version'] ?? '202405' }}" placeholder="202405">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Twitter --}}
                <div class="sm-pane" id="pane-twitter">
                    <div class="sm-pane__head">
                        <div class="sm-pane__title">
                            <div class="sm-pane__title-icon" style="background:#f8fafc;color:#0f172a;"><i class="fab fa-twitter"></i></div>
                            <div>
                                <h2>{{ __('Twitter (X)') }}</h2>
                                <p>{{ __('Post tweets using OAuth 1.0a app credentials.') }}</p>
                            </div>
                        </div>
                        <label class="gs-switch">
                            <input type="checkbox" name="platforms[twitter]" value="1" {{ !empty($settings['platforms']['twitter']) ? 'checked' : '' }}>
                            <span class="gs-switch__slider"></span>
                            <span class="gs-switch__text">{{ !empty($settings['platforms']['twitter']) ? __('On') : __('Off') }}</span>
                        </label>
                    </div>
                    <div class="sm-pane__body">
                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('App Credentials') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-field-row">
                                    <div class="gs-field">
                                        <label>{{ __('API Key') }}</label>
                                        <input type="text" name="twitter[api_key]" value="{{ $settings['twitter']['api_key'] ?? '' }}" placeholder="Consumer Key">
                                    </div>
                                    <div class="gs-field">
                                        @include('admin.generalsettings.partials.sm-token-field', [
                                            'name' => 'twitter[api_secret]',
                                            'label' => __('API Secret'),
                                            'masked' => !empty($settings['twitter']['api_secret'])
                                                ? \App\Services\SocialMedia\SocialPostingSettings::maskSecret($settings['twitter']['api_secret'])
                                                : '',
                                            'placeholder' => __('Paste API Secret'),
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sm-field-group">
                            <div class="sm-field-group__head">{{ __('User Tokens') }}</div>
                            <div class="sm-field-group__body">
                                <div class="gs-field-row">
                                    <div class="gs-field">
                                        <label>{{ __('Access Token') }}</label>
                                        <input type="text" name="twitter[access_token]" value="{{ $settings['twitter']['access_token'] ?? '' }}" placeholder="Access Token">
                                    </div>
                                    <div class="gs-field">
                                        @include('admin.generalsettings.partials.sm-token-field', [
                                            'name' => 'twitter[access_token_secret]',
                                            'label' => __('Access Token Secret'),
                                            'masked' => !empty($settings['twitter']['access_token_secret'])
                                                ? \App\Services\SocialMedia\SocialPostingSettings::maskSecret($settings['twitter']['access_token_secret'])
                                                : '',
                                            'placeholder' => __('Paste Access Token Secret'),
                                        ])
                                    </div>
                                </div>
                                <div class="gs-field" style="margin-bottom:0;">
                                    @include('admin.generalsettings.partials.sm-token-field', [
                                        'name' => 'twitter[bearer_token]',
                                        'label' => __('Bearer Token') . ' (' . __('optional') . ')',
                                        'masked' => !empty($settings['twitter']['bearer_token'])
                                            ? \App\Services\SocialMedia\SocialPostingSettings::maskSecret($settings['twitter']['bearer_token'])
                                            : '',
                                        'placeholder' => __('Paste Bearer Token'),
                                    ])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="gs-foot">
        <button type="submit" form="geniusform" class="gs-save gs-save--social">
            <i class="fas fa-save"></i> {{ __('Save Social Media Settings') }}
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/admin/js/notify.js') }}"></script>
<script>
(function () {
    var nav = document.getElementById('smNav');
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

    document.querySelectorAll('.gs-switch input[type="checkbox"]').forEach(function (toggle) {
        toggle.addEventListener('change', function () {
            var text = toggle.parentElement.querySelector('.gs-switch__text');
            if (text) text.textContent = toggle.checked ? @json(__('On')) : @json(__('Off'));
        });
    });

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
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : @json(__('Save failed. Please try again.'));
                $('.alert-danger ul').append('<li>' + msg + '</li>');
            }
        });
    });
})();
</script>
@endsection

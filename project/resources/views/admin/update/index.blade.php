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

@keyframes cdShimmer {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes cdPulse {
    0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.45); }
    70% { box-shadow: 0 0 0 10px rgba(99, 102, 241, 0); }
    100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
}

@keyframes cdSpinRing {
    to { transform: rotate(360deg); }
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
    letter-spacing: 0.05em;
    background: #eef2ff;
    color: #4338ca;
    border: 1px solid #c7d2fe;
}

.cd-pro .cd-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #6366f1;
    animation: cdPulse 2s infinite;
}

.cd-pro .cd-hero-up {
    background: linear-gradient(-45deg, #4f46e5, #7c3aed, #6366f1, #8b5cf6);
    background-size: 300% 300%;
    animation: cdShimmer 8s ease infinite;
    border-radius: 20px;
    padding: 28px 32px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 22px;
    box-shadow: 0 20px 40px -12px rgba(79, 70, 229, 0.45);
    position: relative;
    overflow: hidden;
}

.cd-pro .cd-hero-up::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}

.cd-pro .cd-hero-up__left {
    display: flex;
    align-items: center;
    gap: 18px;
    position: relative;
    z-index: 1;
}

.cd-pro .cd-hero-up__icon {
    width: 68px;
    height: 68px;
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
}

.cd-pro .cd-hero-up__name {
    font-size: 1.45rem;
    font-weight: 800;
    margin-bottom: 6px;
    letter-spacing: -0.02em;
}

.cd-pro .cd-hero-up__ver {
    font-size: 0.92rem;
    opacity: 0.92;
}

.cd-pro .cd-hero-up__ver span {
    display: inline-block;
    background: rgba(255,255,255,0.22);
    padding: 4px 12px;
    border-radius: 8px;
    font-weight: 800;
    margin-left: 4px;
}

.cd-pro .cd-hero-up__badge {
    position: relative;
    z-index: 1;
    padding: 10px 16px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    backdrop-filter: blur(6px);
}

.cd-pro .cd-hero-up__badge--ok { background: rgba(16, 185, 129, 0.85); }
.cd-pro .cd-hero-up__badge--bad { background: rgba(239, 68, 68, 0.85); }

.cd-pro .cd-alert {
    border-radius: 14px;
    border: none;
    padding: 16px 20px;
    margin-bottom: 18px;
    font-size: 0.9rem;
}

.cd-pro .cd-panel {
    background: var(--cd-card);
    border: 1px solid var(--cd-border);
    border-radius: 18px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
    overflow: hidden;
    margin-bottom: 20px;
}

.cd-pro .cd-panel__head {
    padding: 18px 24px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.cd-pro .cd-panel__title {
    margin: 0;
    font-size: 1rem;
    font-weight: 800;
    color: var(--cd-text);
    display: flex;
    align-items: center;
    gap: 10px;
}

.cd-pro .cd-panel__title i {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #eff6ff;
    color: #2563eb;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
}

.cd-pro .cd-panel__body { padding: 24px; }

.cd-pro .cd-section-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--cd-text);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.cd-pro .cd-section-title i {
    color: #0891b2;
}

.cd-pro .cd-empty {
    text-align: center;
    padding: 44px 20px;
    color: var(--cd-muted);
}

.cd-pro .cd-empty__icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 16px;
    border-radius: 50%;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.cd-pro .cd-empty--loading .cd-empty__icon {
    background: #eef2ff;
    color: #4f46e5;
}

.cd-pro .cd-empty--loading .cd-empty__ring {
    width: 32px;
    height: 32px;
    border: 3px solid #e0e7ff;
    border-top-color: #4f46e5;
    border-radius: 50%;
    animation: cdSpinRing 0.8s linear infinite;
}

.cd-pro .cd-empty--ok { color: var(--cd-success); }
.cd-pro .cd-empty--ok .cd-empty__icon { background: #ecfdf5; color: var(--cd-success); }

.cd-pro .cd-update-item {
    background: linear-gradient(135deg, #fafbff, #fff);
    border: 1px solid #e0e7ff;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 14px;
    transition: all 0.25s;
}

.cd-pro .cd-update-item:hover {
    border-color: #a5b4fc;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.1);
    transform: translateY(-2px);
}

.cd-pro .cd-update-item__ver {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 999px;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    font-weight: 800;
    font-size: 0.88rem;
    margin-bottom: 12px;
}

.cd-pro .cd-update-item__notes {
    color: var(--cd-muted);
    font-size: 0.88rem;
    line-height: 1.65;
    margin-bottom: 16px;
}

.cd-pro .cd-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 20px;
    border-radius: 11px;
    font-weight: 700;
    font-size: 0.88rem;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}

.cd-pro .cd-btn--primary {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
}

.cd-pro .cd-btn--primary:hover { transform: translateY(-1px); color: #fff; }

.cd-pro .cd-btn--info {
    background: linear-gradient(135deg, #0891b2, #06b6d4);
    color: #fff;
    box-shadow: 0 4px 12px rgba(8, 145, 178, 0.25);
}

.cd-pro .cd-btn--success {
    background: linear-gradient(135deg, #059669, #10b981);
    color: #fff;
    font-size: 0.8rem;
    padding: 8px 14px;
}

.cd-pro .cd-backup-card {
    background: #f8fafc;
    border: 1px solid var(--cd-border);
    border-radius: 12px;
    padding: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    height: 100%;
    transition: all 0.2s;
}

.cd-pro .cd-backup-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
}

.cd-pro .cd-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}

.cd-pro .cd-info-box {
    text-align: center;
    padding: 18px 12px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
    border-radius: 12px;
}

.cd-pro .cd-info-box__label {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--cd-muted);
    margin-bottom: 6px;
}

.cd-pro .cd-info-box__value {
    font-weight: 700;
    font-size: 0.88rem;
    color: var(--cd-text);
    word-break: break-all;
}

@media (max-width: 768px) {
    .cd-pro .cd-info-grid { grid-template-columns: 1fr; }
    .cd-pro .cd-hero-up { padding: 22px 20px; }
}
</style>
@endsection

@section('content')
@php
    $displayScriptName = $scriptName ?? \App\Models\GeneralSettings::scriptMeta()['script_name'];
    $displayVersion = $currentVersion ?? \App\Models\GeneralSettings::scriptMeta()['version'];
    $isLocal = \App\Support\CreativeDesignLicenseVerifier::isLocalDomain(
        \App\Support\CreativeDesignLicenseVerifier::resolveDomain()
    );
@endphp

<div class="content-area cd-pro" data-demo-page="updates">
    <div class="container-fluid px-0">

        <div class="cd-page-head">
            <h3><i class="fas fa-sync-alt text-primary me-2"></i>{{ __('System Updates') }}</h3>
            <span class="cd-live-badge" id="updateLiveBadge">
                <span class="cd-live-dot"></span>
                <span id="updateLiveText">{{ __('Checking...') }}</span>
            </span>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">

                <div class="cd-hero-up">
                    <div class="cd-hero-up__left">
                        <div class="cd-hero-up__icon"><i class="fas fa-newspaper"></i></div>
                        <div>
                            <div class="cd-hero-up__name">{{ $displayScriptName }}</div>
                            <div class="cd-hero-up__ver">
                                {{ __('Running Version') }}: <span>v{{ $displayVersion }}</span>
                            </div>
                        </div>
                    </div>
                    <span class="cd-hero-up__badge {{ $licenseValid ? 'cd-hero-up__badge--ok' : 'cd-hero-up__badge--bad' }}">
                        <i class="fas fa-{{ $licenseValid ? 'shield-alt' : 'exclamation-triangle' }}"></i>
                        {{ $licenseValid ? __('License Verified') : __('License Invalid') }}
                    </span>
                </div>

                @if(!$licenseValid)
                    <div class="alert alert-danger cd-alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>{{ __('Update Restricted') }}:</strong> {{ $licenseMessage ?? __('License verification failed') }}
                        <br><small>{{ __('Domain') }}: <code>{{ $licenseDomain ?? request()->getHost() }}</code></small>
                        — <a href="{{ route('admin.license.info') }}" class="alert-link">{{ __('License Settings') }}</a>
                    </div>
                @endif

                @if($isLocal && $licenseValid)
                    <div class="alert alert-warning cd-alert">
                        <i class="fas fa-info-circle me-2"></i>
                        {{ __('Localhost detected — update check works on production domain only.') }}
                    </div>
                @endif

                <div class="cd-panel">
                    <div class="cd-panel__head">
                        <h4 class="cd-panel__title">
                            <i class="fas fa-cloud-download-alt"></i>
                            {{ __('Available Updates') }}
                        </h4>
                    </div>
                    <div class="cd-panel__body">
                        <div id="updateStatus">
                            <div class="cd-empty cd-empty--loading">
                                <div class="cd-empty__icon"><div class="cd-empty__ring"></div></div>
                                <p class="mb-0 fw-semibold">{{ __('Checking for updates...') }}</p>
                                <small class="text-muted">{{ __('Connecting to Creative Design server') }}</small>
                            </div>
                        </div>
                        <div id="updateList" style="display:none;"></div>
                    </div>
                </div>

                <div class="cd-panel">
                    <div class="cd-panel__head">
                        <h4 class="cd-panel__title">
                            <i class="fas fa-database" style="background:#ecfeff;color:#0891b2;"></i>
                            {{ __('Backup Files') }}
                        </h4>
                    </div>
                    <div class="cd-panel__body">
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                            <button type="button" id="createBackupBtn" class="cd-btn cd-btn--info" data-demo-strict-block="1">
                                <i class="fas fa-save"></i> {{ __('Create Backup') }}
                            </button>
                            <small class="text-muted">{{ __('Code zip + database SQL backup') }}</small>
                        </div>
                        <div id="backupList">
                            <div class="cd-empty cd-empty--loading py-3">
                                <div class="cd-empty__icon"><div class="cd-empty__ring"></div></div>
                                <p class="mb-0 small">{{ __('Loading backups...') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cd-panel">
                    <div class="cd-panel__body">
                        <div class="cd-section-title"><i class="fas fa-server"></i> {{ __('System Environment') }}</div>
                        <div class="cd-info-grid">
                            <div class="cd-info-box">
                                <div class="cd-info-box__label">{{ __('Environment') }}</div>
                                <div class="cd-info-box__value">{{ request()->getHost() }}</div>
                            </div>
                            <div class="cd-info-box">
                                <div class="cd-info-box__label">PHP</div>
                                <div class="cd-info-box__value">{{ PHP_VERSION }}</div>
                            </div>
                            <div class="cd-info-box">
                                <div class="cd-info-box__label">Laravel</div>
                                <div class="cd-info-box__value">{{ app()->version() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentVersion = @json($displayVersion);
    let licenseValid = {{ $licenseValid ? 'true' : 'false' }};

    function setLiveBadge(text, pulsing) {
        document.getElementById('updateLiveText').textContent = text;
        var dot = document.querySelector('#updateLiveBadge .cd-live-dot');
        dot.style.animation = pulsing ? 'cdPulse 2s infinite' : 'none';
    }

    function renderUpdateItems(updates) {
        if (!updates || !updates.length) return '';
        var html = '';
        updates.forEach(function (u) {
            html += '<div class="cd-update-item" data-version="' + u.version + '">';
            html += '<div class="cd-update-item__ver"><i class="fas fa-arrow-up"></i> v' + u.version + ' {{ __('Available') }}</div>';
            if (u.release_notes) html += '<div class="cd-update-item__notes">' + u.release_notes + '</div>';
            html += '<button type="button" class="cd-btn cd-btn--primary btn-update-single" data-demo-strict-block="1" data-version="' + u.version + '" data-download-url="' + (u.download_url || '') + '">';
            html += '<i class="fas fa-download"></i> {{ __('Update Now') }}</button></div>';
        });
        return html;
    }

    function doCheckUpdates() {
        var statusDiv = document.getElementById('updateStatus');
        var listDiv = document.getElementById('updateList');
        setLiveBadge('{{ __('Checking...') }}', true);

        if (!licenseValid) {
            setLiveBadge('{{ __('Blocked') }}', false);
            statusDiv.innerHTML = '<div class="alert alert-danger cd-alert mb-0"><i class="fas fa-ban me-2"></i>{{ __('License verification failed.') }}</div>';
            return;
        }

        fetch(@json(route('admin.updates.check')), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.status === 'success' && data.updates_available) {
                setLiveBadge('{{ __('Update Found') }}', true);
                var updates = (data.update_info && data.update_info.versions) ? data.update_info.versions : [{
                    version: data.latest_version,
                    release_notes: data.release_notes || '',
                    download_url: data.download_url || null
                }];
                statusDiv.innerHTML = '';
                listDiv.innerHTML = renderUpdateItems(updates);
                listDiv.style.display = 'block';
            } else if (data.status === 'success') {
                setLiveBadge('{{ __('Up to Date') }}', false);
                statusDiv.innerHTML = '<div class="cd-empty cd-empty--ok"><div class="cd-empty__icon"><i class="fas fa-check-circle"></i></div><strong>{{ __('Your script is up to date!') }}</strong><p class="mb-0 mt-2 text-muted">{{ __('Running') }} v' + data.current_version + '</p></div>';
                listDiv.style.display = 'none';
            } else {
                setLiveBadge('{{ __('Error') }}', false);
                statusDiv.innerHTML = '<div class="alert alert-danger cd-alert mb-0">' + data.message + '</div>';
            }
        })
        .catch(function () {
            setLiveBadge('{{ __('Error') }}', false);
            statusDiv.innerHTML = '<div class="alert alert-danger cd-alert mb-0">{{ __('Failed to check for updates.') }}</div>';
        });
    }

    function loadBackups() {
        var div = document.getElementById('backupList');
        fetch(@json(route('admin.updates.backups')), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.status === 'success' && data.backups && data.backups.length) {
                var html = '<div class="row g-3">';
                data.backups.forEach(function (b) {
                    var size = b.size > 1048576 ? (b.size / 1048576).toFixed(2) + ' MB' : (b.size / 1024).toFixed(1) + ' KB';
                    var icon = b.type === 'database' ? 'fa-database' : 'fa-file-archive';
                    var label = b.type === 'database' ? '{{ __('Database') }}' : '{{ __('Code Zip') }}';
                    var url = @json(route('admin.updates.backup.download', ['filename' => '__NAME__'])).replace('__NAME__', encodeURIComponent(b.name));
                    html += '<div class="col-md-6 col-lg-4"><div class="cd-backup-card">';
                    html += '<div><i class="fas ' + icon + ' me-2 text-primary"></i><small class="text-muted">' + label + '</small><br><span class="fw-bold small">' + b.name + '</span><br><span class="text-muted" style="font-size:11px">' + size + '</span></div>';
                    html += '<a href="' + url + '" class="cd-btn cd-btn--success" data-demo-strict-block="1" target="_blank"><i class="fas fa-download"></i> {{ __('Download') }}</a></div></div>';
                });
                div.innerHTML = html + '</div>';
            } else {
                div.innerHTML = '<div class="cd-empty py-3"><div class="cd-empty__icon"><i class="fas fa-folder-open"></i></div><p class="mb-0 small text-muted">{{ __('No backup files yet.') }}</p></div>';
            }
        })
        .catch(function () {
            div.innerHTML = '<div class="cd-empty py-3"><p class="mb-0 small text-danger">{{ __('Failed to load backups.') }}</p></div>';
        });
    }

    document.getElementById('createBackupBtn').addEventListener('click', function () {
        if (window.DEMO_MODE) {
            if (typeof window.showDemoPopup === 'function') { window.showDemoPopup(); }
            return;
        }
        var btn = this;
        if (btn.disabled) return;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>{{ __('Creating...') }}';
        fetch(@json(route('admin.updates.create-backup')), {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.status === 'success') { loadBackups(); alert(data.message); }
            else throw new Error(data.message);
        })
        .catch(function (e) { alert(e.message); })
        .finally(function () {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> {{ __('Create Backup') }}';
        });
    });

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-update-single');
        if (!btn) return;
        if (window.DEMO_MODE) {
            e.preventDefault();
            e.stopImmediatePropagation();
            if (typeof window.showDemoPopup === 'function') { window.showDemoPopup(); }
            return;
        }
        var version = btn.getAttribute('data-version');
        var downloadUrl = btn.getAttribute('data-download-url') || '';
        if (!confirm('v' + version + ' {{ __('update? Download and install will start.') }}')) return;

        setLiveBadge('{{ __('Downloading...') }}', true);
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        fetch(@json(route('admin.updates.download')), {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ version: version, download_url: downloadUrl || null })
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.status !== 'success') throw new Error(data.message);
            setLiveBadge('{{ __('Installing...') }}', true);
            return fetch(@json(route('admin.updates.install')), {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ version: version })
            });
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.status === 'success') { alert('{{ __('Update completed!') }}'); location.reload(); }
            else throw new Error(data.message);
        })
        .catch(function (err) {
            setLiveBadge('{{ __('Error') }}', false);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-download"></i> {{ __('Update Now') }}';
            alert(err.message);
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        doCheckUpdates();
        loadBackups();
    });
</script>
@endsection

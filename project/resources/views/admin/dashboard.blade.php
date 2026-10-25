@extends('layouts.admin')

@section('styles')
<style>
.admin-dashboard {
    --dash-bg: #f4f6f9;
    --dash-card: #ffffff;
    --dash-text: #0f172a;
    --dash-muted: #64748b;
    --dash-border: #e2e8f0;
    --dash-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 8px 24px rgba(15, 23, 42, 0.04);
    --dash-accent: #2563eb;
    --dash-success: #059669;
    --dash-warning: #d97706;
    --dash-danger: #dc2626;
    --dash-purple: #7c3aed;
    --dash-slate: #475569;
}

.admin-dashboard .content-area {
    background: var(--dash-bg);
    padding: 24px;
    min-height: calc(100vh - 70px);
}

.admin-dashboard .dash-hero {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 16px;
    box-shadow: var(--dash-shadow);
    padding: 28px 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
}

.admin-dashboard .dash-hero::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #2563eb, #7c3aed);
}

.admin-dashboard .dash-hero__title {
    font-size: 1.65rem;
    font-weight: 700;
    color: var(--dash-text);
    margin: 0 0 6px;
    letter-spacing: -0.02em;
}

.admin-dashboard .dash-hero__sub {
    color: var(--dash-muted);
    margin: 0;
    font-size: 0.95rem;
}

.admin-dashboard .dash-hero__meta {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.admin-dashboard .dash-hero__avatar {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    object-fit: cover;
    border: 2px solid var(--dash-border);
}

.admin-dashboard .dash-hero__date {
    background: #f8fafc;
    border: 1px solid var(--dash-border);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.82rem;
    color: var(--dash-muted);
    white-space: nowrap;
}

.admin-dashboard .dash-hero__date strong {
    display: block;
    color: var(--dash-text);
    font-size: 0.9rem;
    margin-bottom: 2px;
}

.admin-dashboard .dash-stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.admin-dashboard .dash-stat {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 14px;
    box-shadow: var(--dash-shadow);
    padding: 22px 22px 18px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.admin-dashboard .dash-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
}

.admin-dashboard .dash-stat__label {
    font-size: 0.82rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--dash-muted);
    margin-bottom: 8px;
}

.admin-dashboard .dash-stat__value {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
    color: var(--dash-text);
    margin-bottom: 14px;
}

.admin-dashboard .dash-stat__link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.84rem;
    font-weight: 600;
    color: var(--dash-accent);
    text-decoration: none;
}

.admin-dashboard .dash-stat__link:hover {
    color: #1d4ed8;
    text-decoration: none;
}

.admin-dashboard .dash-stat__icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}

.admin-dashboard .dash-stat--blue .dash-stat__icon { background: #eff6ff; color: #2563eb; }
.admin-dashboard .dash-stat--orange .dash-stat__icon { background: #fff7ed; color: #ea580c; }
.admin-dashboard .dash-stat--purple .dash-stat__icon { background: #f5f3ff; color: #7c3aed; }
.admin-dashboard .dash-stat--green .dash-stat__icon { background: #ecfdf5; color: #059669; }
.admin-dashboard .dash-stat--red .dash-stat__icon { background: #fef2f2; color: #dc2626; }
.admin-dashboard .dash-stat--dark .dash-stat__icon { background: #f1f5f9; color: #334155; }
.admin-dashboard .dash-stat--teal .dash-stat__icon { background: #ecfeff; color: #0891b2; }
.admin-dashboard .dash-stat--indigo .dash-stat__icon { background: #eef2ff; color: #4f46e5; }

.admin-dashboard .dash-mini-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.admin-dashboard .dash-mini {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 12px;
    box-shadow: var(--dash-shadow);
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.admin-dashboard .dash-mini__icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #f8fafc;
    color: var(--dash-slate);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.admin-dashboard .dash-mini__value {
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--dash-text);
    line-height: 1.2;
}

.admin-dashboard .dash-mini__label {
    font-size: 0.8rem;
    color: var(--dash-muted);
    margin-top: 2px;
}

.admin-dashboard .dash-panel-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 20px;
}

.admin-dashboard .dash-panel {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 14px;
    box-shadow: var(--dash-shadow);
    overflow: hidden;
}

.admin-dashboard .dash-panel__head {
    padding: 18px 22px;
    border-bottom: 1px solid var(--dash-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.admin-dashboard .dash-panel__title {
    margin: 0;
    font-size: 1rem;
    font-weight: 700;
    color: var(--dash-text);
}

.admin-dashboard .dash-panel__badge {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 999px;
    background: #f1f5f9;
    color: var(--dash-slate);
}

.admin-dashboard .dash-table-wrap {
    overflow-x: auto;
}

.admin-dashboard .dash-table {
    width: 100%;
    margin: 0;
    border-collapse: collapse;
}

.admin-dashboard .dash-table thead th {
    background: #f8fafc;
    color: var(--dash-muted);
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 12px 22px;
    border-bottom: 1px solid var(--dash-border);
}

.admin-dashboard .dash-table tbody td {
    padding: 14px 22px;
    border-bottom: 1px solid #f1f5f9;
    color: var(--dash-text);
    font-size: 0.9rem;
    vertical-align: middle;
}

.admin-dashboard .dash-table tbody tr:last-child td {
    border-bottom: none;
}

.admin-dashboard .dash-table tbody tr:hover {
    background: #fafbfc;
}

.admin-dashboard .dash-empty {
    padding: 36px 22px;
    text-align: center;
    color: var(--dash-muted);
    font-size: 0.9rem;
}

.admin-dashboard .dash-empty i {
    display: block;
    font-size: 1.6rem;
    margin-bottom: 10px;
    opacity: 0.45;
}

/* Traffic Source widget */
.admin-dashboard .dash-traffic {
    background: var(--dash-card);
    border: 1px solid var(--dash-border);
    border-radius: 14px;
    box-shadow: var(--dash-shadow);
    margin-bottom: 24px;
    overflow: hidden;
}

.admin-dashboard .dash-traffic__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 20px 22px 14px;
    border-bottom: 1px solid var(--dash-border);
}

.admin-dashboard .dash-traffic__head h2 {
    margin: 0 0 4px;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--dash-text);
}

.admin-dashboard .dash-traffic__head p {
    margin: 0;
    font-size: 0.84rem;
    color: var(--dash-muted);
}

.admin-dashboard .dash-traffic__grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    padding: 16px 18px 20px;
}

.admin-dashboard .dash-traffic-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    padding: 14px 14px 12px;
    min-width: 0;
}

.admin-dashboard .dash-traffic-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
}

.admin-dashboard .dash-traffic-card__brand {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}

.admin-dashboard .dash-traffic-card__icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.88rem;
    flex-shrink: 0;
}

.admin-dashboard .dash-traffic-card__label {
    font-size: 0.82rem;
    font-weight: 700;
    color: #334155;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.admin-dashboard .dash-traffic-card__count {
    font-size: 1rem;
    font-weight: 800;
    color: var(--dash-text);
    line-height: 1;
}

.admin-dashboard .dash-traffic-card__bar {
    height: 5px;
    background: #eef2f7;
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 8px;
}

.admin-dashboard .dash-traffic-card__bar span {
    display: block;
    height: 100%;
    border-radius: 999px;
}

.admin-dashboard .dash-traffic-card__pct {
    font-size: 0.76rem;
    color: var(--dash-muted);
    font-weight: 600;
}

@media (max-width: 1100px) {
    .admin-dashboard .dash-traffic__grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}

@media (max-width: 767px) {
    .admin-dashboard .content-area { padding: 16px; }
    .admin-dashboard .dash-hero {
        flex-direction: column;
        align-items: flex-start;
        padding: 22px 20px;
    }
    .admin-dashboard .dash-hero__meta { width: 100%; justify-content: space-between; }
}
</style>
@endsection

@section('content')
@php
    $user = Auth::guard('admin')->user();
@endphp

<div class="content-area admin-dashboard">

    <div class="dash-hero">
        <div>
            <h1 class="dash-hero__title">{{ __('Welcome') }}, {{ $user->name }}</h1>
            <p class="dash-hero__sub">{{ __('Here\'s an overview of your activity today') }}</p>
        </div>
        <div class="dash-hero__meta">
            <img
                class="dash-hero__avatar"
                src="{{ $user->photo ? asset('assets/images/admin/'.$user->photo) : asset('assets/images/noimage.png') }}"
                alt="{{ $user->name }}"
            >
            <div class="dash-hero__date">
                <strong>{{ now()->format('d M Y') }}</strong>
                {{ now()->format('h:i A') }}
            </div>
        </div>
    </div>

    <div class="dash-mini-grid">
        <div class="dash-mini">
            <div class="dash-mini__icon"><i class="fas fa-user-shield"></i></div>
            <div>
                <div class="dash-mini__value">{{ number_format($total_admins) }}</div>
                <div class="dash-mini__label">{{ __('Admins') }}</div>
            </div>
        </div>
        <div class="dash-mini">
            <div class="dash-mini__icon"><i class="fas fa-user-plus"></i></div>
            <div>
                <div class="dash-mini__value">{{ number_format($new_users_30) }}</div>
                <div class="dash-mini__label">{{ __('New Users (30 Days)') }}</div>
            </div>
        </div>
        <div class="dash-mini">
            <div class="dash-mini__icon"><i class="fas fa-users"></i></div>
            <div>
                <div class="dash-mini__value">{{ number_format($total_users) }}</div>
                <div class="dash-mini__label">{{ __('Total Users') }}</div>
            </div>
        </div>
        <div class="dash-mini">
            <div class="dash-mini__icon"><i class="fas fa-envelope-open-text"></i></div>
            <div>
                <div class="dash-mini__value">{{ number_format($subscribers_count) }}</div>
                <div class="dash-mini__label">{{ __('Subscribers') }}</div>
            </div>
        </div>
        <div class="dash-mini">
            <div class="dash-mini__icon"><i class="fas fa-font"></i></div>
            <div>
                <div class="dash-mini__value">{{ number_format($total_fonts) }}</div>
                <div class="dash-mini__label">{{ __('Total Fonts') }}</div>
            </div>
        </div>
    </div>

    <div class="dash-panel-grid">
        <div class="dash-panel">
            <div class="dash-panel__head">
                <h2 class="dash-panel__title">{{ __('Recent Users') }}</h2>
                <span class="dash-panel__badge">{{ __('Last 10') }}</span>
            </div>
            @if($recent_users->count())
                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Joined') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_users as $recentUser)
                                <tr>
                                    <td>{{ $recentUser->email }}</td>
                                    <td>{{ $recentUser->created_at?->format('d M Y, h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="dash-empty">
                    <i class="fas fa-users"></i>
                    {{ __('No users found yet.') }}
                </div>
            @endif
        </div>

        <div class="dash-panel">
            <div class="dash-panel__head">
                <h2 class="dash-panel__title">{{ __('Subscribers') }}</h2>
                <span class="dash-panel__badge">{{ __('Last 10') }}</span>
            </div>
            @if($subscribers->count())
                <div class="dash-table-wrap">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('Email') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subscribers as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->email }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="dash-empty">
                    <i class="fas fa-envelope"></i>
                    {{ __('No subscribers yet.') }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

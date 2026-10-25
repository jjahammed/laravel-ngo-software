@extends('customer.layouts.app')

@section('title', 'এফডিআর বিবরণ')
@section('page-title', 'এফডিআর বিবরণ')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">এফডিআর: {{ $account->account_number }}</div>
        <div class="page-subtitle">সার্টিফিকেট নং: {{ $account->certificate_number ?? '—' }}</div>
    </div>
    <a href="{{ route('customer.fdr') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-money-bill-wave"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($account->principal_amount, 2) }}</div>
            <div class="stat-label">মূল টাকা</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-award"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($account->total_maturity, 2) }}</div>
            <div class="stat-label">পরিপক্ক মূল্য</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-percent"></i></div>
        <div>
            <div class="stat-value">{{ $account->interest_rate }}%</div>
            <div class="stat-label">সুদের হার</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-hourglass-half"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($account->interest_earned, 2) }}</div>
            <div class="stat-label">অর্জিত সুদ</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-info-circle"></i> হিসাবের বিবরণ</div></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <div class="stat-label">মেয়াদ</div>
                <strong>{{ $account->tenure_label ?? ($account->duration_months . ' মাস') }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">শুরুর তারিখ</div>
                <strong>{{ optional($account->start_date)->format('d M, Y') ?? '—' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">পরিপক্কতার তারিখ</div>
                <strong>{{ optional($account->maturity_date)->format('d M, Y') ?? '—' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">অবস্থা</div>
                <strong>{{ \App\Models\Ngo\FdrAccount::STATUS_LABELS[$account->status] ?? $account->status }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">অটো রিনিউয়াল</div>
                <strong>{{ $account->auto_renewal ? 'হ্যাঁ' : 'না' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">নমিনি</div>
                <strong>{{ $account->nominee_name ?? '—' }} @if($account->nominee_relation)({{ $account->nominee_relation }})@endif</strong>
            </div>
        </div>
    </div>
</div>
@endsection

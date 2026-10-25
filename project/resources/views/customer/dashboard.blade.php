@extends('customer.layouts.app')

@section('title', 'ড্যাশবোর্ড')
@section('page-title', 'ড্যাশবোর্ড')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">স্বাগতম, {{ $member->name }}</div>
        <div class="page-subtitle">হিসাব নম্বর: {{ $member->account_number }} @if($member->branch) • শাখা: {{ $member->branch->name }} @endif</div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-piggy-bank"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($stats['total_savings'], 2) }}</div>
            <div class="stat-label">মোট সঞ্চয় ব্যালেন্স</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-calendar-check"></i></div>
        <div>
            <div class="stat-value">{{ $stats['active_dps_count'] }}</div>
            <div class="stat-label">সক্রিয় ডিপিএস</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-certificate"></i></div>
        <div>
            <div class="stat-value">{{ $stats['active_fdr_count'] }}</div>
            <div class="stat-label">সক্রিয় এফডিআর (৳ {{ number_format($stats['active_fdr_amount'], 0) }})</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-hand-holding-usd"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($stats['loan_outstanding'], 2) }}</div>
            <div class="stat-label">ঋণ বকেয়া</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-chart-pie"></i></div>
        <div>
            <div class="stat-value">{{ number_format($stats['total_shares']) }}</div>
            <div class="stat-label">মোট শেয়ার (৳ {{ number_format($stats['share_amount'], 0) }})</div>
        </div>
    </div>
</div>

@if($upcomingInstallment)
<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-clock" style="color:var(--warning)"></i> আসন্ন ঋণ কিস্তি</div></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <div class="stat-label">ঋণ নম্বর</div>
                <strong>{{ optional($upcomingInstallment->loan)->loan_number }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">কিস্তি নং</div>
                <strong>{{ $upcomingInstallment->installment_no }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">নির্ধারিত তারিখ</div>
                <strong>{{ optional($upcomingInstallment->due_date)->format('d M, Y') }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">পরিমাণ</div>
                <strong style="color:var(--danger)">৳ {{ number_format($upcomingInstallment->total_due, 2) }}</strong>
            </div>
        </div>
        <a href="{{ route('customer.loans.show', $upcomingInstallment->loan_id) }}" class="btn btn-outline btn-sm">বিস্তারিত দেখুন</a>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fa fa-list"></i> সাম্প্রতিক সঞ্চয় লেনদেন</div>
        <a href="{{ route('customer.savings') }}" class="btn btn-outline btn-sm">সব দেখুন</a>
    </div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>হিসাব</th>
                    <th>ধরন</th>
                    <th style="text-align:right">পরিমাণ</th>
                    <th style="text-align:right">ব্যালেন্স</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $t)
                <tr>
                    <td>{{ optional($t->transaction_date)->format('d M, Y') }}</td>
                    <td>{{ optional($t->savingsAccount)->account_number ?? '—' }}</td>
                    <td>
                        @if($t->type === 'deposit')<span class="badge badge-success">জমা</span>
                        @elseif($t->type === 'withdraw')<span class="badge badge-danger">উত্তোলন</span>
                        @else<span class="badge badge-secondary">{{ $t->type }}</span>@endif
                    </td>
                    <td style="text-align:right">৳ {{ number_format($t->amount, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($t->balance_after, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:var(--text-light);padding:24px">কোনো লেনদেন নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

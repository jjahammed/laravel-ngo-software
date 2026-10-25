@extends('customer.layouts.app')

@section('title', 'সঞ্চয় হিসাব বিবরণ')
@section('page-title', 'সঞ্চয় হিসাব বিবরণ')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">হিসাব: {{ $account->account_number }}</div>
        <div class="page-subtitle">{{ optional($account->scheme)->name ?? 'সঞ্চয় হিসাব' }}</div>
    </div>
    <a href="{{ route('customer.savings') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-wallet"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($account->balance, 2) }}</div>
            <div class="stat-label">বর্তমান ব্যালেন্স</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-percent"></i></div>
        <div>
            <div class="stat-value">{{ $account->interest_rate ?? 0 }}%</div>
            <div class="stat-label">সুদের হার</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-calendar"></i></div>
        <div>
            <div class="stat-value" style="font-size:16px">{{ optional($account->open_date)->format('d M, Y') ?? '—' }}</div>
            <div class="stat-label">খোলার তারিখ</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-exchange-alt"></i> লেনদেনের ইতিহাস</div></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>ভাউচার</th>
                    <th>ধরন</th>
                    <th style="text-align:right">পরিমাণ</th>
                    <th style="text-align:right">ব্যালেন্স</th>
                    <th>মন্তব্য</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td>{{ optional($t->transaction_date)->format('d M, Y') }}</td>
                    <td>{{ $t->voucher_number ?? '—' }}</td>
                    <td>
                        @if($t->type === 'deposit')<span class="badge badge-success">জমা</span>
                        @elseif($t->type === 'withdraw')<span class="badge badge-danger">উত্তোলন</span>
                        @else<span class="badge badge-secondary">{{ $t->type }}</span>@endif
                    </td>
                    <td style="text-align:right">৳ {{ number_format($t->amount, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($t->balance_after, 2) }}</td>
                    <td>{{ $t->remarks ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--text-light);padding:24px">কোনো লেনদেন নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection

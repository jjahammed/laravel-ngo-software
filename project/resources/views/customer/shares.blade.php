@extends('customer.layouts.app')

@section('title', 'শেয়ার')
@section('page-title', 'শেয়ার')

@section('content')
<div class="page-header">
    <div class="page-title">আমার শেয়ার</div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-chart-pie"></i></div>
        <div>
            <div class="stat-value">{{ number_format($totalShares) }}</div>
            <div class="stat-label">মোট শেয়ার সংখ্যা</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-money-bill"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($totalAmount, 2) }}</div>
            <div class="stat-label">মোট শেয়ার মূল্য</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-exchange-alt"></i> শেয়ার লেনদেন</div></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>ভাউচার</th>
                    <th>ধরন</th>
                    <th style="text-align:right">শেয়ার সংখ্যা</th>
                    <th style="text-align:right">প্রতি শেয়ার</th>
                    <th style="text-align:right">মোট পরিমাণ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td>{{ optional($t->transaction_date)->format('d M, Y') }}</td>
                    <td>{{ $t->voucher_number ?? '—' }}</td>
                    <td>
                        @if($t->type === 'purchase' || $t->type === 'buy')<span class="badge badge-success">ক্রয়</span>
                        @elseif($t->type === 'sell' || $t->type === 'withdraw')<span class="badge badge-danger">বিক্রয়</span>
                        @else<span class="badge badge-secondary">{{ $t->type }}</span>@endif
                    </td>
                    <td style="text-align:right">{{ number_format($t->shares) }}</td>
                    <td style="text-align:right">৳ {{ number_format($t->amount_per_share, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($t->total_amount, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--text-light);padding:24px">কোনো শেয়ার লেনদেন নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

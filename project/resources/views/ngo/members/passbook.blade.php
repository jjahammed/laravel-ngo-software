@extends('ngo.layouts.app')
@section('page-title', 'পাসবুক')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">পাসবুক — {{ $member->name }}</div>
        <div class="page-subtitle">
            একাউন্ট: {{ $member->account_number }} |
            শাখা: {{ $member->branch->name ?? '—' }}
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        <button type="button" onclick="window.print()" class="btn btn-outline btn-sm"><i class="fa fa-print"></i> প্রিন্ট</button>
        <a href="{{ route('ngo.members.show', $member) }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> সদস্য বিবরণ</a>
    </div>
</div>

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-piggy-bank"></i></div>
        <div><div class="stat-value">৳{{ number_format($member->savingsAccounts->sum('balance'), 2) }}</div><div class="stat-label">মোট সঞ্চয় ব্যালেন্স</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-hand-holding-usd"></i></div>
        <div><div class="stat-value">৳{{ number_format($member->loans->where('status','active')->sum('outstanding'), 2) }}</div><div class="stat-label">সক্রিয় ঋণ বকেয়া</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-layer-group"></i></div>
        <div><div class="stat-value">{{ $member->dpsAccounts->count() }}</div><div class="stat-label">DPS হিসাব</div></div>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><span class="card-title">সদস্য তথ্য</span></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;font-size:13px;">
            <div><div style="color:var(--text-light)">নাম</div><strong>{{ $member->name }}</strong></div>
            <div><div style="color:var(--text-light)">ফোন</div><strong>{{ $member->phone }}</strong></div>
            <div><div style="color:var(--text-light)">যোগদান</div><strong>{{ $member->join_date?->format('d/m/Y') }}</strong></div>
            <div><div style="color:var(--text-light)">স্ট্যাটাস</div><span class="badge badge-{{ $member->status === 'active' ? 'success' : 'secondary' }}">{{ $member->status }}</span></div>
        </div>
    </div>
</div>

@foreach($member->savingsAccounts as $savings)
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title">সঞ্চয় — {{ $savings->account_number }}</span>
        <strong style="color:var(--secondary)">ব্যালেন্স: ৳{{ number_format($savings->balance, 2) }}</strong>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>তারিখ</th>
                        <th>ধরন</th>
                        <th>পরিমাণ (৳)</th>
                        <th>ব্যালেন্স পরে (৳)</th>
                        <th>ভাউচার</th>
                        <th>মন্তব্য</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($savings->transactions->sortBy('transaction_date') as $tx)
                <tr>
                    <td>{{ $tx->transaction_date?->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $tx->type === 'deposit' ? 'success' : 'warning' }}">
                            {{ $tx->type === 'deposit' ? 'জমা' : 'উত্তোলন' }}
                        </span>
                    </td>
                    <td><strong>{{ $tx->type === 'deposit' ? '+' : '-' }}৳{{ number_format($tx->amount, 2) }}</strong></td>
                    <td>৳{{ number_format($tx->balance_after, 2) }}</td>
                    <td><code>{{ $tx->voucher_number ?? '—' }}</code></td>
                    <td>{{ $tx->remarks ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:20px;color:var(--text-light)">কোনো লেনদেন নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach

@foreach($member->loans as $loan)
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title">ঋণ — {{ $loan->loan_number }}</span>
        <span>
            বকেয়া: <strong style="color:var(--danger)">৳{{ number_format($loan->outstanding, 2) }}</strong>
            <span class="badge badge-{{ $loan->status === 'active' ? 'warning' : 'success' }}" style="margin-left:8px">{{ $loan->status }}</span>
        </span>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>তারিখ</th>
                        <th>মূলধন (৳)</th>
                        <th>সুদ (৳)</th>
                        <th>জরিমানা (৳)</th>
                        <th>মোট (৳)</th>
                        <th>বকেয়া পরে (৳)</th>
                        <th>ভাউচার</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($loan->repayments->sortBy('payment_date') as $rep)
                <tr>
                    <td>{{ $rep->payment_date?->format('d/m/Y') }}</td>
                    <td>৳{{ number_format($rep->principal_paid, 2) }}</td>
                    <td>৳{{ number_format($rep->interest_paid, 2) }}</td>
                    <td>৳{{ number_format($rep->penalty_paid, 2) }}</td>
                    <td><strong>৳{{ number_format($rep->total_paid, 2) }}</strong></td>
                    <td>৳{{ number_format($rep->outstanding_after, 2) }}</td>
                    <td><code>{{ $rep->voucher_number ?? '—' }}</code></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-light)">কোনো পরিশোধ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endforeach

@if($member->savingsAccounts->isEmpty() && $member->loans->isEmpty())
<div class="card">
    <div class="card-body" style="text-align:center;padding:40px;color:var(--text-light)">
        <i class="fa fa-book" style="font-size:32px;margin-bottom:12px;display:block"></i>
        এই সদস্যের কোনো সঞ্চয় বা ঋণ লেনদেন নেই
    </div>
</div>
@endif
@endsection

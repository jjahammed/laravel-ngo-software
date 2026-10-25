@extends('ngo.layouts.app')
@section('page-title', 'সদস্য স্টেটমেন্ট')
@section('content')
<div class="page-header">
    <div><div class="page-title">সদস্য স্টেটমেন্ট</div></div>
    <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fa fa-print"></i> প্রিন্ট</button>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">সদস্য একাউন্ট নং <span style="color:red">*</span></label>
                <input type="text" name="account_number" class="form-control" value="{{ request('account_number') }}" placeholder="যেমন: MEM001" required>
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শুরুর তারিখ</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শেষ তারিখ</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
        </form>
    </div>
</div>

@if(request('account_number'))
@if($member)
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <strong style="font-size:16px;">{{ $member->name }}</strong><br>
                <span style="color:var(--text-light)">একাউন্ট: {{ $member->account_number }} | শাখা: {{ $member->branch->name ?? '—' }}</span>
            </div>
            <div style="text-align:right;">
                <span style="color:var(--text-light)">ফোন: {{ $member->phone }}</span>
            </div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">সঞ্চয় লেনদেন</span></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead><tr><th>তারিখ</th><th>ধরন</th><th>পরিমাণ</th><th>ব্যালেন্স</th></tr></thead>
                    <tbody>
                    @forelse($savingsTransactions as $tx)
                    <tr>
                        <td>{{ $tx->transaction_date?->format('d/m/Y') }}</td>
                        <td><span class="badge badge-{{ $tx->type === 'deposit' ? 'success' : 'warning' }}">{{ $tx->type }}</span></td>
                        <td>৳{{ number_format($tx->amount, 2) }}</td>
                        <td>৳{{ number_format($tx->balance_after, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:20px;color:var(--text-light)">কোনো লেনদেন নেই</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">ঋণ পরিশোধ</span></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead><tr><th>তারিখ</th><th>মূলধন</th><th>সুদ</th><th>মোট</th></tr></thead>
                    <tbody>
                    @forelse($loanRepayments as $rep)
                    <tr>
                        <td>{{ $rep->payment_date?->format('d/m/Y') }}</td>
                        <td>৳{{ number_format($rep->principal_paid, 2) }}</td>
                        <td>৳{{ number_format($rep->interest_paid, 2) }}</td>
                        <td><strong>৳{{ number_format($rep->total_paid, 2) }}</strong></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:20px;color:var(--text-light)">কোনো পরিশোধ নেই</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@else
<div class="card"><div class="card-body" style="text-align:center;padding:40px;color:var(--text-light)">
    <i class="fa fa-search" style="font-size:32px;margin-bottom:12px;display:block"></i>
    একাউন্ট নং "{{ request('account_number') }}" দিয়ে কোনো সদস্য পাওয়া যায়নি
</div></div>
@endif
@endif
@endsection

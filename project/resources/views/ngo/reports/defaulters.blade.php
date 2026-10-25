@extends('ngo.layouts.app')
@section('page-title', 'খেলাপি রিপোর্ট')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">খেলাপি ঋণগ্রহীতা রিপোর্ট</div>
        <div class="page-subtitle">মেয়াদোত্তীর্ণ কিস্তি সহ ঋণ হিসাব</div>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fa fa-print"></i> প্রিন্ট</button>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
        </form>
    </div>
</div>

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-exclamation-triangle"></i></div>
        <div><div class="stat-value">{{ $loans->count() }}</div><div class="stat-label">খেলাপি ঋণ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-money-bill"></i></div>
        <div><div class="stat-value">৳{{ number_format($loans->sum('outstanding')) }}</div><div class="stat-label">মোট বকেয়া</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-clock"></i></div>
        <div><div class="stat-value">৳{{ number_format($loans->sum('overdue_amount')) }}</div><div class="stat-label">মেয়াদোত্তীর্ণ পরিমাণ</div></div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>ঋণ নং</th>
                        <th>সদস্য</th>
                        <th>শাখা</th>
                        <th>মূলধন</th>
                        <th>বকেয়া</th>
                        <th>মেয়াদোত্তীর্ণ</th>
                        <th>বিতরণের তারিখ</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td><strong>{{ $loan->loan_number }}</strong></td>
                    <td>
                        {{ $loan->member->name ?? '—' }}<br>
                        <small style="color:var(--text-light)">{{ $loan->member->account_number ?? '' }}</small>
                    </td>
                    <td>{{ $loan->member->branch->name ?? $loan->branch->name ?? '—' }}</td>
                    <td>৳{{ number_format($loan->principal_amount) }}</td>
                    <td><strong style="color:var(--danger)">৳{{ number_format($loan->outstanding) }}</strong></td>
                    <td>৳{{ number_format($loan->overdue_amount ?? 0) }}</td>
                    <td>{{ $loan->disbursement_date?->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">কোনো খেলাপি ঋণ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

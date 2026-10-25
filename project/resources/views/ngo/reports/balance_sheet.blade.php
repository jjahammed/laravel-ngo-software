@extends('ngo.layouts.app')
@section('page-title', 'ব্যালেন্স শীট')
@section('content')
<div class="page-header">
    <div><div class="page-title">ব্যালেন্স শীট (Balance Sheet)</div></div>
    <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fa fa-print"></i> প্রিন্ট</button>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:160px;">
                <label class="form-label">তারিখ পর্যন্ত</label>
                <input type="date" name="as_of" class="form-control" value="{{ $asOf }}">
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
        </form>
    </div>
</div>

@php
$totalAssets = 0; $totalLiabilities = 0; $totalEquity = 0;
$balances = ['asset' => [], 'liability' => [], 'equity' => []];
foreach (['asset', 'liability', 'equity'] as $type) {
    foreach ($groups[$type] as $head) {
        $debit = $head->voucherItems->sum('debit');
        $credit = $head->voucherItems->sum('credit');
        $bal = in_array($type, ['asset']) ? ($debit - $credit) : ($credit - $debit);
        if ($bal != 0) $balances[$type][] = ['name' => $head->name, 'balance' => $bal];
        if ($type === 'asset') $totalAssets += $bal;
        elseif ($type === 'liability') $totalLiabilities += $bal;
        else $totalEquity += $bal;
    }
}
@endphp

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-building"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalAssets, 2) }}</div><div class="stat-label">মোট সম্পদ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-file-invoice"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalLiabilities, 2) }}</div><div class="stat-label">মোট দায়</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-coins"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalEquity, 2) }}</div><div class="stat-label">মোট মূলধন</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;">
    @foreach(['asset'=>'সম্পদ','liability'=>'দায়','equity'=>'মূলধন'] as $type => $label)
    <div class="card">
        <div class="card-header"><span class="card-title">{{ $label }}</span></div>
        <div class="card-body">
            @forelse($balances[$type] as $row)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:13px;">
                <span>{{ $row['name'] }}</span>
                <strong>৳{{ number_format($row['balance'], 2) }}</strong>
            </div>
            @empty
            <p style="text-align:center;color:var(--text-light);padding:20px;">কোনো ডেটা নেই</p>
            @endforelse
        </div>
    </div>
    @endforeach
</div>

<div class="card" style="margin-top:20px;">
    <div class="card-body" style="text-align:center;padding:16px;font-weight:700;">
        সম্পদ (৳{{ number_format($totalAssets, 2) }}) =
        দায় (৳{{ number_format($totalLiabilities, 2) }}) + মূলধন (৳{{ number_format($totalEquity, 2) }})
        <span class="badge badge-{{ abs($totalAssets - $totalLiabilities - $totalEquity) < 1 ? 'success' : 'danger' }}" style="margin-left:8px;">
            {{ abs($totalAssets - $totalLiabilities - $totalEquity) < 1 ? '✓' : '✗' }}
        </span>
    </div>
</div>
@endsection

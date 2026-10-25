@extends('ngo.layouts.app')
@section('page-title', 'আয়-ব্যয় বিবরণী')
@section('content')
<div class="page-header">
    <div><div class="page-title">আয়-ব্যয় বিবরণী (Income & Expense)</div></div>
    <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fa fa-print"></i> প্রিন্ট</button>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শুরুর তারিখ</label>
                <input type="date" name="from" class="form-control" value="{{ $from }}">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শেষ তারিখ</label>
                <input type="date" name="to" class="form-control" value="{{ $to }}">
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
        </form>
    </div>
</div>

@php
$totalIncome = $income->sum(fn($h) => $h->voucherItems->sum('credit') - $h->voucherItems->sum('debit'));
$totalExpense = $expense->sum(fn($h) => $h->voucherItems->sum('debit') - $h->voucherItems->sum('credit'));
$netProfit = $totalIncome - $totalExpense;
@endphp

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-arrow-up"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalIncome, 2) }}</div><div class="stat-label">মোট আয়</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-arrow-down"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalExpense, 2) }}</div><div class="stat-label">মোট ব্যয়</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon {{ $netProfit >= 0 ? 'blue' : 'orange' }}"><i class="fa fa-chart-line"></i></div>
        <div><div class="stat-value">৳{{ number_format($netProfit, 2) }}</div><div class="stat-label">{{ $netProfit >= 0 ? 'নিট লাভ' : 'নিট ক্ষতি' }}</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">আয়</span><strong style="color:var(--secondary)">৳{{ number_format($totalIncome, 2) }}</strong></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead><tr><th>হেড</th><th>পরিমাণ (৳)</th></tr></thead>
                    <tbody>
                    @foreach($income as $head)
                    @php $amt = $head->voucherItems->sum('credit') - $head->voucherItems->sum('debit'); @endphp
                    @if($amt > 0)
                    <tr><td>{{ $head->name }}</td><td>{{ number_format($amt, 2) }}</td></tr>
                    @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">ব্যয়</span><strong style="color:var(--danger)">৳{{ number_format($totalExpense, 2) }}</strong></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead><tr><th>হেড</th><th>পরিমাণ (৳)</th></tr></thead>
                    <tbody>
                    @foreach($expense as $head)
                    @php $amt = $head->voucherItems->sum('debit') - $head->voucherItems->sum('credit'); @endphp
                    @if($amt > 0)
                    <tr><td>{{ $head->name }}</td><td>{{ number_format($amt, 2) }}</td></tr>
                    @endif
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

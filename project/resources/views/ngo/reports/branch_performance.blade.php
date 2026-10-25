@extends('ngo.layouts.app')
@section('page-title', 'শাখা পারফরম্যান্স')
@section('content')
<div class="page-header">
    <div><div class="page-title">শাখা পারফরম্যান্স রিপোর্ট</div></div>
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
$totalMembers = $branches->sum('active_members');
$totalSavings = $branches->sum('total_savings');
$totalOutstanding = $branches->sum('total_outstanding');
$totalDisbursed = $branches->sum('total_disbursed');
@endphp

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-users"></i></div>
        <div><div class="stat-value">{{ number_format($totalMembers) }}</div><div class="stat-label">সক্রিয় সদস্য</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-piggy-bank"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalSavings) }}</div><div class="stat-label">মোট সঞ্চয়</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-hand-holding-usd"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalDisbursed) }}</div><div class="stat-label">মোট ঋণ বিতরণ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-exclamation-circle"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalOutstanding) }}</div><div class="stat-label">মোট বকেয়া</div></div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>শাখা</th>
                        <th>কোড</th>
                        <th>সক্রিয় সদস্য</th>
                        <th>মোট সঞ্চয়</th>
                        <th>ঋণ বিতরণ</th>
                        <th>বকেয়া ঋণ</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($branches as $br)
                <tr>
                    <td><strong>{{ $br->name }}</strong></td>
                    <td><code>{{ $br->code }}</code></td>
                    <td>{{ number_format($br->active_members) }}</td>
                    <td>৳{{ number_format($br->total_savings ?? 0) }}</td>
                    <td>৳{{ number_format($br->total_disbursed ?? 0) }}</td>
                    <td><strong style="color:var(--danger)">৳{{ number_format($br->total_outstanding ?? 0) }}</strong></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-light)">কোনো শাখা নেই</td></tr>
                @endforelse
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg);font-weight:700;">
                        <td colspan="2" style="text-align:right">মোট</td>
                        <td>{{ number_format($totalMembers) }}</td>
                        <td>৳{{ number_format($totalSavings) }}</td>
                        <td>৳{{ number_format($totalDisbursed) }}</td>
                        <td>৳{{ number_format($totalOutstanding) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

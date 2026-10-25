@extends('ngo.layouts.app')
@section('page-title', 'ক্যাশ বুক')
@section('content')
<div class="page-header">
    <div><div class="page-title">ক্যাশ বুক (Cash Book)</div></div>
    <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fa fa-print"></i> প্রিন্ট</button>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শুরুর তারিখ</label>
                <input type="date" name="from" class="form-control" value="{{ $from }}">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শেষ তারিখ</label>
                <input type="date" name="to" class="form-control" value="{{ $to }}">
            </div>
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

@php
$totalDebit = $entries->sum('debit');
$totalCredit = $entries->sum('credit');
@endphp

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-arrow-down"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalDebit, 2) }}</div><div class="stat-label">মোট প্রবেশ (ডেবিট)</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-arrow-up"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalCredit, 2) }}</div><div class="stat-label">মোট প্রস্থান (ক্রেডিট)</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-wallet"></i></div>
        <div><div class="stat-value">৳{{ number_format($totalDebit - $totalCredit, 2) }}</div><div class="stat-label">নিট ব্যালেন্স</div></div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>তারিখ</th>
                        <th>ভাউচার নং</th>
                        <th>অ্যাকাউন্ট</th>
                        <th>বিবরণ</th>
                        <th>প্রবেশ (৳)</th>
                        <th>প্রস্থান (৳)</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($entries as $entry)
                <tr>
                    <td>{{ $entry->voucher->voucher_date?->format('d/m/Y') }}</td>
                    <td><code>{{ $entry->voucher->voucher_number ?? '' }}</code></td>
                    <td>{{ $entry->accountHead->name ?? '—' }}</td>
                    <td>{{ $entry->narration ?? $entry->voucher->narration ?? '—' }}</td>
                    <td>{{ $entry->debit > 0 ? '৳' . number_format($entry->debit, 2) : '—' }}</td>
                    <td>{{ $entry->credit > 0 ? '৳' . number_format($entry->credit, 2) : '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-light)">কোনো এন্ট্রি নেই</td></tr>
                @endforelse
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg);font-weight:700;">
                        <td colspan="4" style="text-align:right">মোট</td>
                        <td>৳{{ number_format($totalDebit, 2) }}</td>
                        <td>৳{{ number_format($totalCredit, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'ট্রায়াল ব্যালেন্স')
@section('content')
<div class="page-header">
    <div><div class="page-title">ট্রায়াল ব্যালেন্স (Trial Balance)</div></div>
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
$totalDebit = $rows->sum('debit');
$totalCredit = $rows->sum('credit');
@endphp

<div class="card">
    <div class="card-header">
        <span class="card-title">তারিখ: {{ \Carbon\Carbon::parse($asOf)->format('d/m/Y') }} পর্যন্ত</span>
        <span class="badge badge-{{ abs($totalDebit - $totalCredit) < 0.01 ? 'success' : 'danger' }}">
            {{ abs($totalDebit - $totalCredit) < 0.01 ? 'ভারসাম্যপূর্ণ' : 'অসামঞ্জস্য' }}
        </span>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>কোড</th>
                        <th>অ্যাকাউন্ট হেড</th>
                        <th>ধরন</th>
                        <th>ডেবিট (৳)</th>
                        <th>ক্রেডিট (৳)</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                <tr>
                    <td><code>{{ $row['head']->code }}</code></td>
                    <td>{{ $row['head']->name }}</td>
                    <td><span class="badge badge-info">{{ $row['head']->type }}</span></td>
                    <td>{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '—' }}</td>
                    <td>{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-light)">কোনো ডেটা নেই</td></tr>
                @endforelse
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg);font-weight:700;">
                        <td colspan="3" style="text-align:right">মোট</td>
                        <td>৳{{ number_format($totalDebit, 2) }}</td>
                        <td>৳{{ number_format($totalCredit, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

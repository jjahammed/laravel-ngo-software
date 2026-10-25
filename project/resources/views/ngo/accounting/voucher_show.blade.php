@extends('ngo.layouts.app')
@section('page-title', 'ভাউচার বিবরণ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ভাউচার — {{ $voucher->voucher_number }}</div>
        <div class="page-subtitle">
            ধরন: <span class="badge badge-info">{{ $voucher->type }}</span> |
            তারিখ: {{ $voucher->voucher_date?->format('d/m/Y') }}
        </div>
    </div>
    <a href="{{ route('ngo.accounting.vouchers') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
</div>

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-file-invoice"></i></div>
        <div><div class="stat-value">{{ $voucher->voucher_number }}</div><div class="stat-label">ভাউচার নং</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-money-bill"></i></div>
        <div><div class="stat-value">৳{{ number_format($voucher->total_amount, 2) }}</div><div class="stat-label">মোট পরিমাণ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-building"></i></div>
        <div><div class="stat-value">{{ $voucher->branch->name ?? 'সব শাখা' }}</div><div class="stat-label">শাখা</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-check"></i></div>
        <div><div class="stat-value">{{ $voucher->status }}</div><div class="stat-label">স্ট্যাটাস</div></div>
    </div>
</div>

@if($voucher->narration)
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;font-size:14px;">
        <strong>বিবরণ:</strong> {{ $voucher->narration }}
    </div>
</div>
@endif

<div class="card">
    <div class="card-header"><span class="card-title">ভাউচার আইটেম</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>অ্যাকাউন্ট হেড</th>
                        <th>কোড</th>
                        <th>ডেবিট (৳)</th>
                        <th>ক্রেডিট (৳)</th>
                        <th>বিবরণ</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($voucher->items as $item)
                <tr>
                    <td>{{ $item->accountHead->name ?? '—' }}</td>
                    <td><code>{{ $item->accountHead->code ?? '' }}</code></td>
                    <td>{{ $item->debit > 0 ? '৳' . number_format($item->debit, 2) : '—' }}</td>
                    <td>{{ $item->credit > 0 ? '৳' . number_format($item->credit, 2) : '—' }}</td>
                    <td>{{ $item->narration ?? '—' }}</td>
                </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg);font-weight:700;">
                        <td colspan="2" style="text-align:right">মোট</td>
                        <td>৳{{ number_format($voucher->items->sum('debit'), 2) }}</td>
                        <td>৳{{ number_format($voucher->items->sum('credit'), 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

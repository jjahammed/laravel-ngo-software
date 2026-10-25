@extends('staff.layouts.app')
@section('title', 'কালেকশন বিবরণ')
@section('page-title', 'কালেকশন বিবরণ')
@section('content')

@php
    $statusColors = ['draft'=>'secondary','submitted'=>'warning','verified'=>'success'];
    $statusLabels = ['draft'=>'খসড়া','submitted'=>'জমাকৃত','verified'=>'যাচাইকৃত'];
@endphp

<div class="page-header">
    <div>
        <div class="page-title">কালেকশন — {{ $sheet->collection_date?->format('d/m/Y') }}</div>
        <div class="page-subtitle">{{ $sheet->center->name ?? '—' }} • {{ $sheet->branch->name ?? '—' }}</div>
    </div>
    <a href="{{ route('staff.collections') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> তালিকায় ফিরুন</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-piggy-bank"></i></div>
        <div><div class="stat-value">৳{{ number_format($sheet->total_savings, 0) }}</div><div class="stat-label">মোট সঞ্চয়</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-hand-holding-usd"></i></div>
        <div><div class="stat-value">৳{{ number_format($sheet->total_loan_repayment, 0) }}</div><div class="stat-label">ঋণ কিস্তি</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-coins"></i></div>
        <div><div class="stat-value">৳{{ number_format($sheet->total_dps, 0) }}</div><div class="stat-label">ডিপিএস</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-wallet"></i></div>
        <div><div class="stat-value">৳{{ number_format($sheet->grand_total, 0) }}</div><div class="stat-label">গ্র্যান্ড টোটাল</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-list"></i> সদস্যভিত্তিক এন্ট্রি</span>
        <span class="badge badge-{{ $statusColors[$sheet->status] ?? 'secondary' }}">{{ $statusLabels[$sheet->status] ?? $sheet->status }}</span>
    </div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>সদস্য</th>
                    <th>একাউন্ট</th>
                    <th>সঞ্চয়</th>
                    <th>ঋণ কিস্তি</th>
                    <th>ডিপিএস</th>
                    <th>জরিমানা</th>
                    <th>মোট</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sheet->entries as $i => $entry)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $entry->member->name ?? '—' }}</td>
                    <td>{{ $entry->member->account_number ?? '—' }}</td>
                    <td>৳{{ number_format($entry->savings_amount, 2) }}</td>
                    <td>৳{{ number_format($entry->loan_repayment, 2) }}</td>
                    <td>৳{{ number_format($entry->dps_amount, 2) }}</td>
                    <td>৳{{ number_format($entry->penalty, 2) }}</td>
                    <td><strong>৳{{ number_format($entry->total, 2) }}</strong></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:24px;">কোনো এন্ট্রি নেই</td></tr>
                @endforelse
            </tbody>
            @if($sheet->entries->count())
            <tfoot>
                <tr>
                    <td colspan="3">সর্বমোট</td>
                    <td>৳{{ number_format($sheet->entries->sum('savings_amount'), 2) }}</td>
                    <td>৳{{ number_format($sheet->entries->sum('loan_repayment'), 2) }}</td>
                    <td>৳{{ number_format($sheet->entries->sum('dps_amount'), 2) }}</td>
                    <td>৳{{ number_format($sheet->entries->sum('penalty'), 2) }}</td>
                    <td>৳{{ number_format($sheet->entries->sum('total'), 2) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

@endsection

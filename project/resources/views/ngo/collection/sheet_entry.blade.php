@extends('ngo.layouts.app')
@section('page-title', 'কালেকশন এন্ট্রি')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">কালেকশন এন্ট্রি — {{ $sheet->collection_date?->format('d/m/Y') }}</div>
        <div class="page-subtitle">
            সেন্টার: {{ $sheet->center->name ?? '' }} |
            শাখা: {{ $sheet->center->branch->name ?? $sheet->branch->name ?? '' }}
        </div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('ngo.collection.sheet.print', $sheet) }}" class="btn btn-outline btn-sm" target="_blank"><i class="fa fa-print"></i> প্রিন্ট</a>
        <a href="{{ route('ngo.collection.sheets') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরুন</a>
    </div>
</div>

@php
$existingEntries = $sheet->entries->keyBy('member_id');
@endphp

<form action="{{ route('ngo.collection.sheet.entries.save', $sheet) }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header">
            <span class="card-title">সদস্যদের কালেকশন এন্ট্রি</span>
            <span class="badge badge-{{ $sheet->status === 'verified' ? 'success' : 'warning' }}">{{ $sheet->status }}</span>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead>
                        <tr>
                            <th>সদস্য</th>
                            <th>একাউন্ট নং</th>
                            <th>সঞ্চয় (৳)</th>
                            <th>ঋণ পরিশোধ (৳)</th>
                            <th>DPS (৳)</th>
                            <th>জরিমানা (৳)</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($members as $idx => $member)
                    @php $entry = $existingEntries->get($member->id); @endphp
                    <tr>
                        <td><strong>{{ $member->name }}</strong></td>
                        <td>{{ $member->account_number }}</td>
                        <td>
                            <input type="hidden" name="entries[{{ $idx }}][member_id]" value="{{ $member->id }}">
                            <input type="number" name="entries[{{ $idx }}][savings_amount]" class="form-control" min="0" step="0.01"
                                value="{{ $entry->savings_amount ?? 0 }}" style="min-width:100px">
                        </td>
                        <td>
                            <input type="number" name="entries[{{ $idx }}][loan_repayment]" class="form-control" min="0" step="0.01"
                                value="{{ $entry->loan_repayment ?? 0 }}" style="min-width:100px">
                        </td>
                        <td>
                            <input type="number" name="entries[{{ $idx }}][dps_amount]" class="form-control" min="0" step="0.01"
                                value="{{ $entry->dps_amount ?? 0 }}" style="min-width:100px">
                        </td>
                        <td>
                            <input type="number" name="entries[{{ $idx }}][penalty]" class="form-control" min="0" step="0.01"
                                value="{{ $entry->penalty ?? 0 }}" style="min-width:100px">
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <strong>মোট সঞ্চয়:</strong> ৳{{ number_format($sheet->total_savings, 2) }} |
                <strong>মোট ঋণ:</strong> ৳{{ number_format($sheet->total_loan_repayment, 2) }} |
                <strong>মোট DPS:</strong> ৳{{ number_format($sheet->total_dps, 2) }} |
                <strong>গ্র্যান্ড টোটাল:</strong> ৳{{ number_format($sheet->grand_total, 2) }}
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> এন্ট্রি সংরক্ষণ করুন</button>
        </div>
    </div>
</form>
@endsection

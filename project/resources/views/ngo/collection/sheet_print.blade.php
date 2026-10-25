@extends('ngo.layouts.app')
@section('page-title', 'কালেকশন শীট প্রিন্ট')
@section('content')
<style>
@media print {
    .ngo-sidebar, .ngo-header, .page-header .btn, .no-print { display: none !important; }
    .ngo-main { margin-left: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ccc; }
}
.print-header { text-align: center; margin-bottom: 20px; }
.print-header h2 { margin: 0 0 4px; font-size: 20px; }
.print-meta { display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 13px; }
</style>

<div class="page-header no-print">
    <div><div class="page-title">কালেকশন শীট প্রিন্ট</div></div>
    <div style="display:flex;gap:8px;">
        <button onclick="window.print()" class="btn btn-primary"><i class="fa fa-print"></i> প্রিন্ট করুন</button>
        <a href="{{ route('ngo.collection.sheet.entry', $sheet) }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:24px;">
        <div class="print-header">
            <h2>কালেকশন শীট</h2>
            <p style="color:var(--text-light);margin:0;">{{ $sheet->center->name ?? '' }} — {{ $sheet->branch->name ?? '' }}</p>
        </div>

        <div class="print-meta">
            <div>
                <strong>তারিখ:</strong> {{ $sheet->collection_date?->format('d/m/Y') }}<br>
                <strong>সেন্টার:</strong> {{ $sheet->center->name ?? '—' }} ({{ $sheet->center->code ?? '' }})
            </div>
            <div style="text-align:right;">
                <strong>শাখা:</strong> {{ $sheet->branch->name ?? '—' }}<br>
                <strong>স্ট্যাটাস:</strong> {{ $sheet->status }}
            </div>
        </div>

        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>ক্রম</th>
                        <th>সদস্য</th>
                        <th>একাউন্ট নং</th>
                        <th>সঞ্চয়</th>
                        <th>ঋণ</th>
                        <th>DPS</th>
                        <th>জরিমানা</th>
                        <th>মোট</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sheet->entries as $idx => $entry)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $entry->member->name ?? '—' }}</td>
                    <td>{{ $entry->member->account_number ?? '—' }}</td>
                    <td>৳{{ number_format($entry->savings_amount, 2) }}</td>
                    <td>৳{{ number_format($entry->loan_repayment, 2) }}</td>
                    <td>৳{{ number_format($entry->dps_amount, 2) }}</td>
                    <td>৳{{ number_format($entry->penalty, 2) }}</td>
                    <td><strong>৳{{ number_format($entry->total, 2) }}</strong></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-light)">কোনো এন্ট্রি নেই</td></tr>
                @endforelse
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg);font-weight:700;">
                        <td colspan="3" style="text-align:right">মোট</td>
                        <td>৳{{ number_format($sheet->total_savings, 2) }}</td>
                        <td>৳{{ number_format($sheet->total_loan_repayment, 2) }}</td>
                        <td>৳{{ number_format($sheet->total_dps, 2) }}</td>
                        <td>—</td>
                        <td>৳{{ number_format($sheet->grand_total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="display:flex;justify-content:space-between;margin-top:40px;font-size:13px;">
            <div style="border-top:1px solid #333;width:200px;padding-top:8px;text-align:center;">ফিল্ড অফিসার স্বাক্ষর</div>
            <div style="border-top:1px solid #333;width:200px;padding-top:8px;text-align:center;">ব্রাঞ্চ ম্যানেজার স্বাক্ষর</div>
        </div>
    </div>
</div>
@endsection

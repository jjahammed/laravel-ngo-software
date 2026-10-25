@extends('customer.layouts.app')

@section('title', 'পাসবুক')
@section('page-title', 'পাসবুক')

@push('styles')
<style>
@media print {
    .ngo-sidebar, .ngo-header, .no-print { display: none !important; }
    .ngo-main { margin: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; }
    body { background: #fff; }
}
.passbook-head { text-align:center; margin-bottom:16px; }
.passbook-head h2 { font-size:18px; color:var(--primary-dark); }
.passbook-head p { font-size:13px; color:var(--text-light); }
</style>
@endpush

@section('content')
<div class="page-header no-print">
    <div>
        <div class="page-title">পাসবুক</div>
        <div class="page-subtitle">সঞ্চয় ও ঋণ লেনদেনের সমন্বিত বিবরণ</div>
    </div>
    <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fa fa-print"></i> প্রিন্ট করুন</button>
</div>

<div class="card">
    <div class="card-body">
        <div class="passbook-head">
            <h2>{{ $gs->title ?? 'NGO' }}</h2>
            <p>পাসবুক — {{ $member->name }} (হিসাব: {{ $member->account_number }})</p>
            @if($member->branch)<p>শাখা: {{ $member->branch->name }}</p>@endif
        </div>
    </div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>ধরন</th>
                    <th>রেফারেন্স</th>
                    <th>বিবরণ</th>
                    <th>ভাউচার</th>
                    <th style="text-align:right">ডেবিট</th>
                    <th style="text-align:right">ক্রেডিট</th>
                    <th style="text-align:right">ব্যালেন্স</th>
                </tr>
            </thead>
            <tbody>
                @php $totalDebit = 0; $totalCredit = 0; @endphp
                @forelse($entries as $e)
                @php $totalDebit += $e->debit; $totalCredit += $e->credit; @endphp
                <tr>
                    <td>{{ optional($e->date)->format('d M, Y') }}</td>
                    <td>
                        @if($e->category === 'সঞ্চয়')<span class="badge badge-info">{{ $e->category }}</span>
                        @else<span class="badge badge-purple">{{ $e->category }}</span>@endif
                    </td>
                    <td>{{ $e->reference ?? '—' }}</td>
                    <td>{{ $e->particulars }}</td>
                    <td>{{ $e->voucher ?? '—' }}</td>
                    <td style="text-align:right">{{ $e->debit ? '৳ ' . number_format($e->debit, 2) : '—' }}</td>
                    <td style="text-align:right">{{ $e->credit ? '৳ ' . number_format($e->credit, 2) : '—' }}</td>
                    <td style="text-align:right">{{ $e->balance !== null ? '৳ ' . number_format($e->balance, 2) : '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:24px">কোনো লেনদেন নেই</td></tr>
                @endforelse
            </tbody>
            @if($entries->count())
            <tfoot>
                <tr>
                    <td colspan="5">মোট</td>
                    <td style="text-align:right">৳ {{ number_format($totalDebit, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($totalCredit, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection

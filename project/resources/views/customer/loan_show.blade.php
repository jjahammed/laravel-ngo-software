@extends('customer.layouts.app')

@section('title', 'ঋণ বিবরণ')
@section('page-title', 'ঋণ বিবরণ')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ঋণ: {{ $loan->loan_number }}</div>
        <div class="page-subtitle">{{ optional($loan->scheme)->name ?? 'ঋণ হিসাব' }}</div>
    </div>
    <a href="{{ route('customer.loans') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-money-bill-wave"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($loan->principal_amount, 2) }}</div>
            <div class="stat-label">মূল টাকা</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-receipt"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($loan->total_payable, 2) }}</div>
            <div class="stat-label">মোট পরিশোধযোগ্য</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-check-circle"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($loan->total_paid, 2) }}</div>
            <div class="stat-label">পরিশোধিত</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-exclamation-circle"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($loan->outstanding, 2) }}</div>
            <div class="stat-label">বকেয়া</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-calendar-alt"></i> কিস্তির সময়সূচি</div></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>কিস্তি নং</th>
                    <th>নির্ধারিত তারিখ</th>
                    <th style="text-align:right">মূল</th>
                    <th style="text-align:right">সুদ</th>
                    <th style="text-align:right">মোট</th>
                    <th style="text-align:right">পরিশোধিত</th>
                    <th style="text-align:right">অবশিষ্ট</th>
                    <th>অবস্থা</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loan->schedules as $s)
                <tr>
                    <td>{{ $s->installment_no }}</td>
                    <td>{{ optional($s->due_date)->format('d M, Y') }}</td>
                    <td style="text-align:right">৳ {{ number_format($s->principal, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($s->interest, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($s->total_due, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($s->paid_amount, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($s->balance, 2) }}</td>
                    <td>
                        @if($s->status === 'paid')<span class="badge badge-success">পরিশোধিত</span>
                        @elseif($s->status === 'partial')<span class="badge badge-warning">আংশিক</span>
                        @elseif($s->status === 'overdue')<span class="badge badge-danger">বকেয়া</span>
                        @else<span class="badge badge-secondary">অপেক্ষমাণ</span>@endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:24px">কোনো সময়সূচি নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-history"></i> পরিশোধের ইতিহাস</div></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>ভাউচার</th>
                    <th style="text-align:right">মূল</th>
                    <th style="text-align:right">সুদ</th>
                    <th style="text-align:right">জরিমানা</th>
                    <th style="text-align:right">মোট পরিশোধ</th>
                    <th style="text-align:right">বকেয়া</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loan->repayments as $r)
                <tr>
                    <td>{{ optional($r->payment_date)->format('d M, Y') }}</td>
                    <td>{{ $r->voucher_number ?? '—' }}</td>
                    <td style="text-align:right">৳ {{ number_format($r->principal_paid, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($r->interest_paid, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($r->penalty_paid, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($r->total_paid, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($r->outstanding_after, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:var(--text-light);padding:24px">কোনো পরিশোধ নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

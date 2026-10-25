@extends('customer.layouts.app')

@section('title', 'ডিপিএস বিবরণ')
@section('page-title', 'ডিপিএস বিবরণ')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ডিপিএস: {{ $account->account_number }}</div>
        <div class="page-subtitle">{{ optional($account->scheme)->name ?? 'ডিপিএস হিসাব' }}</div>
    </div>
    <a href="{{ route('customer.dps') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-coins"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($account->installment_amount, 0) }}</div>
            <div class="stat-label">কিস্তি পরিমাণ ({{ \App\Models\Ngo\DpsAccount::FREQ_LABELS[$account->installment_frequency] ?? $account->installment_frequency }})</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-piggy-bank"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($account->total_deposited, 2) }}</div>
            <div class="stat-label">মোট জমা</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-award"></i></div>
        <div>
            <div class="stat-value">৳ {{ number_format($account->maturity_amount, 2) }}</div>
            <div class="stat-label">পরিপক্ক মূল্য</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-calendar-alt"></i></div>
        <div>
            <div class="stat-value" style="font-size:15px">{{ optional($account->maturity_date)->format('d M, Y') ?? '—' }}</div>
            <div class="stat-label">পরিপক্কতার তারিখ</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-list-ol"></i> কিস্তির সময়সূচি</div></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>কিস্তি নং</th>
                    <th>নির্ধারিত তারিখ</th>
                    <th>পরিশোধের তারিখ</th>
                    <th style="text-align:right">পরিমাণ</th>
                    <th style="text-align:right">জরিমানা</th>
                    <th>অবস্থা</th>
                </tr>
            </thead>
            <tbody>
                @forelse($installments as $inst)
                <tr>
                    <td>{{ $inst->installment_no }}</td>
                    <td>{{ optional($inst->due_date)->format('d M, Y') }}</td>
                    <td>{{ optional($inst->paid_date)->format('d M, Y') ?? '—' }}</td>
                    <td style="text-align:right">৳ {{ number_format($inst->amount, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($inst->fine, 2) }}</td>
                    <td>
                        @if($inst->status === 'paid')<span class="badge badge-success">পরিশোধিত</span>
                        @elseif($inst->status === 'pending')<span class="badge badge-warning">অপেক্ষমাণ</span>
                        @else<span class="badge badge-secondary">{{ $inst->status }}</span>@endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--text-light);padding:24px">কোনো কিস্তি নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

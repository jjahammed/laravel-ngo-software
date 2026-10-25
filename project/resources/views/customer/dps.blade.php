@extends('customer.layouts.app')

@section('title', 'ডিপিএস')
@section('page-title', 'ডিপিএস')

@section('content')
<div class="page-header">
    <div class="page-title">আমার ডিপিএস হিসাবসমূহ</div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>হিসাব নম্বর</th>
                    <th>স্কিম</th>
                    <th>কিস্তি</th>
                    <th>মেয়াদ</th>
                    <th style="text-align:right">জমাকৃত</th>
                    <th style="text-align:right">পরিপক্ক মূল্য</th>
                    <th>অবস্থা</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $acc)
                <tr>
                    <td><strong>{{ $acc->account_number }}</strong></td>
                    <td>{{ optional($acc->scheme)->name ?? '—' }}</td>
                    <td>৳ {{ number_format($acc->installment_amount, 0) }} / {{ \App\Models\Ngo\DpsAccount::FREQ_LABELS[$acc->installment_frequency] ?? $acc->installment_frequency }}</td>
                    <td>{{ $acc->duration_months }} মাস</td>
                    <td style="text-align:right">৳ {{ number_format($acc->total_deposited, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($acc->maturity_amount, 2) }}</td>
                    <td><span class="badge badge-{{ $acc->status === 'active' ? 'success' : ($acc->status === 'matured' ? 'info' : 'secondary') }}">{{ \App\Models\Ngo\DpsAccount::STATUS_LABELS[$acc->status] ?? $acc->status }}</span></td>
                    <td><a href="{{ route('customer.dps.show', $acc->id) }}" class="btn btn-outline btn-sm">বিস্তারিত</a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:24px">কোনো ডিপিএস হিসাব নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

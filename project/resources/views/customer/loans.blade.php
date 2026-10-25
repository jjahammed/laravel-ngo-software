@extends('customer.layouts.app')

@section('title', 'ঋণ')
@section('page-title', 'ঋণ')

@section('content')
<div class="page-header">
    <div class="page-title">আমার ঋণসমূহ</div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>ঋণ নম্বর</th>
                    <th>স্কিম</th>
                    <th style="text-align:right">মূল টাকা</th>
                    <th style="text-align:right">মোট পরিশোধযোগ্য</th>
                    <th style="text-align:right">পরিশোধিত</th>
                    <th style="text-align:right">বকেয়া</th>
                    <th>অবস্থা</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td><strong>{{ $loan->loan_number }}</strong></td>
                    <td>{{ optional($loan->scheme)->name ?? '—' }}</td>
                    <td style="text-align:right">৳ {{ number_format($loan->principal_amount, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($loan->total_payable, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($loan->total_paid, 2) }}</td>
                    <td style="text-align:right">৳ {{ number_format($loan->outstanding, 2) }}</td>
                    <td><span class="badge badge-{{ $loan->status === 'active' ? 'success' : ($loan->status === 'closed' || $loan->status === 'completed' ? 'info' : 'secondary') }}">{{ $loan->status }}</span></td>
                    <td><a href="{{ route('customer.loans.show', $loan->id) }}" class="btn btn-outline btn-sm">বিস্তারিত</a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:var(--text-light);padding:24px">কোনো ঋণ নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

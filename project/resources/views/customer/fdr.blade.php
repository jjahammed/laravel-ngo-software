@extends('customer.layouts.app')

@section('title', 'এফডিআর')
@section('page-title', 'এফডিআর')

@section('content')
<div class="page-header">
    <div class="page-title">আমার এফডিআর হিসাবসমূহ</div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>হিসাব নম্বর</th>
                    <th style="text-align:right">মূল টাকা</th>
                    <th>সুদের হার</th>
                    <th>মেয়াদ</th>
                    <th>শুরুর তারিখ</th>
                    <th>পরিপক্কতা</th>
                    <th style="text-align:right">পরিপক্ক মূল্য</th>
                    <th>অবস্থা</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $acc)
                <tr>
                    <td><strong>{{ $acc->account_number }}</strong></td>
                    <td style="text-align:right">৳ {{ number_format($acc->principal_amount, 2) }}</td>
                    <td>{{ $acc->interest_rate }}%</td>
                    <td>{{ $acc->duration_months }} মাস</td>
                    <td>{{ optional($acc->start_date)->format('d M, Y') }}</td>
                    <td>{{ optional($acc->maturity_date)->format('d M, Y') }}</td>
                    <td style="text-align:right">৳ {{ number_format($acc->total_maturity, 2) }}</td>
                    <td><span class="badge badge-{{ $acc->status === 'active' ? 'success' : ($acc->status === 'matured' ? 'info' : 'secondary') }}">{{ \App\Models\Ngo\FdrAccount::STATUS_LABELS[$acc->status] ?? $acc->status }}</span></td>
                    <td><a href="{{ route('customer.fdr.show', $acc->id) }}" class="btn btn-outline btn-sm">বিস্তারিত</a></td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;color:var(--text-light);padding:24px">কোনো এফডিআর হিসাব নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

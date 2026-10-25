@extends('customer.layouts.app')

@section('title', 'সঞ্চয় হিসাব')
@section('page-title', 'সঞ্চয় হিসাব')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">আমার সঞ্চয় হিসাবসমূহ</div>
        <div class="page-subtitle">মোট ব্যালেন্স: ৳ {{ number_format($totalBalance, 2) }}</div>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>হিসাব নম্বর</th>
                    <th>স্কিম</th>
                    <th>খোলার তারিখ</th>
                    <th>সুদের হার</th>
                    <th style="text-align:right">ব্যালেন্স</th>
                    <th>অবস্থা</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $acc)
                <tr>
                    <td><strong>{{ $acc->account_number }}</strong></td>
                    <td>{{ optional($acc->scheme)->name ?? '—' }}</td>
                    <td>{{ optional($acc->open_date)->format('d M, Y') }}</td>
                    <td>{{ $acc->interest_rate ? $acc->interest_rate . '%' : '—' }}</td>
                    <td style="text-align:right">৳ {{ number_format($acc->balance, 2) }}</td>
                    <td>
                        @if($acc->status === 'active')<span class="badge badge-success">সক্রিয়</span>
                        @else<span class="badge badge-secondary">{{ $acc->status }}</span>@endif
                    </td>
                    <td><a href="{{ route('customer.savings.show', $acc->id) }}" class="btn btn-outline btn-sm">বিস্তারিত</a></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:var(--text-light);padding:24px">কোনো সঞ্চয় হিসাব নেই</td></tr>
                @endforelse
            </tbody>
            @if($accounts->count())
            <tfoot>
                <tr>
                    <td colspan="4">মোট</td>
                    <td style="text-align:right">৳ {{ number_format($totalBalance, 2) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection

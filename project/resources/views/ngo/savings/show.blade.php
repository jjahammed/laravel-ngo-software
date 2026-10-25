@extends('ngo.layouts.app')
@section('page-title', 'সঞ্চয় একাউন্ট')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $account->account_number }}</div>
        <div class="page-subtitle">সদস্য: {{ $account->member->name ?? '' }} | ব্যালেন্স: <strong>৳{{ number_format($account->balance, 2) }}</strong></div>
    </div>
    <a href="{{ route('ngo.savings.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    {{-- DEPOSIT --}}
    <div class="card">
        <div class="card-header"><span class="card-title" style="color:var(--secondary)"><i class="fa fa-arrow-circle-down"></i> জমা (Deposit)</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.savings.deposit', $account) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">পরিমাণ (৳)</label>
                    <input type="number" name="amount" class="form-control" min="1" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">তারিখ</label>
                    <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">মন্তব্য</label>
                    <input type="text" name="remarks" class="form-control">
                </div>
                <button type="submit" class="btn btn-success"><i class="fa fa-plus"></i> জমা দিন</button>
            </form>
        </div>
    </div>

    {{-- WITHDRAW --}}
    <div class="card">
        <div class="card-header"><span class="card-title" style="color:var(--danger)"><i class="fa fa-arrow-circle-up"></i> উত্তোলন (Withdraw)</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.savings.withdraw', $account) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">পরিমাণ (৳) — সর্বোচ্চ: ৳{{ number_format($account->balance, 2) }}</label>
                    <input type="number" name="amount" class="form-control" min="1" max="{{ $account->balance }}" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">তারিখ</label>
                    <input type="date" name="transaction_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">মন্তব্য</label>
                    <input type="text" name="remarks" class="form-control">
                </div>
                <button type="submit" class="btn btn-danger" {{ $account->balance <= 0 ? 'disabled' : '' }}><i class="fa fa-minus"></i> উত্তোলন করুন</button>
            </form>
        </div>
    </div>
</div>

{{-- TRANSACTIONS --}}
<div class="card">
    <div class="card-header"><span class="card-title">লেনদেনের ইতিহাস</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr><th>তারিখ</th><th>ধরন</th><th>ভাউচার</th><th>পরিমাণ</th><th>পরবর্তী ব্যালেন্স</th><th>মন্তব্য</th></tr>
                </thead>
                <tbody>
                @forelse($transactions as $tx)
                <tr>
                    <td>{{ $tx->transaction_date?->format('d/m/Y') }}</td>
                    <td>
                        @if($tx->type === 'deposit')
                            <span class="badge badge-success"><i class="fa fa-arrow-down"></i> জমা</span>
                        @elseif($tx->type === 'withdrawal')
                            <span class="badge badge-danger"><i class="fa fa-arrow-up"></i> উত্তোলন</span>
                        @else
                            <span class="badge badge-info">{{ $tx->type }}</span>
                        @endif
                    </td>
                    <td><code>{{ $tx->voucher_number }}</code></td>
                    <td class="{{ $tx->type === 'deposit' ? 'text-success' : 'text-danger' }}" style="font-weight:700">
                        {{ $tx->type === 'deposit' ? '+' : '-' }}৳{{ number_format($tx->amount, 2) }}
                    </td>
                    <td>৳{{ number_format($tx->balance_after, 2) }}</td>
                    <td>{{ $tx->remarks ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-light)">কোনো লেনদেন নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection

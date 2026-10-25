@extends('ngo.layouts.app')
@section('page-title', 'ভাউচার তালিকা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ভাউচার তালিকা</div>
        <div class="page-subtitle">মোট {{ $vouchers->total() }} টি ভাউচার</div>
    </div>
    <a href="{{ route('ngo.accounting.voucher.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন ভাউচার</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">ধরন</label>
                <select name="type" class="form-control">
                    <option value="">সব</option>
                    @foreach(['debit'=>'ডেবিট','credit'=>'ক্রেডিট','journal'=>'জার্নাল','contra'=>'কন্ট্রা'] as $v => $l)
                    <option value="{{ $v }}" {{ request('type') === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    <option value="posted" {{ request('status') === 'posted' ? 'selected' : '' }}>পোস্টেড</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>খসড়া</option>
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">শুরু</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">শেষ</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>ভাউচার নং</th>
                        <th>ধরন</th>
                        <th>তারিখ</th>
                        <th>শাখা</th>
                        <th>পরিমাণ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($vouchers as $v)
                <tr>
                    <td><strong>{{ $v->voucher_number }}</strong></td>
                    <td><span class="badge badge-info">{{ $v->type }}</span></td>
                    <td>{{ $v->voucher_date?->format('d/m/Y') }}</td>
                    <td>{{ $v->branch->name ?? '—' }}</td>
                    <td>৳{{ number_format($v->total_amount, 2) }}</td>
                    <td><span class="badge badge-{{ $v->status === 'posted' ? 'success' : 'secondary' }}">{{ $v->status }}</span></td>
                    <td>
                        <a href="{{ route('ngo.accounting.voucher.show', $v) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">কোনো ভাউচার নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($vouchers->hasPages())
    <div class="card-footer">{{ $vouchers->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

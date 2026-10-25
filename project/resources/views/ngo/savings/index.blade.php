@extends('ngo.layouts.app')
@section('page-title', 'সঞ্চয় হিসাব')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">সাধারণ সঞ্চয় হিসাব</div>
        <div class="page-subtitle">মোট {{ $accounts->total() }} টি একাউন্ট</div>
    </div>
</div>

{{-- Open Account Form --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><span class="card-title">নতুন সঞ্চয় একাউন্ট খুলুন</span></div>
    <div class="card-body">
        <form action="{{ route('ngo.savings.open') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্য (একাউন্ট নং)</label>
                    <input type="text" name="member_id" class="form-control" placeholder="সদস্যের ID" required>
                    <div class="form-text">সদস্যের ডেটাবেজ ID দিন</div>
                </div>
                <div class="form-group">
                    <label class="form-label">সুদের হার (%)</label>
                    <input type="number" name="interest_rate" class="form-control" value="5" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">একাউন্ট খোলার তারিখ</label>
                    <input type="date" name="open_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> একাউন্ট খুলুন</button>
        </form>
    </div>
</div>

{{-- Search --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">সদস্য নাম / একাউন্ট</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>সক্রিয়</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>বন্ধ</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>একাউন্ট নং</th>
                        <th>সদস্য</th>
                        <th>শাখা</th>
                        <th>ব্যালেন্স</th>
                        <th>সুদের হার</th>
                        <th>খোলার তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($accounts as $acc)
                <tr>
                    <td><strong>{{ $acc->account_number }}</strong></td>
                    <td>{{ $acc->member->name ?? '—' }}</td>
                    <td>{{ $acc->branch->name ?? '—' }}</td>
                    <td><strong style="color:var(--secondary)">৳{{ number_format($acc->balance, 2) }}</strong></td>
                    <td>{{ $acc->interest_rate }}%</td>
                    <td>{{ $acc->open_date?->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $acc->status === 'active' ? 'success' : 'secondary' }}">{{ $acc->status }}</span></td>
                    <td><a href="{{ route('ngo.savings.show', $acc) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> বিবরণ</a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-light)">কোনো একাউন্ট পাওয়া যায়নি</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($accounts->hasPages())
    <div class="card-footer">{{ $accounts->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'সক্রিয় ঋণ তালিকা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ঋণ ব্যবস্থাপনা</div>
        <div class="page-subtitle">সকল ঋণের তালিকা</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('ngo.loans.apply') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন আবেদন</a>
        <a href="{{ route('ngo.loans.defaulters') }}" class="btn btn-danger"><i class="fa fa-exclamation-triangle"></i> ডিফল্টার</a>
    </div>
</div>

{{-- FILTERS --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:160px;">
                <label class="form-label">ঋণ নং / সদস্য নাম</label>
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
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>পরিশোধিত</option>
                    <option value="defaulted" {{ request('status') === 'defaulted' ? 'selected' : '' }}>খেলাপি</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
            <a href="{{ route('ngo.loans.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>ঋণ নং</th>
                        <th>সদস্য</th>
                        <th>শাখা</th>
                        <th>মূলধন</th>
                        <th>বকেয়া</th>
                        <th>মেয়াদ</th>
                        <th>বিতরণের তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td><strong>{{ $loan->loan_number }}</strong></td>
                    <td>
                        <a href="{{ route('ngo.members.show', $loan->member_id) }}" style="color:var(--primary)">{{ $loan->member->name ?? '—' }}</a>
                    </td>
                    <td>{{ $loan->branch->name ?? '—' }}</td>
                    <td>৳{{ number_format($loan->principal_amount) }}</td>
                    <td><strong style="color:{{ $loan->outstanding > 0 ? 'var(--danger)' : 'var(--secondary)' }}">৳{{ number_format($loan->outstanding) }}</strong></td>
                    <td>{{ $loan->duration_months }} মাস</td>
                    <td>{{ $loan->disbursement_date?->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $loan->status === 'active' ? 'warning' : ($loan->status === 'closed' ? 'success' : 'danger') }}">
                            {{ $loan->status === 'active' ? 'সক্রিয়' : ($loan->status === 'closed' ? 'পরিশোধিত' : $loan->status) }}
                        </span>
                    </td>
                    <td><a href="{{ route('ngo.loans.show', $loan) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:30px;color:var(--text-light)">কোনো ঋণ পাওয়া যায়নি</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($loans->hasPages())
    <div class="card-footer">{{ $loans->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

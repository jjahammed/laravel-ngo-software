@extends('ngo.layouts.app')
@section('page-title', 'খেলাপি ঋণগ্রহীতা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">খেলাপি ঋণগ্রহীতা তালিকা</div>
        <div class="page-subtitle">মেয়াদোত্তীর্ণ কিস্তি সহ ঋণ হিসাব</div>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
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
                        <th>ঋণ নং</th>
                        <th>সদস্য</th>
                        <th>শাখা</th>
                        <th>মূলধন</th>
                        <th>বকেয়া</th>
                        <th>বিতরণের তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($loans as $loan)
                @php $overdueCount = $loan->schedules->where('status', 'overdue')->count(); @endphp
                <tr>
                    <td><strong>{{ $loan->loan_number }}</strong></td>
                    <td>
                        {{ $loan->member->name ?? '—' }}<br>
                        <small style="color:var(--text-light)">{{ $loan->member->account_number ?? '' }}</small>
                    </td>
                    <td>{{ $loan->branch->name ?? '—' }}</td>
                    <td>৳{{ number_format($loan->principal_amount) }}</td>
                    <td><strong style="color:var(--danger)">৳{{ number_format($loan->outstanding) }}</strong></td>
                    <td>{{ $loan->disbursement_date?->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-danger">{{ $overdueCount }} মেয়াদোত্তীর্ণ</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.loans.show', $loan) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> বিবরণ</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-light)">কোনো খেলাপি ঋণ নেই</td></tr>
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

@extends('ngo.layouts.app')
@section('page-title', 'ক্যাশ ক্লোজ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">দৈনিক ক্যাশ ক্লোজ</div>
        <div class="page-subtitle">মোট {{ $closes->total() }} টি রেকর্ড</div>
    </div>
    <a href="{{ route('ngo.cash_close.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন ক্যাশ ক্লোজ</a>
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
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">অনুমোদন</label>
                <select name="approval_status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\CashClose::APPROVAL_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('approval_status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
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
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.cash_close.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>ক্লোজ নং</th>
                        <th>শাখা</th>
                        <th>তারিখ</th>
                        <th>প্রত্যাশিত ব্যালেন্স</th>
                        <th>ফিজিক্যাল ক্যাশ</th>
                        <th>পার্থক্য</th>
                        <th>অনুমোদন</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($closes as $close)
                <tr>
                    <td><code>{{ $close->cash_close_number }}</code></td>
                    <td>{{ $close->branch->name ?? '—' }}</td>
                    <td>{{ $close->closing_date?->format('d/m/Y') }}</td>
                    <td>৳{{ number_format($close->expected_closing_balance ?? 0, 2) }}</td>
                    <td>৳{{ number_format($close->physical_cash_count, 2) }}</td>
                    <td style="color:{{ ($close->cash_difference ?? 0) != 0 ? 'var(--danger)' : 'var(--secondary)' }};font-weight:600;">
                        ৳{{ number_format($close->cash_difference ?? 0, 2) }}
                    </td>
                    <td>
                        @php $apColors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
                        <span class="badge badge-{{ $apColors[$close->approval_status] ?? 'secondary' }}">{{ \App\Models\Ngo\CashClose::APPROVAL_LABELS[$close->approval_status] ?? $close->approval_status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.cash_close.show', $close) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-light)">কোনো ক্যাশ ক্লোজ রেকর্ড নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($closes->hasPages())
    <div class="card-footer">{{ $closes->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

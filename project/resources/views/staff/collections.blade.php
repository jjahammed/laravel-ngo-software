@extends('staff.layouts.app')
@section('title', 'কালেকশন')
@section('page-title', 'কালেকশন')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">কালেকশন শিট</div>
        <div class="page-subtitle">
            @if($scope === 'own') আপনার মাঠকর্মী কালেকশন @else আপনার শাখার কালেকশন @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-clipboard-list"></i> শিট তালিকা</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            <input type="date" name="from" value="{{ request('from') }}" class="form-control" style="width:auto;">
            <input type="date" name="to" value="{{ request('to') }}" class="form-control" style="width:auto;">
            <select name="status" class="form-control" style="width:auto;">
                <option value="">সব স্ট্যাটাস</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>খসড়া</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>জমাকৃত</option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>যাচাইকৃত</option>
            </select>
            <button type="submit" class="btn btn-outline btn-sm"><i class="fa fa-filter"></i> ফিল্টার</button>
        </form>
    </div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>কেন্দ্র</th>
                    <th>শাখা</th>
                    <th>সঞ্চয়</th>
                    <th>ঋণ কিস্তি</th>
                    <th>ডিপিএস</th>
                    <th>গ্র্যান্ড টোটাল</th>
                    <th>স্ট্যাটাস</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @php $statusColors = ['draft'=>'secondary','submitted'=>'warning','verified'=>'success']; @endphp
                @php $statusLabels = ['draft'=>'খসড়া','submitted'=>'জমাকৃত','verified'=>'যাচাইকৃত']; @endphp
                @forelse($sheets as $sheet)
                <tr>
                    <td><strong>{{ $sheet->collection_date?->format('d/m/Y') }}</strong></td>
                    <td>{{ $sheet->center->name ?? '—' }}</td>
                    <td>{{ $sheet->branch->name ?? '—' }}</td>
                    <td>৳{{ number_format($sheet->total_savings, 2) }}</td>
                    <td>৳{{ number_format($sheet->total_loan_repayment, 2) }}</td>
                    <td>৳{{ number_format($sheet->total_dps, 2) }}</td>
                    <td><strong>৳{{ number_format($sheet->grand_total, 2) }}</strong></td>
                    <td><span class="badge badge-{{ $statusColors[$sheet->status] ?? 'secondary' }}">{{ $statusLabels[$sheet->status] ?? $sheet->status }}</span></td>
                    <td><a href="{{ route('staff.collections.show', $sheet) }}" class="btn btn-outline btn-sm"><i class="fa fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;color:var(--text-light);padding:24px;">কোনো কালেকশন শিট পাওয়া যায়নি</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sheets->hasPages())
    <div class="card-footer">{{ $sheets->links() }}</div>
    @endif
</div>

@endsection

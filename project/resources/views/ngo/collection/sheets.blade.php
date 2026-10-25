@extends('ngo.layouts.app')
@section('page-title', 'কালেকশন শীট')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">কালেকশন শীট তালিকা</div>
        <div class="page-subtitle">মোট {{ $sheets->total() }} টি শীট</div>
    </div>
    <a href="{{ route('ngo.collection.sheet.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন শীট</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:160px;">
                <label class="form-label">সেন্টার</label>
                <select name="center_id" class="form-control">
                    <option value="">সব সেন্টার</option>
                    @foreach($centers as $c)
                    <option value="{{ $c->id }}" {{ request('center_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">তারিখ</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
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
                        <th>তারিখ</th>
                        <th>সেন্টার</th>
                        <th>শাখা</th>
                        <th>সঞ্চয়</th>
                        <th>ঋণ</th>
                        <th>DPS</th>
                        <th>মোট</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @php $statusColors = ['draft'=>'secondary','submitted'=>'warning','verified'=>'success']; @endphp
                @forelse($sheets as $sheet)
                <tr>
                    <td><strong>{{ $sheet->collection_date?->format('d/m/Y') }}</strong></td>
                    <td>{{ $sheet->center->name ?? '—' }}</td>
                    <td>{{ $sheet->branch->name ?? '—' }}</td>
                    <td>৳{{ number_format($sheet->total_savings, 2) }}</td>
                    <td>৳{{ number_format($sheet->total_loan_repayment, 2) }}</td>
                    <td>৳{{ number_format($sheet->total_dps, 2) }}</td>
                    <td><strong>৳{{ number_format($sheet->grand_total, 2) }}</strong></td>
                    <td><span class="badge badge-{{ $statusColors[$sheet->status] ?? 'secondary' }}">{{ $sheet->status }}</span></td>
                    <td style="white-space:nowrap;">
                        <a href="{{ route('ngo.collection.sheet.entry', $sheet) }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>
                        <a href="{{ route('ngo.collection.sheet.print', $sheet) }}" class="btn btn-outline btn-sm" target="_blank"><i class="fa fa-print"></i></a>
                        @if($sheet->status === 'submitted')
                        <form action="{{ route('ngo.collection.sheet.verify', $sheet) }}" method="POST" style="display:inline">@csrf
                            <button class="btn btn-success btn-sm" title="যাচাই"><i class="fa fa-check"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-light)">কোনো কালেকশন শীট নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($sheets->hasPages())
    <div class="card-footer">{{ $sheets->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'বেতন শীট')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">বেতন শীট তালিকা</div>
        <div class="page-subtitle">মাসিক বেতন প্রক্রিয়াকরণ</div>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><span class="card-title">নতুন বেতন শীট জেনারেট করুন</span></div>
    <div class="card-body">
        <form action="{{ route('ngo.hr.salary.generate') }}" method="POST" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            @csrf
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}">{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:160px;">
                <label class="form-label">মাস <span style="color:red">*</span></label>
                <input type="month" name="month_year" class="form-control" value="{{ date('Y-m') }}" required>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0"><i class="fa fa-cogs"></i> জেনারেট করুন</button>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:flex-end;">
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
                        <th>মাস</th>
                        <th>শাখা</th>
                        <th>মোট পরিশোধযোগ্য</th>
                        <th>পরিশোধিত</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sheets as $sheet)
                <tr>
                    <td><strong>{{ $sheet->month_year }}</strong></td>
                    <td>{{ $sheet->branch->name ?? 'সব শাখা' }}</td>
                    <td>৳{{ number_format($sheet->total_payable, 2) }}</td>
                    <td>৳{{ number_format($sheet->total_paid ?? 0, 2) }}</td>
                    <td><span class="badge badge-{{ ($sheet->status ?? 'generated') === 'paid' ? 'success' : 'warning' }}">{{ $sheet->status ?? 'generated' }}</span></td>
                    <td>
                        <a href="{{ route('ngo.hr.salary.show', $sheet) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> বিবরণ</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-light)">কোনো বেতন শীট নেই</td></tr>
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

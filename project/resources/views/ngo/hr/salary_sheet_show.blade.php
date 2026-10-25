@extends('ngo.layouts.app')
@section('page-title', 'বেতন শীট বিবরণ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">বেতন শীট — {{ $sheet->month_year }}</div>
        <div class="page-subtitle">শাখা: {{ $sheet->branch->name ?? 'সব শাখা' }}</div>
    </div>
    <a href="{{ route('ngo.hr.salary_sheets') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-users"></i></div>
        <div><div class="stat-value">{{ $sheet->items->count() }}</div><div class="stat-label">কর্মচারী</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-money-bill"></i></div>
        <div><div class="stat-value">৳{{ number_format($sheet->total_payable, 2) }}</div><div class="stat-label">মোট পরিশোধযোগ্য</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-check"></i></div>
        <div><div class="stat-value">৳{{ number_format($sheet->total_paid ?? 0, 2) }}</div><div class="stat-label">পরিশোধিত</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">বেতন বিবরণ</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>কর্মচারী</th>
                        <th>কাজের দিন</th>
                        <th>উপস্থিত</th>
                        <th>মূল বেতন</th>
                        <th>ভাতা</th>
                        <th>মোট (Gross)</th>
                        <th>নেট বেতন</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($sheet->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->employee->name ?? '—' }}</strong><br>
                        <small style="color:var(--text-light)">{{ $item->employee->employee_id ?? '' }}</small>
                    </td>
                    <td>{{ $item->working_days }}</td>
                    <td>{{ $item->present_days }}</td>
                    <td>৳{{ number_format($item->basic, 2) }}</td>
                    <td>৳{{ number_format(($item->house_rent ?? 0) + ($item->medical ?? 0) + ($item->transport ?? 0) + ($item->other_allowance ?? 0), 2) }}</td>
                    <td>৳{{ number_format($item->gross_salary, 2) }}</td>
                    <td><strong>৳{{ number_format($item->net_salary, 2) }}</strong></td>
                </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:var(--bg);font-weight:700;">
                        <td colspan="6" style="text-align:right">মোট পরিশোধযোগ্য</td>
                        <td>৳{{ number_format($sheet->total_payable, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

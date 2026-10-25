@extends('staff.layouts.app')
@section('title', 'বেতন')
@section('page-title', 'বেতন')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">আমার বেতন বিবরণী</div>
        <div class="page-subtitle">মাসভিত্তিক বেতন শিটের তালিকা</div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-wallet"></i></div>
        <div>
            <div class="stat-value">{{ number_format($employee->gross_salary) }}৳</div>
            <div class="stat-label">গ্রস বেতন (বর্তমান)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-money-check"></i></div>
        <div>
            <div class="stat-value">{{ number_format($employee->basic_salary) }}৳</div>
            <div class="stat-label">মূল বেতন</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa fa-money-bill-wave"></i> বেতন শিট</span></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>মাস</th>
                    <th>কর্মদিবস</th>
                    <th>উপস্থিত</th>
                    <th>মূল</th>
                    <th>গ্রস</th>
                    <th>কর্তন</th>
                    <th>নেট বেতন</th>
                    <th>স্ট্যাটাস</th>
                    <th>পরিশোধ তারিখ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td><strong>{{ $item->sheet->month_year ?? '—' }}</strong></td>
                    <td>{{ $item->working_days }}</td>
                    <td>{{ $item->present_days }}</td>
                    <td>{{ number_format($item->basic) }}৳</td>
                    <td>{{ number_format($item->gross_salary) }}৳</td>
                    <td>{{ number_format($item->loan_deduction + $item->other_deduction) }}৳</td>
                    <td><strong>{{ number_format($item->net_salary) }}৳</strong></td>
                    <td>
                        @if($item->status === 'paid')
                            <span class="badge badge-success">পরিশোধিত</span>
                        @elseif($item->status === 'pending')
                            <span class="badge badge-warning">অপেক্ষমাণ</span>
                        @else
                            <span class="badge badge-secondary">{{ $item->status ?? '—' }}</span>
                        @endif
                    </td>
                    <td>{{ $item->paid_date?->format('d M Y') ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;color:var(--text-light);padding:24px;">কোনো বেতন রেকর্ড পাওয়া যায়নি</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($items->hasPages())
    <div class="card-footer">{{ $items->links() }}</div>
    @endif
</div>

@endsection

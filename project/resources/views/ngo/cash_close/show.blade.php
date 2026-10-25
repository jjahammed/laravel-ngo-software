@extends('ngo.layouts.app')
@section('page-title', 'ক্যাশ ক্লোজ বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ক্যাশ ক্লোজ — {{ $cashClose->cash_close_number }}</div>
        <div class="page-subtitle">{{ $cashClose->branch->name ?? '' }} | {{ $cashClose->closing_date?->format('d/m/Y') }}</div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @if($cashClose->approval_status !== 'approved')
        <form action="{{ route('ngo.cash_close.approve', $cashClose) }}" method="POST" style="display:inline">@csrf
            <button class="btn btn-success btn-sm"><i class="fa fa-check"></i> অনুমোদন</button>
        </form>
        @endif
        <a href="{{ route('ngo.cash_close.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-wallet"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($cashClose->opening_cash_balance, 2) }}</div>
            <div class="stat-label">ওপেনিং ব্যালেন্স</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-calculator"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($cashClose->expected_closing_balance ?? 0, 2) }}</div>
            <div class="stat-label">প্রত্যাশিত ক্লোজিং</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-money-bill"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($cashClose->physical_cash_count, 2) }}</div>
            <div class="stat-label">ফিজিক্যাল ক্যাশ</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon {{ ($cashClose->cash_difference ?? 0) != 0 ? 'red' : 'teal' }}"><i class="fa fa-balance-scale"></i></div>
        <div>
            <div class="stat-value" style="color:{{ ($cashClose->cash_difference ?? 0) != 0 ? 'var(--danger)' : 'inherit' }}">৳{{ number_format($cashClose->cash_difference ?? 0, 2) }}</div>
            <div class="stat-label">পার্থক্য</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">লেনদেনের বিবরণ</span>
        @php $apColors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
        <span class="badge badge-{{ $apColors[$cashClose->approval_status] ?? 'secondary' }}">{{ \App\Models\Ngo\CashClose::APPROVAL_LABELS[$cashClose->approval_status] ?? $cashClose->approval_status }}</span>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;">
            @php $fields = [
                'ক্যাশ প্রাপ্তি' => '৳' . number_format($cashClose->total_cash_received ?? 0, 2),
                'ক্যাশ প্রদান' => '৳' . number_format($cashClose->total_cash_payment ?? 0, 2),
                'কালেকশন' => '৳' . number_format($cashClose->total_cash_collection ?? 0, 2),
                'জমা' => '৳' . number_format($cashClose->total_cash_deposit ?? 0, 2),
                'উত্তোলন' => '৳' . number_format($cashClose->total_cash_withdrawal ?? 0, 2),
                'ব্যয়' => '৳' . number_format($cashClose->total_expenses ?? 0, 2),
                'আয়' => '৳' . number_format($cashClose->total_income ?? 0, 2),
                'ক্লোজিং সময়' => $cashClose->closing_time ? substr($cashClose->closing_time, 0, 5) : null,
            ]; @endphp
            @foreach($fields as $label => $value)
            @if($value)
            <div>
                <div style="font-size:11px;text-transform:uppercase;color:var(--text-light);margin-bottom:3px;">{{ $label }}</div>
                <div style="font-size:14px;font-weight:500;">{{ $value }}</div>
            </div>
            @endif
            @endforeach
        </div>
        @if($cashClose->difference_reason)
        <div style="margin-top:16px;">
            <div style="font-weight:600;margin-bottom:6px;">পার্থক্যের কারণ</div>
            <div style="font-size:14px;">{{ $cashClose->difference_reason }}</div>
        </div>
        @endif
        @if($cashClose->remarks)
        <div style="margin-top:12px;font-size:13px;color:var(--text-light);"><strong>মন্তব্য:</strong> {{ $cashClose->remarks }}</div>
        @endif
    </div>
</div>
@endsection

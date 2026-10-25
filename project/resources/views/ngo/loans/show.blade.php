@extends('ngo.layouts.app')
@section('page-title', 'ঋণ বিবরণ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ঋণ নং: {{ $loan->loan_number }}</div>
        <div class="page-subtitle">সদস্য: {{ $loan->member->name ?? '' }} | স্ট্যাটাস:
            <span class="badge badge-{{ $loan->status === 'active' ? 'warning' : ($loan->status === 'closed' ? 'success' : 'danger') }}">{{ $loan->status }}</span>
        </div>
    </div>
    <a href="{{ route('ngo.loans.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:20px;">
    <div class="stat-card"><div class="stat-icon blue"><i class="fa fa-money-bill"></i></div>
        <div><div class="stat-value">৳{{ number_format($loan->principal_amount) }}</div><div class="stat-label">মূলধন</div></div></div>
    <div class="stat-card"><div class="stat-icon green"><i class="fa fa-check-circle"></i></div>
        <div><div class="stat-value">৳{{ number_format($loan->total_paid) }}</div><div class="stat-label">পরিশোধিত</div></div></div>
    <div class="stat-card"><div class="stat-icon red"><i class="fa fa-exclamation-circle"></i></div>
        <div><div class="stat-value">৳{{ number_format($loan->outstanding) }}</div><div class="stat-label">বকেয়া</div></div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    {{-- LOAN DETAILS --}}
    <div class="card">
        <div class="card-header"><span class="card-title">ঋণের বিস্তারিত</span></div>
        <div class="card-body">
            @php $details = [
                'সুদের হার' => $loan->interest_rate . '%',
                'সুদের পদ্ধতি' => $loan->interest_method === 'flat' ? 'সমহার (Flat)' : 'হ্রাসমান (Declining)',
                'মেয়াদ' => $loan->duration_months . ' মাস',
                'প্রসেসিং ফি' => '৳' . number_format($loan->processing_fee),
                'মোট পরিশোধযোগ্য' => '৳' . number_format($loan->total_payable),
                'বিতরণের তারিখ' => $loan->disbursement_date?->format('d/m/Y'),
                'প্রথম কিস্তির তারিখ' => $loan->first_installment_date?->format('d/m/Y'),
                'বিতরণ পদ্ধতি' => $loan->disbursement_method,
            ]; @endphp
            @foreach($details as $k => $v)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light);font-size:13px;">{{ $k }}</span>
                <span style="font-weight:600;font-size:13px;">{{ $v }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- REPAYMENT FORM --}}
    @if($loan->status === 'active')
    <div class="card">
        <div class="card-header"><span class="card-title" style="color:var(--primary)">কিস্তি পরিশোধ</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.loans.repay', $loan) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">কিস্তি নির্বাচন</label>
                    <select name="schedule_id" class="form-control">
                        <option value="">-- সাধারণ পরিশোধ --</option>
                        @foreach($loan->schedules->where('status', '!=', 'paid') as $sch)
                        <option value="{{ $sch->id }}">কিস্তি #{{ $sch->installment_no }} — {{ $sch->due_date->format('d/m/Y') }} — ৳{{ number_format($sch->total_due) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">মূলধন (৳)</label>
                        <input type="number" name="principal_paid" class="form-control" min="0" step="0.01" value="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">সুদ (৳)</label>
                        <input type="number" name="interest_paid" class="form-control" min="0" step="0.01" value="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">জরিমানা (৳)</label>
                        <input type="number" name="penalty_paid" class="form-control" min="0" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label class="form-label">তারিখ</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">পরিশোধ পদ্ধতি</label>
                    <select name="payment_method" class="form-control">
                        <option value="cash">নগদ</option>
                        <option value="bank">ব্যাংক</option>
                        <option value="mobile_banking">মোবাইল ব্যাংকিং</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> পরিশোধ রেকর্ড করুন</button>
            </form>
        </div>
    </div>
    @endif
</div>

{{-- EMI SCHEDULE --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-header"><span class="card-title">কিস্তির সময়সূচি (EMI Schedule)</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead><tr><th>#</th><th>নির্ধারিত তারিখ</th><th>মূলধন</th><th>সুদ</th><th>মোট কিস্তি</th><th>পরিশোধিত</th><th>বকেয়া ব্যালেন্স</th><th>স্ট্যাটাস</th></tr></thead>
                <tbody>
                @foreach($loan->schedules as $s)
                <tr>
                    <td>{{ $s->installment_no }}</td>
                    <td>{{ $s->due_date?->format('d/m/Y') }}</td>
                    <td>৳{{ number_format($s->principal, 2) }}</td>
                    <td>৳{{ number_format($s->interest, 2) }}</td>
                    <td><strong>৳{{ number_format($s->total_due, 2) }}</strong></td>
                    <td>৳{{ number_format($s->paid_amount, 2) }}</td>
                    <td>৳{{ number_format($s->balance, 2) }}</td>
                    <td><span class="badge badge-{{ $s->status === 'paid' ? 'success' : ($s->status === 'overdue' ? 'danger' : ($s->status === 'partial' ? 'warning' : 'secondary')) }}">
                        {{ $s->status === 'paid' ? 'পরিশোধিত' : ($s->status === 'overdue' ? 'বিলম্বিত' : ($s->status === 'partial' ? 'আংশিক' : 'অপেক্ষমান')) }}
                    </span></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- REPAYMENT HISTORY --}}
<div class="card">
    <div class="card-header"><span class="card-title">পরিশোধের ইতিহাস</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead><tr><th>তারিখ</th><th>ভাউচার</th><th>মূলধন</th><th>সুদ</th><th>জরিমানা</th><th>মোট</th><th>পরবর্তী বকেয়া</th></tr></thead>
                <tbody>
                @forelse($loan->repayments as $rep)
                <tr>
                    <td>{{ $rep->payment_date?->format('d/m/Y') }}</td>
                    <td><code>{{ $rep->voucher_number }}</code></td>
                    <td>৳{{ number_format($rep->principal_paid, 2) }}</td>
                    <td>৳{{ number_format($rep->interest_paid, 2) }}</td>
                    <td>৳{{ number_format($rep->penalty_paid, 2) }}</td>
                    <td><strong>৳{{ number_format($rep->total_paid, 2) }}</strong></td>
                    <td>৳{{ number_format($rep->outstanding_after, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:20px;color:var(--text-light)">কোনো পরিশোধ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

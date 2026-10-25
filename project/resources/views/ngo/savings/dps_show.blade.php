@extends('ngo.layouts.app')
@section('page-title', 'DPS বিবরণ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">DPS — {{ $account->account_number }}</div>
        <div class="page-subtitle">
            সদস্য: <strong>{{ $account->member->name ?? '' }}</strong> |
            স্কিম: {{ $account->scheme->name ?? '—' }}
        </div>
    </div>
    <a href="{{ route('ngo.savings.dps.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
</div>

@php
$statusColors = ['active'=>'success','matured'=>'purple','closed'=>'secondary','defaulted'=>'danger'];
$paidCount = $installments->where('status', 'paid')->count();
$pendingCount = $installments->where('status', 'pending')->count();
@endphp

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-money-bill"></i></div>
        <div><div class="stat-value">৳{{ number_format($account->installment_amount, 2) }}</div><div class="stat-label">কিস্তির পরিমাণ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-check-circle"></i></div>
        <div><div class="stat-value">৳{{ number_format($account->total_deposited, 2) }}</div><div class="stat-label">মোট জমা</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-chart-line"></i></div>
        <div><div class="stat-value">৳{{ number_format($account->maturity_amount, 2) }}</div><div class="stat-label">ম্যাচুরিটি পরিমাণ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-list-ol"></i></div>
        <div><div class="stat-value">{{ $paidCount }}/{{ $installments->count() }}</div><div class="stat-label">পরিশোধিত কিস্তি</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">হিসাব তথ্য</span>
            <span class="badge badge-{{ $statusColors[$account->status] ?? 'secondary' }}">{{ $account->status_label }}</span>
        </div>
        <div class="card-body">
            @php $fields = [
                'DPS নং' => $account->account_number,
                'সদস্য' => ($account->member->name ?? '—') . ' (' . ($account->member->account_number ?? '') . ')',
                'শাখা' => $account->branch->name ?? '—',
                'স্কিম' => $account->scheme->name ?? '—',
                'কিস্তি ফ্রিকোয়েন্সি' => \App\Models\Ngo\DpsAccount::FREQ_LABELS[$account->installment_frequency] ?? $account->installment_frequency,
                'মেয়াদ' => $account->duration_months . ' মাস',
                'সুদের হার' => $account->interest_rate . '%',
                'শুরুর তারিখ' => $account->start_date?->format('d/m/Y'),
                'পরিপক্কতার তারিখ' => $account->maturity_date?->format('d/m/Y'),
            ]; @endphp
            @foreach($fields as $label => $value)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light);font-size:13px;">{{ $label }}</span>
                <span style="font-weight:600;font-size:13px;">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">সারসংক্ষেপ</span></div>
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light)">মোট কিস্তি</span><strong>{{ $installments->count() }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light)">পরিশোধিত</span><strong style="color:var(--secondary)">{{ $paidCount }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light)">অপেক্ষমান</span><strong style="color:var(--warning)">{{ $pendingCount }}</strong>
            </div>
            @if($account->remarks)
            <div style="margin-top:12px;padding:10px;background:var(--primary-light);border-radius:6px;font-size:13px;">
                <strong>মন্তব্য:</strong> {{ $account->remarks }}
            </div>
            @endif
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">কিস্তি সময়সূচি</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>কিস্তি নং</th>
                        <th>নির্ধারিত তারিখ</th>
                        <th>পরিমাণ</th>
                        <th>পরিশোধের তারিখ</th>
                        <th>জরিমানা</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($installments as $inst)
                <tr>
                    <td><strong>#{{ $inst->installment_no }}</strong></td>
                    <td>{{ $inst->due_date?->format('d/m/Y') }}</td>
                    <td>৳{{ number_format($inst->amount, 2) }}</td>
                    <td>{{ $inst->paid_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $inst->fine > 0 ? '৳' . number_format($inst->fine, 2) : '—' }}</td>
                    <td>
                        @php $instColors = ['pending'=>'warning','paid'=>'success','overdue'=>'danger']; @endphp
                        <span class="badge badge-{{ $instColors[$inst->status] ?? 'secondary' }}">{{ $inst->status }}</span>
                    </td>
                    <td>
                        @if($inst->status === 'pending')
                        <button type="button" class="btn btn-success btn-sm" onclick="document.getElementById('payForm{{ $inst->id }}').style.display='block'">
                            <i class="fa fa-money-bill"></i> পরিশোধ
                        </button>
                        <div id="payForm{{ $inst->id }}" style="display:none;margin-top:8px;padding:10px;background:var(--bg);border-radius:6px;">
                            <form action="{{ route('ngo.savings.dps.installment.pay', $inst) }}" method="POST">
                                @csrf
                                <div class="form-group" style="margin-bottom:8px;">
                                    <label class="form-label">পরিশোধের তারিখ</label>
                                    <input type="date" name="paid_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="form-group" style="margin-bottom:8px;">
                                    <label class="form-label">জরিমানা (৳)</label>
                                    <input type="number" name="fine" class="form-control" min="0" step="0.01" value="0">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm">নিশ্চিত করুন</button>
                                <button type="button" class="btn btn-outline btn-sm" onclick="this.closest('[id^=payForm]').style.display='none'">বাতিল</button>
                            </form>
                        </div>
                        @else
                        <span style="color:var(--text-light);font-size:12px;">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

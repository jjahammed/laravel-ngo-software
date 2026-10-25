@extends('ngo.layouts.app')
@section('page-title', 'FDR বিবরণ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">FDR — {{ $account->account_number }}</div>
        <div class="page-subtitle">
            প্ল্যান: <code>{{ $account->plan_code }}</code> |
            সদস্য: <strong>{{ $account->member->name ?? '' }}</strong>
        </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('ngo.savings.fdr.edit', $account) }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> সম্পাদনা</a>
        <a href="{{ route('ngo.savings.fdr.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
    </div>
</div>

@php
$statusColors = ['pending'=>'warning','received'=>'info','active'=>'success','matured'=>'purple','closed'=>'secondary','encashed'=>'danger','renewed'=>'info'];
$paymentLabels = ['cash'=>'নগদ','bank_transfer'=>'ব্যাংক ট্রান্সফার','mobile_banking'=>'মোবাইল ব্যাংকিং','cheque'=>'চেক'];
$idTypeLabels = ['nid'=>'NID','birth_certificate'=>'জন্ম সনদ','passport'=>'পাসপোর্ট'];
@endphp

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-money-bill"></i></div>
        <div><div class="stat-value">৳{{ number_format($account->principal_amount, 2) }}</div><div class="stat-label">Deposit Amount</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-chart-line"></i></div>
        <div><div class="stat-value">৳{{ number_format($account->total_maturity, 2) }}</div><div class="stat-label">Maturity Amount</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-percent"></i></div>
        <div><div class="stat-value">{{ $account->interest_rate }}%</div><div class="stat-label">Interest Rate</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-calendar"></i></div>
        <div><div class="stat-value">{{ $account->tenure_label }}</div><div class="stat-label">Deposit Tenure</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    {{-- ACCOUNT DETAILS --}}
    <div class="card">
        <div class="card-header"><span class="card-title">হিসাব তথ্য</span>
            <span class="badge badge-{{ $statusColors[$account->status] ?? 'secondary' }}">{{ $account->status_label }}</span>
        </div>
        <div class="card-body">
            @php $fields = [
                'FDR Account Number' => $account->account_number,
                'FDR Plan Code' => $account->plan_code,
                'FDR Name' => $account->member->name ?? '—',
                'Member Account' => $account->member->account_number ?? '—',
                'Account Type' => $account->account_type === 'joint' ? 'Joint (যৌথ)' : 'Individual (ব্যক্তিগত)',
                'Branch' => $account->branch->name ?? '—',
                'Scheme' => $account->scheme->name ?? '—',
                'Opening Balance' => '৳' . number_format($account->opening_balance, 2),
                'Deposit Date' => $account->start_date?->format('d/m/Y'),
                'Maturity Date' => $account->maturity_date?->format('d/m/Y'),
                'Interest Earned' => '৳' . number_format($account->interest_earned, 2),
                'Certificate No' => $account->certificate_number ?? '—',
            ]; @endphp
            @foreach($fields as $label => $value)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light);font-size:13px;">{{ $label }}</span>
                <span style="font-weight:600;font-size:13px;">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- RENEWAL & PAYMENT --}}
    <div class="card">
        <div class="card-header"><span class="card-title">নবায়ন ও পেমেন্ট</span></div>
        <div class="card-body">
            @php $fields2 = [
                'Auto Renewal' => $account->auto_renewal ? 'Yes (হ্যাঁ)' : 'No (না)',
                'Renewal Option' => $account->renewal_option === 'principal_interest' ? 'Principal + Interest' : 'Principal',
                'Payment Method' => $paymentLabels[$account->payment_method] ?? $account->payment_method,
                'Closing Date' => $account->close_date?->format('d/m/Y') ?? '—',
                'Closing Reason' => $account->closing_reason ?? '—',
                'Remarks' => $account->remarks ?? '—',
            ]; @endphp
            @foreach($fields2 as $label => $value)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light);font-size:13px;">{{ $label }}</span>
                <span style="font-weight:600;font-size:13px;text-align:right;max-width:60%">{{ $value }}</span>
            </div>
            @endforeach
        </div>

        {{-- Quick Status Update --}}
        @if(!in_array($account->status, ['closed', 'encashed']))
        <div class="card-footer">
            <form action="{{ route('ngo.savings.fdr.status', $account) }}" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;">
                @csrf
                <div class="form-group" style="margin:0;flex:1;min-width:140px;">
                    <label class="form-label">স্ট্যাটাস পরিবর্তন</label>
                    <select name="status" class="form-control">
                        @foreach(['pending','received','active','matured','closed','encashed'] as $st)
                        @if($st !== $account->status)
                        <option value="{{ $st }}">{{ \App\Models\Ngo\FdrAccount::STATUS_LABELS[$st] }}</option>
                        @endif
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin:0;flex:1;min-width:140px;">
                    <label class="form-label">Closing Reason</label>
                    <input type="text" name="closing_reason" class="form-control" placeholder="যদি বন্ধ/উত্তোলন হয়">
                </div>
                <button type="submit" class="btn btn-warning btn-sm" style="margin:0"><i class="fa fa-sync"></i> আপডেট</button>
            </form>
        </div>
        @endif
    </div>
</div>

{{-- NOMINEE --}}
@if($account->nominee_name)
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fa fa-user-friends"></i> নমিনি তথ্য</span></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
            <div>
                @php $nomineeFields = [
                    'Nominee Name' => $account->nominee_name,
                    'Relationship' => $account->nominee_relation,
                    'Date of Birth' => $account->nominee_dob?->format('d/m/Y'),
                    'ID Type' => $idTypeLabels[$account->nominee_id_type] ?? '—',
                    'ID Number' => $account->nominee_id_number,
                    'Mobile' => $account->nominee_phone,
                    'Address' => $account->nominee_address,
                ]; @endphp
                @foreach($nomineeFields as $label => $value)
                @if($value)
                <div style="margin-bottom:10px;">
                    <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;">{{ $label }}</div>
                    <div style="font-size:14px;font-weight:500;">{{ $value }}</div>
                </div>
                @endif
                @endforeach
            </div>
            @if($account->nominee_photo)
            <div style="text-align:center;">
                <div style="font-size:12px;color:var(--text-light);margin-bottom:8px;">Nominee Photo</div>
                <img src="{{ asset('storage/'.$account->nominee_photo) }}" style="max-height:150px;border-radius:8px;border:1px solid var(--border);">
            </div>
            @endif
            @if($account->nominee_nid_photo)
            <div style="text-align:center;">
                <div style="font-size:12px;color:var(--text-light);margin-bottom:8px;">Nominee NID</div>
                <img src="{{ asset('storage/'.$account->nominee_nid_photo) }}" style="max-height:150px;border-radius:8px;border:1px solid var(--border);">
            </div>
            @endif
        </div>
    </div>
</div>
@endif
@endsection

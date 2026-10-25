@extends('ngo.layouts.app')
@section('page-title', 'সদস্য প্রোফাইল')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $member->name }}</div>
        <div class="page-subtitle">একাউন্ট নং: <strong>{{ $member->account_number }}</strong> | শাখা: {{ $member->branch->name ?? '' }}</div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('ngo.members.passbook', $member) }}" class="btn btn-outline btn-sm"><i class="fa fa-book"></i> পাসবুক</a>
        <a href="{{ route('ngo.members.edit', $member) }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> সম্পাদনা</a>
        <button type="button" class="btn btn-warning btn-sm" onclick="document.getElementById('credModal').style.display='flex'"><i class="fa fa-key"></i> লগইন তথ্য</button>
        @if($member->kyc_status === 'pending')
        <form action="{{ route('ngo.members.kyc.verify', $member) }}" method="POST" style="display:inline">
            @csrf <button class="btn btn-success btn-sm"><i class="fa fa-check-circle"></i> KYC যাচাই</button>
        </form>
        @endif
    </div>
</div>

<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;margin-bottom:20px;">
    {{-- LEFT PANEL --}}
    <div>
        <div class="card" style="margin-bottom:16px;text-align:center;padding:20px;">
            @if($member->photo)
                <img src="{{ asset('storage/'.$member->photo) }}" style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid var(--primary);margin-bottom:12px">
            @else
                <div style="width:100px;height:100px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:36px;font-weight:700;margin:0 auto 12px">{{ substr($member->name, 0, 1) }}</div>
            @endif
            <div style="font-size:18px;font-weight:700;">{{ $member->name }}</div>
            <div style="color:var(--text-light);font-size:13px;">{{ $member->account_number }}</div>
            <div style="margin-top:10px;">
                <span class="badge badge-{{ $member->status === 'active' ? 'success' : 'danger' }}">{{ $member->status }}</span>
                <span class="badge badge-{{ $member->kyc_status === 'verified' ? 'success' : 'warning' }}" style="margin-left:4px">KYC: {{ $member->kyc_status }}</span>
            </div>
        </div>

        {{-- Quick stats --}}
        <div class="card">
            <div class="card-header"><span class="card-title">সারসংক্ষেপ</span></div>
            <div class="card-body" style="padding:0;">
                <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text-light)">মোট সঞ্চয়</span>
                    <span style="font-weight:700;color:var(--secondary)">৳{{ number_format($member->total_savings, 2) }}</span>
                </div>
                <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text-light)">ঋণ বকেয়া</span>
                    <span style="font-weight:700;color:var(--danger)">৳{{ number_format($member->total_loan_outstanding, 2) }}</span>
                </div>
                <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text-light)">DPS হিসাব</span>
                    <span style="font-weight:700">{{ $member->dpsAccounts->count() }}</span>
                </div>
                <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text-light)">FDR হিসাব</span>
                    <span style="font-weight:700">{{ $member->fdrAccounts->count() }}</span>
                </div>
                <div style="padding:12px 16px;display:flex;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--text-light)">শেয়ার সংখ্যা</span>
                    <span style="font-weight:700">{{ $member->total_shares }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div>
        {{-- Personal Details --}}
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><span class="card-title">ব্যক্তিগত তথ্য</span></div>
            <div class="card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    @php $fields = [
                        'পিতার নাম' => $member->father_name,
                        'মাতার নাম' => $member->mother_name,
                        'স্বামী/স্ত্রী' => $member->spouse_name,
                        'জন্ম তারিখ' => $member->date_of_birth?->format('d/m/Y'),
                        'লিঙ্গ' => $member->gender === 'male' ? 'পুরুষ' : ($member->gender === 'female' ? 'মহিলা' : 'অন্যান্য'),
                        'NID নম্বর' => $member->nid_number,
                        'ফোন' => $member->phone,
                        'ইমেইল' => $member->email,
                        'পেশা' => $member->occupation,
                        'মাসিক আয়' => $member->monthly_income ? '৳' . number_format($member->monthly_income) : null,
                        'ভর্তির তারিখ' => $member->join_date?->format('d/m/Y'),
                        'জেলা/উপজেলা' => trim(($member->district ?? '') . ' ' . ($member->upazila ?? '')),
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
            </div>
        </div>

        {{-- Nominees --}}
        @if($member->nominees->count())
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><span class="card-title">নমিনি তালিকা</span></div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                    <table class="ngo-table">
                        <thead><tr><th>নাম</th><th>সম্পর্ক</th><th>ফোন</th><th>NID</th><th>শেয়ার %</th></tr></thead>
                        <tbody>
                        @foreach($member->nominees as $n)
                        <tr>
                            <td>{{ $n->name }}</td>
                            <td>{{ $n->relation }}</td>
                            <td>{{ $n->phone ?? '—' }}</td>
                            <td>{{ $n->nid_number ?? '—' }}</td>
                            <td>{{ $n->share_percent }}%</td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- SAVINGS ACCOUNTS --}}
@if($member->savingsAccounts->count())
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-piggy-bank"></i> সঞ্চয় হিসাব</span>
        <a href="{{ route('ngo.savings.index') }}" class="btn btn-outline btn-sm">সব দেখুন</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead><tr><th>একাউন্ট নং</th><th>ধরন</th><th>ব্যালেন্স</th><th>সুদের হার</th><th>খোলার তারিখ</th><th>স্ট্যাটাস</th><th></th></tr></thead>
                <tbody>
                @foreach($member->savingsAccounts as $sa)
                <tr>
                    <td>{{ $sa->account_number }}</td>
                    <td>সাধারণ সঞ্চয়</td>
                    <td><strong>৳{{ number_format($sa->balance, 2) }}</strong></td>
                    <td>{{ $sa->interest_rate }}%</td>
                    <td>{{ $sa->open_date?->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $sa->status === 'active' ? 'success' : 'secondary' }}">{{ $sa->status }}</span></td>
                    <td><a href="{{ route('ngo.savings.show', $sa) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- LOANS --}}
@if($member->loans->count())
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-hand-holding-usd"></i> ঋণের তালিকা</span>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead><tr><th>ঋণ নং</th><th>মূলধন</th><th>বকেয়া</th><th>কিস্তির পরিমাণ</th><th>বিতরণের তারিখ</th><th>স্ট্যাটাস</th><th></th></tr></thead>
                <tbody>
                @foreach($member->loans as $ln)
                <tr>
                    <td>{{ $ln->loan_number }}</td>
                    <td>৳{{ number_format($ln->principal_amount) }}</td>
                    <td><strong style="color:var(--danger)">৳{{ number_format($ln->outstanding) }}</strong></td>
                    <td>{{ $ln->duration_months }} মাস</td>
                    <td>{{ $ln->disbursement_date?->format('d/m/Y') }}</td>
                    <td><span class="badge badge-{{ $ln->status === 'active' ? 'warning' : ($ln->status === 'closed' ? 'success' : 'danger') }}">{{ $ln->status }}</span></td>
                    <td><a href="{{ route('ngo.loans.show', $ln) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- CREDENTIALS MODAL --}}
<div id="credModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;align-items:center;justify-content:center;padding:20px;">
    <div class="card" style="max-width:480px;width:100%;">
        <div class="card-header">
            <span class="card-title"><i class="fa fa-key" style="color:var(--primary)"></i> গ্রাহক প্যানেল লগইন</span>
            <button type="button" onclick="document.getElementById('credModal').style.display='none'" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-light)">&times;</button>
        </div>
        <form action="{{ route('ngo.members.credentials', $member) }}" method="POST">
            @csrf
            <div class="card-body">
                <div style="background:var(--primary-light);padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;">
                    <i class="fa fa-info-circle"></i> গ্রাহক প্যানেলে (<code>/customer/login</code>) লগইন করবে
                    <strong>একাউন্ট নং / ফোন</strong> ও পাসওয়ার্ড দিয়ে।
                </div>
                <div class="form-group">
                    <label class="form-label">নতুন পাসওয়ার্ড</label>
                    <input type="text" name="password" class="form-control" placeholder="খালি রাখলে অপরিবর্তিত থাকবে" minlength="6">
                    <div class="form-text">সর্বনিম্ন ৬ অক্ষর</div>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="login_enabled" value="1" {{ $member->login_enabled ? 'checked' : '' }}>
                        গ্রাহক প্যানেলে লগইন সক্রিয়
                    </label>
                </div>
            </div>
            <div class="card-footer" style="display:flex;gap:8px;justify-content:flex-end;">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('credModal').style.display='none'">বাতিল</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সংরক্ষণ</button>
            </div>
        </form>
    </div>
</div>
@endsection

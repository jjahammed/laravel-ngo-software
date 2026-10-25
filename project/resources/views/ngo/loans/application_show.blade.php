@extends('ngo.layouts.app')
@section('page-title', 'ঋণ আবেদন বিবরণ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">আবেদন নং: {{ $application->application_number }}</div>
        <div class="page-subtitle">
            সদস্য: {{ $application->member->name ?? '' }} |
            @php $statusMap = ['pending'=>'warning','verified'=>'info','approved'=>'success','rejected'=>'danger','disbursed'=>'purple','cancelled'=>'secondary']; @endphp
            <span class="badge badge-{{ $statusMap[$application->status] ?? 'secondary' }}">{{ $application->status }}</span>
        </div>
    </div>
    <a href="{{ route('ngo.loans.applications') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
</div>

<div class="stats-grid" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-money-bill"></i></div>
        <div><div class="stat-value">৳{{ number_format($application->requested_amount) }}</div><div class="stat-label">আবেদনকৃত পরিমাণ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-calendar"></i></div>
        <div><div class="stat-value">{{ $application->duration_months }} মাস</div><div class="stat-label">মেয়াদ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-percent"></i></div>
        <div><div class="stat-value">{{ $application->scheme->interest_rate ?? '—' }}%</div><div class="stat-label">সুদের হার</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-file-alt"></i></div>
        <div><div class="stat-value">{{ $application->application_date?->format('d/m/Y') }}</div><div class="stat-label">আবেদনের তারিখ</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">আবেদনের বিবরণ</span></div>
        <div class="card-body">
            @php
            $purposeLabels = ['agriculture'=>'কৃষি','business'=>'ব্যবসা','education'=>'শিক্ষা','housing'=>'বাসস্থান','emergency'=>'জরুরি','other'=>'অন্যান্য'];
            $fields = [
                'সদস্য' => ($application->member->name ?? '—') . ' (' . ($application->member->account_number ?? '') . ')',
                'শাখা' => $application->branch->name ?? '—',
                'স্কিম' => $application->scheme->name ?? '—',
                'উদ্দেশ্য' => $purposeLabels[$application->purpose] ?? $application->purpose,
                'উদ্দেশ্য বিস্তারিত' => $application->purpose_details ?? '—',
                'জামানত' => $application->collateral ?? '—',
                'জামানত বিস্তারিত' => $application->collateral_details ?? '—',
                'যাচাইকারী' => $application->verified_at ? $application->verified_at->format('d/m/Y H:i') : '—',
                'অনুমোদনকারী' => $application->approved_at ? $application->approved_at->format('d/m/Y H:i') : '—',
            ];
            @endphp
            @foreach($fields as $label => $value)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light);font-size:13px;">{{ $label }}</span>
                <span style="font-weight:600;font-size:13px;text-align:right;max-width:55%">{{ $value }}</span>
            </div>
            @endforeach
            @if($application->rejection_reason)
            <div style="margin-top:12px;padding:10px;background:#fde8e8;border-radius:6px;color:var(--danger);font-size:13px;">
                <strong>প্রত্যাখ্যানের কারণ:</strong> {{ $application->rejection_reason }}
            </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">অ্যাকশন</span></div>
        <div class="card-body">
            @if($application->status === 'pending')
            <form action="{{ route('ngo.loans.application.verify', $application) }}" method="POST" style="margin-bottom:12px;">
                @csrf
                <button type="submit" class="btn btn-info" style="width:100%"><i class="fa fa-check"></i> যাচাই করুন</button>
            </form>
            <form action="{{ route('ngo.loans.application.reject', $application) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">প্রত্যাখ্যানের কারণ</label>
                    <textarea name="rejection_reason" class="form-control" rows="2" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger" style="width:100%"><i class="fa fa-times"></i> প্রত্যাখ্যান করুন</button>
            </form>
            @elseif($application->status === 'verified')
            <form action="{{ route('ngo.loans.application.approve', $application) }}" method="POST" style="margin-bottom:12px;">
                @csrf
                <button type="submit" class="btn btn-success" style="width:100%"><i class="fa fa-thumbs-up"></i> অনুমোদন করুন</button>
            </form>
            <form action="{{ route('ngo.loans.application.reject', $application) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">প্রত্যাখ্যানের কারণ</label>
                    <textarea name="rejection_reason" class="form-control" rows="2" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger" style="width:100%"><i class="fa fa-times"></i> প্রত্যাখ্যান করুন</button>
            </form>
            @elseif($application->status === 'approved')
            <a href="{{ route('ngo.loans.disburse.form', $application) }}" class="btn btn-primary" style="width:100%;margin-bottom:12px;">
                <i class="fa fa-money-bill"></i> ঋণ বিতরণ করুন
            </a>
            @elseif($application->status === 'disbursed' && $application->loan)
            <a href="{{ route('ngo.loans.show', $application->loan) }}" class="btn btn-info" style="width:100%">
                <i class="fa fa-eye"></i> ঋণ হিসাব দেখুন ({{ $application->loan->loan_number }})
            </a>
            @else
            <p style="color:var(--text-light);text-align:center;padding:20px;">কোনো অ্যাকশন উপলব্ধ নেই</p>
            @endif
        </div>
    </div>
</div>

@if($application->guarantors->count())
<div class="card">
    <div class="card-header"><span class="card-title">জামিনদারগণ</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead><tr><th>নাম</th><th>সম্পর্ক</th><th>ফোন</th><th>NID</th></tr></thead>
                <tbody>
                @foreach($application->guarantors as $g)
                <tr>
                    <td>{{ $g->name }}</td>
                    <td>{{ $g->relation }}</td>
                    <td>{{ $g->phone ?? '—' }}</td>
                    <td>{{ $g->nid_number ?? '—' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection

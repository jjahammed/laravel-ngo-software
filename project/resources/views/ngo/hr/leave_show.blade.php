@extends('ngo.layouts.app')
@section('page-title', 'ছুটি বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ছুটির আবেদন — {{ $leave->application_number }}</div>
        <div class="page-subtitle">{{ $leave->employee->name ?? '' }} | {{ $leave->applied_date?->format('d/m/Y') }}</div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @if($leave->status === 'pending')
        <form action="{{ route('ngo.hr.leave.approve', $leave) }}" method="POST" style="display:inline">@csrf
            <button class="btn btn-success btn-sm"><i class="fa fa-check"></i> অনুমোদন</button>
        </form>
        <form action="{{ route('ngo.hr.leave.reject', $leave) }}" method="POST" style="display:inline">@csrf
            <button class="btn btn-danger btn-sm"><i class="fa fa-times"></i> প্রত্যাখ্যান</button>
        </form>
        @endif
        <a href="{{ route('ngo.hr.leaves') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">আবেদনের বিবরণ</span>
        @php $stColors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger','cancelled'=>'secondary']; @endphp
        <span class="badge badge-{{ $stColors[$leave->status] ?? 'secondary' }}">{{ \App\Models\Ngo\LeaveRequest::STATUS_LABELS[$leave->status] ?? $leave->status }}</span>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;">
            @php $fields = [
                'কর্মচারী' => ($leave->employee->employee_id ?? '') . ' — ' . ($leave->employee->name ?? '—'),
                'শাখা' => $leave->employee->branch->name ?? null,
                'ছুটির ধরন' => \App\Models\Ngo\LeaveRequest::TYPE_LABELS[$leave->leave_type] ?? $leave->leave_type,
                'শুরু' => $leave->from_date?->format('d/m/Y'),
                'শেষ' => $leave->to_date?->format('d/m/Y'),
                'মোট দিন' => $leave->total_days,
                'আবেদনের তারিখ' => $leave->applied_date?->format('d/m/Y'),
                'অনুমোদনের তারিখ' => $leave->approval_date?->format('d/m/Y'),
            ]; @endphp
            @foreach($fields as $label => $value)
            @if($value !== null && $value !== '')
            <div>
                <div style="font-size:11px;text-transform:uppercase;color:var(--text-light);margin-bottom:3px;">{{ $label }}</div>
                <div style="font-size:14px;font-weight:500;">{{ $value }}</div>
            </div>
            @endif
            @endforeach
        </div>
        @if($leave->reason)
        <div style="margin-top:20px;">
            <div style="font-weight:600;margin-bottom:6px;">কারণ</div>
            <div style="background:var(--bg);padding:14px;border-radius:8px;font-size:14px;line-height:1.6;">{{ $leave->reason }}</div>
        </div>
        @endif
        @if($leave->remarks)
        <div style="margin-top:12px;font-size:13px;color:var(--text-light);"><strong>মন্তব্য:</strong> {{ $leave->remarks }}</div>
        @endif
    </div>
</div>
@endsection

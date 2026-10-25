@extends('customer.layouts.app')

@section('title', 'অভিযোগ বিবরণ')
@section('page-title', 'অভিযোগ বিবরণ')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">টিকিট: {{ $ticket->ticket_number }}</div>
        <div class="page-subtitle">{{ $ticket->subject }}</div>
    </div>
    <a href="{{ route('customer.complaints') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-info-circle"></i> অভিযোগের তথ্য</div></div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <div class="stat-label">অগ্রাধিকার</div>
                <strong>{{ \App\Models\Ngo\SupportTicket::PRIORITY_LABELS[$ticket->priority] ?? $ticket->priority }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">অবস্থা</div>
                @php $scls = in_array($ticket->ticket_status, ['resolved','closed']) ? 'success' : ($ticket->ticket_status === 'rejected' ? 'danger' : 'warning'); @endphp
                <span class="badge badge-{{ $scls }}">{{ \App\Models\Ngo\SupportTicket::STATUS_LABELS[$ticket->ticket_status] ?? $ticket->ticket_status }}</span>
            </div>
            <div class="form-group">
                <div class="stat-label">ক্যাটাগরি</div>
                <strong>{{ $ticket->complaint_category ?? '—' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">অভিযোগের তারিখ</div>
                <strong>{{ optional($ticket->complaint_date)->format('d M, Y') ?? '—' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">প্রত্যাশিত সমাধান</div>
                <strong>{{ optional($ticket->expected_resolution_date)->format('d M, Y') ?? '—' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">দায়িত্বপ্রাপ্ত কর্মকর্তা</div>
                <strong>{{ optional($ticket->assignedOfficer)->name ?? 'নির্ধারিত হয়নি' }}</strong>
            </div>
        </div>
        <div class="form-group">
            <div class="stat-label">বিবরণ</div>
            <p style="margin-top:4px;line-height:1.7">{{ $ticket->description }}</p>
        </div>
    </div>
</div>

@if($ticket->resolution_details)
<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-check-circle" style="color:var(--secondary)"></i> সমাধানের বিবরণ</div></div>
    <div class="card-body">
        <p style="line-height:1.7">{{ $ticket->resolution_details }}</p>
        @if($ticket->actual_resolution_date)
            <div class="stat-label" style="margin-top:10px">সমাধানের তারিখ: {{ $ticket->actual_resolution_date->format('d M, Y') }}</div>
        @endif
    </div>
</div>
@endif
@endsection

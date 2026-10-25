@extends('ngo.layouts.app')
@section('page-title', 'টিকেট বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $ticket->subject }}</div>
        <div class="page-subtitle">টিকেট: <code>{{ $ticket->ticket_number }}</code> | {{ $ticket->complaint_date?->format('d/m/Y') }}</div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('ngo.complaints.edit', $ticket) }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> সম্পাদনা</a>
        <a href="{{ route('ngo.complaints.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">অভিযোগের বিবরণ</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                @php $fields = [
                    'গ্রাহক' => $ticket->customer_name,
                    'মোবাইল' => $ticket->mobile_number,
                    'সদস্য' => $ticket->member ? $ticket->member->account_number . ' — ' . $ticket->member->name : null,
                    'শাখা' => $ticket->branch->name ?? null,
                    'ক্যাটাগরি' => $ticket->complaint_category,
                    'ধরন' => $ticket->complaint_type,
                    'দায়িত্বপ্রাপ্ত' => $ticket->assignedOfficer->name ?? null,
                    'প্রত্যাশিত সমাধান' => $ticket->expected_resolution_date?->format('d/m/Y'),
                    'প্রকৃত সমাধান' => $ticket->actual_resolution_date?->format('d/m/Y'),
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
            <div style="margin-bottom:12px;">
                @php $priColors = ['low'=>'secondary','medium'=>'info','high'=>'warning','emergency'=>'danger']; $stColors = ['open'=>'info','pending'=>'warning','under_investigation'=>'purple','in_progress'=>'info','resolved'=>'success','closed'=>'secondary','rejected'=>'danger']; @endphp
                <span class="badge badge-{{ $priColors[$ticket->priority] ?? 'secondary' }}">{{ \App\Models\Ngo\SupportTicket::PRIORITY_LABELS[$ticket->priority] ?? $ticket->priority }}</span>
                <span class="badge badge-{{ $stColors[$ticket->ticket_status] ?? 'secondary' }}" style="margin-left:6px;">{{ \App\Models\Ngo\SupportTicket::STATUS_LABELS[$ticket->ticket_status] ?? $ticket->ticket_status }}</span>
            </div>
            @if($ticket->description)
            <div style="background:var(--bg);padding:14px;border-radius:8px;font-size:14px;line-height:1.6;">{{ $ticket->description }}</div>
            @endif
            @if($ticket->resolution_details)
            <div style="margin-top:16px;">
                <div style="font-weight:600;margin-bottom:6px;">সমাধানের বিবরণ</div>
                <div style="font-size:14px;">{{ $ticket->resolution_details }}</div>
            </div>
            @endif
            @if($ticket->supporting_document)
            <div style="margin-top:16px;">
                <a href="{{ asset('storage/' . $ticket->supporting_document) }}" class="btn btn-outline btn-sm" target="_blank"><i class="fa fa-paperclip"></i> সাপোর্টিং ডকুমেন্ট</a>
            </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">স্ট্যাটাস আপডেট</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.complaints.status', $ticket) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="ticket_status" class="form-control" required>
                        @foreach(\App\Models\Ngo\SupportTicket::STATUS_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ $ticket->ticket_status === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">সমাধানের বিবরণ</label>
                    <textarea name="resolution_details" class="form-control" rows="3">{{ $ticket->resolution_details }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">সমাধানের তারিখ</label>
                    <input type="date" name="actual_resolution_date" class="form-control" value="{{ $ticket->actual_resolution_date?->format('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">গ্রাহক রেটিং (১-৫)</label>
                    <select name="customer_rating" class="form-control">
                        <option value="">--</option>
                        @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ $ticket->customer_rating == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">গ্রাহক ফিডব্যাক</label>
                    <textarea name="customer_feedback" class="form-control" rows="2">{{ $ticket->customer_feedback }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-sync"></i> আপডেট করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', $ticket->exists ? 'অভিযোগ সম্পাদনা' : 'নতুন অভিযোগ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $ticket->exists ? 'অভিযোগ সম্পাদনা' : 'নতুন অভিযোগ নিবন্ধন' }}</div>
        @if($ticket->exists)<div class="page-subtitle">টিকেট: {{ $ticket->ticket_number }}</div>@endif
    </div>
    <a href="{{ route('ngo.complaints.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ $ticket->exists ? route('ngo.complaints.update', $ticket) : route('ngo.complaints.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($ticket->exists) @method('PUT') @endif
    <div class="card">
        <div class="card-header"><span class="card-title">অভিযোগের তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্য (ঐচ্ছিক)</label>
                    <select name="member_id" class="form-control">
                        <option value="">-- সাধারণ গ্রাহক --</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id', $ticket->member_id) == $m->id ? 'selected' : '' }}>{{ $m->account_number }} — {{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">গ্রাহকের নাম <span style="color:red">*</span></label>
                    <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" value="{{ old('customer_name', $ticket->customer_name) }}" required>
                    @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">মোবাইল <span style="color:red">*</span></label>
                    <input type="text" name="mobile_number" class="form-control @error('mobile_number') is-invalid @enderror" value="{{ old('mobile_number', $ticket->mobile_number) }}" required>
                    @error('mobile_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শাখা</label>
                    <select name="branch_id" class="form-control">
                        <option value="">-- নির্বাচন --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id', $ticket->branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">বিষয় <span style="color:red">*</span></label>
                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject', $ticket->subject) }}" required>
                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ক্যাটাগরি</label>
                    <input type="text" name="complaint_category" class="form-control" value="{{ old('complaint_category', $ticket->complaint_category) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ধরন</label>
                    <input type="text" name="complaint_type" class="form-control" value="{{ old('complaint_type', $ticket->complaint_type) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">অগ্রাধিকার <span style="color:red">*</span></label>
                    <select name="priority" class="form-control" required>
                        @foreach(\App\Models\Ngo\SupportTicket::PRIORITY_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('priority', $ticket->priority ?? 'medium') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">অভিযোগের তারিখ</label>
                    <input type="date" name="complaint_date" class="form-control" value="{{ old('complaint_date', $ticket->complaint_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">দায়িত্বপ্রাপ্ত অফিসার</label>
                    <select name="assigned_officer_id" class="form-control">
                        <option value="">-- নির্বাচন --</option>
                        @foreach($officers as $off)
                        <option value="{{ $off->id }}" {{ old('assigned_officer_id', $ticket->assigned_officer_id) == $off->id ? 'selected' : '' }}>{{ $off->employee_id }} — {{ $off->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">প্রত্যাশিত সমাধান তারিখ</label>
                    <input type="date" name="expected_resolution_date" class="form-control" value="{{ old('expected_resolution_date', $ticket->expected_resolution_date?->format('Y-m-d')) }}">
                </div>
                @if($ticket->exists)
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="ticket_status" class="form-control">
                        @foreach(\App\Models\Ngo\SupportTicket::STATUS_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('ticket_status', $ticket->ticket_status) === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">বিবরণ</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $ticket->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">সাপোর্টিং ডকুমেন্ট</label>
                    <input type="file" name="supporting_document" class="form-control">
                    @if($ticket->supporting_document)
                    <div class="form-text"><a href="{{ asset('storage/' . $ticket->supporting_document) }}" target="_blank">বর্তমান ফাইল দেখুন</a></div>
                    @endif
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $ticket->remarks) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ $ticket->exists ? 'আপডেট করুন' : 'নিবন্ধন করুন' }}</button>
        </div>
    </div>
</form>
@endsection

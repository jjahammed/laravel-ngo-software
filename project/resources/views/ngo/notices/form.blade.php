@extends('ngo.layouts.app')
@section('page-title', $notice->exists ? 'নোটিশ সম্পাদনা' : 'নতুন নোটিশ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $notice->exists ? 'নোটিশ সম্পাদনা' : 'নতুন নোটিশ তৈরি' }}</div>
        @if($notice->exists)<div class="page-subtitle">নোটিশ: {{ $notice->notice_number }}</div>@endif
    </div>
    <a href="{{ route('ngo.notices.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ $notice->exists ? route('ngo.notices.update', $notice) : route('ngo.notices.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($notice->exists) @method('PUT') @endif
    <div class="card">
        <div class="card-header"><span class="card-title">নোটিশের তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">শিরোনাম <span style="color:red">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $notice->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ধরন <span style="color:red">*</span></label>
                    <select name="notice_type" class="form-control" required>
                        @foreach(\App\Models\Ngo\InternalNotice::TYPE_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('notice_type', $notice->notice_type ?? 'general') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">প্রযোজ্য শাখা</label>
                    <select name="applicable_branch_id" class="form-control">
                        <option value="">সকল শাখা</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('applicable_branch_id', $notice->applicable_branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">প্রযোজ্য বিভাগ</label>
                    <input type="text" name="applicable_department" class="form-control" value="{{ old('applicable_department', $notice->applicable_department) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">নোটিশ তারিখ</label>
                    <input type="date" name="notice_date" class="form-control" value="{{ old('notice_date', $notice->notice_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">কার্যকর তারিখ</label>
                    <input type="date" name="effective_date" class="form-control" value="{{ old('effective_date', $notice->effective_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মেয়াদ শেষ</label>
                    <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $notice->expiry_date?->format('Y-m-d')) }}">
                </div>
                @if($notice->exists)
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="notice_status" class="form-control">
                        @foreach(\App\Models\Ngo\InternalNotice::STATUS_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('notice_status', $notice->notice_status) === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="form-group">
                    <label class="form-label">শাখা নোটিশ</label>
                    <select name="branch_notice" class="form-control">
                        <option value="0" {{ !old('branch_notice', $notice->branch_notice) ? 'selected' : '' }}>না</option>
                        <option value="1" {{ old('branch_notice', $notice->branch_notice) ? 'selected' : '' }}>হ্যাঁ</option>
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">প্রযোজ্য কর্মচারী (একাধিক)</label>
                    @php $selectedIds = old('applicable_employee_ids', $notice->applicable_employees ? json_decode($notice->applicable_employees, true) : []); @endphp
                    <select name="applicable_employee_ids[]" class="form-control" multiple style="min-height:100px;">
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ in_array($emp->id, $selectedIds ?? []) ? 'selected' : '' }}>{{ $emp->employee_id }} — {{ $emp->name }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Ctrl চেপে একাধিক নির্বাচন করুন</div>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">বিবরণ</label>
                    <textarea name="description" class="form-control" rows="5">{{ old('description', $notice->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">সংযুক্তি</label>
                    <input type="file" name="attachment" class="form-control">
                    @if($notice->attachment)
                    <div class="form-text"><a href="{{ asset('storage/' . $notice->attachment) }}" target="_blank">বর্তমান ফাইল দেখুন</a></div>
                    @endif
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $notice->remarks) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ $notice->exists ? 'আপডেট করুন' : 'তৈরি করুন' }}</button>
        </div>
    </div>
</form>
@endsection

@extends('ngo.layouts.app')
@section('page-title', $scheme->exists ? 'স্কিম সম্পাদনা' : 'নতুন স্কিম')
@section('content')
<div class="page-header">
    <div><div class="page-title">{{ $scheme->exists ? 'স্কিম সম্পাদনা' : 'নতুন স্কিম তৈরি' }}</div></div>
    <a href="{{ route('ngo.settings.schemes') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>
<div class="card">
    <div class="card-body">
        <form action="{{ $scheme->exists ? route('ngo.settings.scheme.update', $scheme) : route('ngo.settings.scheme.store') }}" method="POST">
            @csrf
            @if($scheme->exists) @method('PUT') @endif
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">স্কিমের ধরন <span style="color:red">*</span></label>
                    <select name="type" class="form-control" required>
                        <option value="loan" {{ old('type', $scheme->type) === 'loan' ? 'selected' : '' }}>ঋণ (Loan)</option>
                        <option value="dps" {{ old('type', $scheme->type) === 'dps' ? 'selected' : '' }}>DPS</option>
                        <option value="fdr" {{ old('type', $scheme->type) === 'fdr' ? 'selected' : '' }}>FDR</option>
                        <option value="savings" {{ old('type', $scheme->type) === 'savings' ? 'selected' : '' }}>সঞ্চয়</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">স্কিমের নাম <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $scheme->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">কোড <span style="color:red">*</span></label>
                    <input type="text" name="code" class="form-control" value="{{ old('code', $scheme->code) }}" required {{ $scheme->exists ? 'readonly' : '' }}>
                </div>
                <div class="form-group">
                    <label class="form-label">বার্ষিক সুদের হার (%) <span style="color:red">*</span></label>
                    <input type="number" name="interest_rate" class="form-control" value="{{ old('interest_rate', $scheme->interest_rate) }}" min="0" max="100" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">সুদ গণনা পদ্ধতি</label>
                    <select name="interest_method" class="form-control">
                        <option value="flat" {{ old('interest_method', $scheme->interest_method) === 'flat' ? 'selected' : '' }}>সমহার (Flat Rate)</option>
                        <option value="declining" {{ old('interest_method', $scheme->interest_method) === 'declining' ? 'selected' : '' }}>হ্রাসমান (Declining Balance)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">মেয়াদ (মাস)</label>
                    <input type="number" name="duration_months" class="form-control" value="{{ old('duration_months', $scheme->duration_months) }}" min="1" placeholder="যেমন: 12, 24, 36">
                </div>
                <div class="form-group">
                    <label class="form-label">সর্বনিম্ন পরিমাণ (৳)</label>
                    <input type="number" name="min_amount" class="form-control" value="{{ old('min_amount', $scheme->min_amount) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">সর্বোচ্চ পরিমাণ (৳)</label>
                    <input type="number" name="max_amount" class="form-control" value="{{ old('max_amount', $scheme->max_amount) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">প্রসেসিং ফি (%)</label>
                    <input type="number" name="processing_fee_percent" class="form-control" value="{{ old('processing_fee_percent', $scheme->processing_fee_percent) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">বিলম্ব ফি (%)</label>
                    <input type="number" name="late_fee_percent" class="form-control" value="{{ old('late_fee_percent', $scheme->late_fee_percent) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ old('status', $scheme->status) === 'active' ? 'selected' : '' }}>সক্রিয়</option>
                        <option value="inactive" {{ old('status', $scheme->status) === 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">বিবরণ</label>
                <textarea name="description" class="form-control">{{ old('description', $scheme->description) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সংরক্ষণ করুন</button>
        </form>
    </div>
</div>
@endsection

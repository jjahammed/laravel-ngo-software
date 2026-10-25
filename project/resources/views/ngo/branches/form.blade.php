@extends('ngo.layouts.app')
@section('page-title', $branch->exists ? 'শাখা সম্পাদনা' : 'নতুন শাখা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $branch->exists ? 'শাখা সম্পাদনা: ' . $branch->name : 'নতুন শাখা তৈরি' }}</div>
    </div>
    <a href="{{ route('ngo.branches.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">শাখার তথ্য</span></div>
    <div class="card-body">
        <form action="{{ $branch->exists ? route('ngo.branches.update', $branch) : route('ngo.branches.store') }}" method="POST">
            @csrf
            @if($branch->exists) @method('PUT') @endif
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">শাখার নাম <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $branch->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শাখা কোড <span style="color:red">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $branch->code) }}" placeholder="যেমন: HO, BR001" required {{ $branch->exists ? 'readonly' : '' }}>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ফোন নম্বর</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $branch->phone) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $branch->email) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ম্যানেজারের নাম</label>
                    <input type="text" name="manager_name" class="form-control" value="{{ old('manager_name', $branch->manager_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ old('status', $branch->status) === 'active' ? 'selected' : '' }}>সক্রিয়</option>
                        <option value="inactive" {{ old('status', $branch->status) === 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">সর্বোচ্চ ঋণ সীমা (৳)</label>
                    <input type="number" name="max_loan_limit" class="form-control" value="{{ old('max_loan_limit', $branch->max_loan_limit) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">সর্বোচ্চ সঞ্চয় সীমা (৳)</label>
                    <input type="number" name="max_savings_limit" class="form-control" value="{{ old('max_savings_limit', $branch->max_savings_limit) }}" min="0">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">ঠিকানা</label>
                <textarea name="address" class="form-control">{{ old('address', $branch->address) }}</textarea>
            </div>
            <div style="margin-top:10px;">
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সংরক্ষণ করুন</button>
            </div>
        </form>
    </div>
</div>
@endsection

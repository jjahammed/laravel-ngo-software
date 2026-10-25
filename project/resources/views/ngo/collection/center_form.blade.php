@extends('ngo.layouts.app')
@section('page-title', $center->exists ? 'সেন্টার সম্পাদনা' : 'নতুন সেন্টার')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $center->exists ? 'সেন্টার সম্পাদনা: ' . $center->name : 'নতুন কালেকশন সেন্টার' }}</div>
    </div>
    <a href="{{ route('ngo.collection.centers') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">সেন্টার তথ্য</span></div>
    <div class="card-body">
        <form action="{{ $center->exists ? route('ngo.collection.center.update', $center) : route('ngo.collection.center.store') }}" method="POST">
            @csrf
            @if($center->exists) @method('PUT') @endif
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">শাখা <span style="color:red">*</span></label>
                    <select name="branch_id" class="form-control @error('branch_id') is-invalid @enderror" required>
                        <option value="">-- শাখা নির্বাচন --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id', $center->branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">সেন্টারের নাম <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $center->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">সেন্টার কোড <span style="color:red">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $center->code) }}" required>
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ফিল্ড অফিসার</label>
                    <select name="field_officer_id" class="form-control">
                        <option value="">-- নির্বাচন --</option>
                        @foreach($fieldOfficers as $fo)
                        <option value="{{ $fo->id }}" {{ old('field_officer_id', $center->field_officer_id) == $fo->id ? 'selected' : '' }}>{{ $fo->name ?? $fo->username ?? 'Admin #' . $fo->id }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">কালেকশন দিন</label>
                    <select name="collection_day" class="form-control">
                        <option value="">-- নির্বাচন --</option>
                        @foreach(['saturday'=>'শনিবার','sunday'=>'রবিবার','monday'=>'সোমবার','tuesday'=>'মঙ্গলবার','wednesday'=>'বুধবার','thursday'=>'বৃহস্পতিবার','friday'=>'শুক্রবার'] as $v => $l)
                        <option value="{{ $v }}" {{ old('collection_day', $center->collection_day) === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">কালেকশন সময়</label>
                    <input type="time" name="collection_time" class="form-control" value="{{ old('collection_time', $center->collection_time ? substr($center->collection_time, 0, 5) : '') }}">
                </div>
                @if($center->exists)
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ old('status', $center->status) === 'active' ? 'selected' : '' }}>সক্রিয়</option>
                        <option value="inactive" {{ old('status', $center->status) === 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                    </select>
                </div>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">ঠিকানা</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $center->address) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ $center->exists ? 'আপডেট করুন' : 'সংরক্ষণ করুন' }}</button>
        </form>
    </div>
</div>
@endsection

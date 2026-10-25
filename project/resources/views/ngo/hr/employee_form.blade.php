@extends('ngo.layouts.app')
@section('page-title', $employee->exists ? 'কর্মচারী সম্পাদনা' : 'নতুন কর্মচারী')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $employee->exists ? 'কর্মচারী সম্পাদনা: ' . $employee->name : 'নতুন কর্মচারী যোগ' }}</div>
        @if($employee->exists)<div class="page-subtitle">আইডি: {{ $employee->employee_id }}</div>@endif
    </div>
    <a href="{{ route('ngo.hr.employees') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<form action="{{ $employee->exists ? route('ngo.hr.employee.update', $employee) : route('ngo.hr.employee.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if($employee->exists) @method('PUT') @endif

    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">ব্যক্তিগত তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                @if(!$employee->exists)
                <div class="form-group">
                    <label class="form-label">শাখা</label>
                    <select name="branch_id" class="form-control">
                        <option value="">-- নির্বাচন --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id', $employee->branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">নাম <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">লিঙ্গ <span style="color:red">*</span></label>
                    <select name="gender" class="form-control" required>
                        @foreach(['male'=>'পুরুষ','female'=>'মহিলা','other'=>'অন্যান্য'] as $v => $l)
                        <option value="{{ $v }}" {{ old('gender', $employee->gender) === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">যোগদানের তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="join_date" class="form-control" value="{{ old('join_date', $employee->join_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">NID নম্বর</label>
                    <input type="text" name="nid_number" class="form-control" value="{{ old('nid_number', $employee->nid_number) }}">
                </div>
                @endif
                <div class="form-group">
                    <label class="form-label">পদবি <span style="color:red">*</span></label>
                    <input type="text" name="designation" class="form-control" value="{{ old('designation', $employee->designation) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">বিভাগ</label>
                    <input type="text" name="department" class="form-control" value="{{ old('department', $employee->department) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোবাইল</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}">
                </div>
                @if($employee->exists)
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="status" class="form-control">
                        @foreach(['active'=>'সক্রিয়','resigned'=>'অবসর','terminated'=>'বরখাস্ত'] as $v => $l)
                        <option value="{{ $v }}" {{ old('status', $employee->status) === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">অবসরের তারিখ</label>
                    <input type="date" name="resign_date" class="form-control" value="{{ old('resign_date', $employee->resign_date?->format('Y-m-d')) }}">
                </div>
                @endif
            </div>
            <div class="form-group">
                <label class="form-label">ঠিকানা</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $employee->address) }}</textarea>
            </div>
            @if(!$employee->exists)
            <div class="form-group">
                <label class="form-label">ছবি</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            @endif
        </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">বেতন ও ব্যাংক তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">মূল বেতন (৳) <span style="color:red">*</span></label>
                    <input type="number" name="basic_salary" class="form-control" value="{{ old('basic_salary', $employee->basic_salary) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label class="form-label">বাড়ি ভাড়া (৳)</label>
                    <input type="number" name="house_rent" class="form-control" value="{{ old('house_rent', $employee->house_rent ?? 0) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">চিকিৎসা ভাতা (৳)</label>
                    <input type="number" name="medical_allowance" class="form-control" value="{{ old('medical_allowance', $employee->medical_allowance ?? 0) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">যাতায়াত ভাতা (৳)</label>
                    <input type="number" name="transport_allowance" class="form-control" value="{{ old('transport_allowance', $employee->transport_allowance ?? 0) }}" min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">অন্যান্য ভাতা (৳)</label>
                    <input type="number" name="other_allowance" class="form-control" value="{{ old('other_allowance', $employee->other_allowance ?? 0) }}" min="0">
                </div>
                @if(!$employee->exists)
                <div class="form-group">
                    <label class="form-label">ব্যাংক একাউন্ট</label>
                    <input type="text" name="bank_account" class="form-control" value="{{ old('bank_account', $employee->bank_account) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ব্যাংকের নাম</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $employee->bank_name) }}">
                </div>
                @endif
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ $employee->exists ? 'আপডেট করুন' : 'সংরক্ষণ করুন' }}</button>
        </div>
    </div>
</form>

@if($employee->exists)
<form action="{{ route('ngo.hr.employee.credentials', $employee) }}" method="POST">
    @csrf
    <div class="card" style="margin-top:20px;">
        <div class="card-header"><span class="card-title"><i class="fa fa-key" style="color:var(--primary)"></i> স্টাফ প্যানেল লগইন</span></div>
        <div class="card-body">
            <div style="background:var(--primary-light);padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;">
                <i class="fa fa-info-circle"></i> কর্মচারী স্টাফ প্যানেলে (<code>/staff/login</code>) লগইন করবে
                <strong>Employee ID / ইমেইল / ফোন</strong> ও পাসওয়ার্ড দিয়ে।
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">নতুন পাসওয়ার্ড</label>
                    <input type="text" name="password" class="form-control" placeholder="খালি রাখলে অপরিবর্তিত থাকবে" minlength="6">
                    <div class="form-text">সর্বনিম্ন ৬ অক্ষর</div>
                </div>
                <div class="form-group">
                    <label class="form-label">লগইন অনুমতি</label>
                    <label style="display:flex;align-items:center;gap:8px;margin-top:8px;">
                        <input type="checkbox" name="login_enabled" value="1" {{ $employee->login_enabled ? 'checked' : '' }}>
                        স্টাফ প্যানেলে লগইন সক্রিয়
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-success"><i class="fa fa-save"></i> লগইন তথ্য সংরক্ষণ করুন</button>
        </div>
    </div>
</form>
@endif
@endsection

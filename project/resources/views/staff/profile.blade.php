@extends('staff.layouts.app')
@section('title', 'প্রোফাইল')
@section('page-title', 'প্রোফাইল')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">আমার প্রোফাইল</div>
        <div class="page-subtitle">ব্যক্তিগত তথ্য আপডেট করুন</div>
    </div>
    <a href="{{ route('staff.password') }}" class="btn btn-outline"><i class="fa fa-key"></i> পাসওয়ার্ড পরিবর্তন</a>
</div>

<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start;">
    <div class="card">
        <div class="card-body" style="text-align:center;">
            @if($employee->photo)
                <img src="{{ asset('storage/' . $employee->photo) }}" alt="" style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid var(--primary-light);">
            @else
                <div style="width:120px;height:120px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:44px;margin:0 auto;">{{ mb_substr($employee->name, 0, 1) }}</div>
            @endif
            <h3 style="margin-top:14px;font-size:18px;">{{ $employee->name }}</h3>
            <div style="color:var(--text-light);font-size:13px;">{{ $employee->designation ?? 'কর্মচারী' }}</div>
            <div style="margin-top:10px;">
                <span class="badge badge-purple">{{ $employee->employee_id }}</span>
                @if($employee->status === 'active')
                    <span class="badge badge-success">সক্রিয়</span>
                @else
                    <span class="badge badge-secondary">{{ $employee->status }}</span>
                @endif
            </div>
            <div style="margin-top:16px;text-align:left;font-size:13px;line-height:2;">
                <div><i class="fa fa-code-branch" style="width:20px;color:var(--text-light);"></i> {{ $employee->branch->name ?? '—' }}</div>
                <div><i class="fa fa-briefcase" style="width:20px;color:var(--text-light);"></i> {{ $employee->department ?? '—' }}</div>
                <div><i class="fa fa-calendar" style="width:20px;color:var(--text-light);"></i> যোগদান: {{ $employee->join_date?->format('d M Y') ?? '—' }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">তথ্য সম্পাদনা</span></div>
        <div class="card-body">
            <form action="{{ route('staff.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">নাম <span style="color:red">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $employee->name) }}" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ফোন</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $employee->phone) }}">
                        @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ইমেইল</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $employee->email) }}">
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ছবি</label>
                        <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                        @error('photo')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">ঠিকানা</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address', $employee->address) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সংরক্ষণ করুন</button>
            </form>
        </div>
    </div>
</div>

@endsection

@extends('customer.layouts.app')

@section('title', 'পাসওয়ার্ড পরিবর্তন')
@section('page-title', 'পাসওয়ার্ড পরিবর্তন')

@section('content')
<div class="page-header">
    <div class="page-title">পাসওয়ার্ড পরিবর্তন</div>
    <a href="{{ route('customer.profile') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> প্রোফাইল</a>
</div>

<div class="card" style="max-width:520px">
    <div class="card-header"><div class="card-title"><i class="fa fa-key"></i> নতুন পাসওয়ার্ড সেট করুন</div></div>
    <div class="card-body">
        <form action="{{ route('customer.password.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">বর্তমান পাসওয়ার্ড <span style="color:var(--danger)">*</span></label>
                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">নতুন পাসওয়ার্ড <span style="color:var(--danger)">*</span></label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                <div class="form-text">কমপক্ষে ৬ অক্ষরের হতে হবে।</div>
            </div>
            <div class="form-group">
                <label class="form-label">নতুন পাসওয়ার্ড নিশ্চিত করুন <span style="color:var(--danger)">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> পাসওয়ার্ড পরিবর্তন করুন</button>
        </form>
    </div>
</div>
@endsection

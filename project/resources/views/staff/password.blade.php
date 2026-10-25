@extends('staff.layouts.app')
@section('title', 'পাসওয়ার্ড পরিবর্তন')
@section('page-title', 'পাসওয়ার্ড')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">পাসওয়ার্ড পরিবর্তন</div>
        <div class="page-subtitle">নিরাপত্তার জন্য নিয়মিত পাসওয়ার্ড পরিবর্তন করুন</div>
    </div>
    <a href="{{ route('staff.profile') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> প্রোফাইল</a>
</div>

<div class="card" style="max-width:520px;">
    <div class="card-header"><span class="card-title">নতুন পাসওয়ার্ড সেট করুন</span></div>
    <div class="card-body">
        <form action="{{ route('staff.password.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">বর্তমান পাসওয়ার্ড <span style="color:red">*</span></label>
                <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">নতুন পাসওয়ার্ড <span style="color:red">*</span></label>
                <input type="password" name="password" class="form-control" required>
                <div class="form-text">কমপক্ষে ৬ অক্ষর</div>
            </div>
            <div class="form-group">
                <label class="form-label">নতুন পাসওয়ার্ড নিশ্চিত করুন <span style="color:red">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-key"></i> পাসওয়ার্ড আপডেট করুন</button>
        </form>
    </div>
</div>

@endsection

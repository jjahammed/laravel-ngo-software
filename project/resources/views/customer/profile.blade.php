@extends('customer.layouts.app')

@section('title', 'প্রোফাইল')
@section('page-title', 'প্রোফাইল')

@section('content')
<div class="page-header">
    <div class="page-title">আমার প্রোফাইল</div>
    <a href="{{ route('customer.password') }}" class="btn btn-outline btn-sm"><i class="fa fa-key"></i> পাসওয়ার্ড পরিবর্তন</a>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-user"></i> ব্যক্তিগত তথ্য</div></div>
    <div class="card-body">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:22px">
            @if($member->photo)
                <img src="{{ asset('storage/' . $member->photo) }}" style="width:84px;height:84px;border-radius:50%;object-fit:cover;border:3px solid var(--primary)">
            @else
                <div style="width:84px;height:84px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-size:32px;font-weight:700">{{ mb_substr($member->name, 0, 1) }}</div>
            @endif
            <div>
                <div style="font-size:18px;font-weight:700">{{ $member->name }}</div>
                <div class="stat-label">হিসাব নম্বর: {{ $member->account_number }}</div>
                @if($member->branch)<div class="stat-label">শাখা: {{ $member->branch->name }}</div>@endif
            </div>
        </div>

        {{-- Read-only info --}}
        <div class="form-grid">
            <div class="form-group">
                <div class="stat-label">পিতার নাম</div>
                <strong>{{ $member->father_name ?? '—' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">এনআইডি নম্বর</div>
                <strong>{{ $member->nid_number ?? '—' }}</strong>
            </div>
            <div class="form-group">
                <div class="stat-label">যোগদানের তারিখ</div>
                <strong>{{ optional($member->join_date)->format('d M, Y') ?? '—' }}</strong>
            </div>
        </div>

        <hr style="border:none;border-top:1px solid var(--border);margin:8px 0 22px">

        <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">ফোন নম্বর</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}">
                    @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $member->email) }}">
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
                <textarea name="address" class="form-control">{{ old('address', $member->address) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সংরক্ষণ করুন</button>
        </form>
    </div>
</div>
@endsection

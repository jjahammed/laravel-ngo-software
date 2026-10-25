@extends('ngo.layouts.app')
@section('page-title', 'প্রোফাইল সম্পাদনা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">প্রোফাইল সম্পাদনা</div>
        <div class="page-subtitle">আপনার অ্যাকাউন্টের তথ্য হালনাগাদ করুন</div>
    </div>
    <a href="{{ route('admin.password') }}" class="btn btn-outline"><i class="fa fa-key"></i> পাসওয়ার্ড পরিবর্তন</a>
</div>

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div style="display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start;">
        <div class="card">
            <div class="card-header"><span class="card-title">প্রোফাইল ছবি</span></div>
            <div class="card-body" style="text-align:center;">
                @php $photo = $data->photo ? asset('assets/images/admin/'.$data->photo) : asset('assets/images/noimage.png'); @endphp
                <img id="photoPreview" src="{{ $photo }}" alt="Profile"
                    style="width:150px;height:150px;border-radius:50%;object-fit:cover;border:3px solid var(--primary-light);margin-bottom:14px;">
                <div class="form-group" style="margin-bottom:0;">
                    <label for="photoInput" class="btn btn-outline btn-sm" style="cursor:pointer;">
                        <i class="fa fa-upload"></i> ছবি পরিবর্তন করুন
                    </label>
                    <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none;">
                    <div class="form-text">JPG, PNG বা SVG (সর্বোচ্চ 2MB)</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">অ্যাকাউন্ট তথ্য</span></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">নাম <span style="color:red">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $data->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ইমেইল <span style="color:red">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $data->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ফোন</label>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $data->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">ভূমিকা</label>
                        <input type="text" class="form-control" value="{{ $data->role->name ?? 'Admin' }}" readonly style="background:var(--bg);">
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সংরক্ষণ করুন</button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('photoInput').addEventListener('change', function(e) {
    if (e.target.files && e.target.files[0]) {
        const reader = new FileReader();
        reader.onload = ev => document.getElementById('photoPreview').src = ev.target.result;
        reader.readAsDataURL(e.target.files[0]);
    }
});
</script>
@endpush

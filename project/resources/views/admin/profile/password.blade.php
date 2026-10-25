@extends('ngo.layouts.app')
@section('page-title', 'পাসওয়ার্ড পরিবর্তন')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">পাসওয়ার্ড পরিবর্তন</div>
        <div class="page-subtitle">আপনার অ্যাকাউন্টের নিরাপত্তা নিশ্চিত করুন</div>
    </div>
    <a href="{{ route('admin.profile') }}" class="btn btn-outline"><i class="fa fa-user"></i> প্রোফাইল</a>
</div>

<div style="max-width:520px;margin:0 auto;">
    <form action="{{ route('admin.password.update') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa fa-lock" style="color:var(--primary)"></i> পাসওয়ার্ড আপডেট</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">বর্তমান পাসওয়ার্ড <span style="color:red">*</span></label>
                    <input type="password" name="cpass" class="form-control" placeholder="বর্তমান পাসওয়ার্ড দিন" required>
                </div>
                <div class="form-group">
                    <label class="form-label">নতুন পাসওয়ার্ড <span style="color:red">*</span></label>
                    <input type="password" name="newpass" id="newpass" class="form-control" placeholder="নতুন পাসওয়ার্ড দিন" required minlength="6">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">নতুন পাসওয়ার্ড পুনরায় লিখুন <span style="color:red">*</span></label>
                    <input type="password" name="renewpass" id="renewpass" class="form-control" placeholder="পুনরায় নতুন পাসওয়ার্ড দিন" required minlength="6">
                    <div class="form-text" id="matchText"></div>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> পাসওয়ার্ড পরিবর্তন করুন</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const np = document.getElementById('newpass'), rp = document.getElementById('renewpass'), mt = document.getElementById('matchText');
function checkMatch() {
    if (!rp.value) { mt.textContent = ''; return; }
    if (np.value === rp.value) { mt.textContent = '✓ পাসওয়ার্ড মিলেছে'; mt.style.color = 'var(--secondary)'; }
    else { mt.textContent = '✗ পাসওয়ার্ড মেলেনি'; mt.style.color = 'var(--danger)'; }
}
np.addEventListener('input', checkMatch);
rp.addEventListener('input', checkMatch);
</script>
@endpush

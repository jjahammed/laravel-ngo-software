@extends('ngo.layouts.app')
@section('page-title', 'Email পাঠান')
@section('content')
<div class="page-header">
    <div><div class="page-title">Email রচনা ও পাঠান</div></div>
    <a href="{{ route('ngo.communication.email_history') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ইতিহাস</a>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">Email পাঠান</span></div>
    <div class="card-body">
        <form action="{{ route('ngo.communication.email_send') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্য (ঐচ্ছিক)</label>
                    <select name="member_id" class="form-control" id="memberSelect">
                        <option value="">-- সাধারণ গ্রাহক --</option>
                        @foreach(\App\Models\Ngo\Member::where('status','active')->orderBy('name')->get() as $m)
                        <option value="{{ $m->id }}" data-email="{{ $m->email }}" data-name="{{ $m->name }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>{{ $m->account_number }} — {{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">গ্রাহকের নাম</label>
                    <input type="text" name="customer_name" id="customerName" class="form-control" value="{{ old('customer_name') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল ঠিকানা <span style="color:red">*</span></label>
                    <input type="email" name="email_address" id="emailAddress" class="form-control @error('email_address') is-invalid @enderror" value="{{ old('email_address') }}" required>
                    @error('email_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">বিষয় <span style="color:red">*</span></label>
                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required>
                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">ইমেইল বিষয়বস্তু <span style="color:red">*</span></label>
                    <textarea name="email_content" class="form-control @error('email_content') is-invalid @enderror" rows="8" required>{{ old('email_content') }}</textarea>
                    @error('email_content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:12px;"><i class="fa fa-paper-plane"></i> Email পাঠান</button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.getElementById('memberSelect').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (opt.value) {
        document.getElementById('customerName').value = opt.dataset.name || '';
        if (opt.dataset.email) document.getElementById('emailAddress').value = opt.dataset.email;
    }
});
</script>
@endpush

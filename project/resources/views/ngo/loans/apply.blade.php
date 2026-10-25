@extends('ngo.layouts.app')
@section('page-title', 'ঋণের আবেদন')
@section('content')
<div class="page-header">
    <div><div class="page-title">নতুন ঋণের আবেদন</div></div>
    <a href="{{ route('ngo.loans.applications') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<form action="{{ route('ngo.loans.apply.store') }}" method="POST">
    @csrf
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">আবেদনের তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্য নির্বাচন করুন <span style="color:red">*</span></label>
                    <select name="member_id" class="form-control" required>
                        <option value="">-- সদস্য নির্বাচন --</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>{{ $m->account_number }} — {{ $m->name }} ({{ $m->branch->name ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">স্কিম/পণ্য <span style="color:red">*</span></label>
                    <select name="scheme_id" class="form-control" required>
                        <option value="">-- স্কিম নির্বাচন --</option>
                        @foreach($schemes as $sc)
                        <option value="{{ $sc->id }}" {{ old('scheme_id') == $sc->id ? 'selected' : '' }}>{{ $sc->name }} ({{ $sc->interest_rate }}% — {{ $sc->interest_method }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ঋণের পরিমাণ (৳) <span style="color:red">*</span></label>
                    <input type="number" name="requested_amount" class="form-control" min="1000" value="{{ old('requested_amount') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">মেয়াদ (মাস) <span style="color:red">*</span></label>
                    <input type="number" name="duration_months" class="form-control" min="1" value="{{ old('duration_months', 12) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">উদ্দেশ্য <span style="color:red">*</span></label>
                    <select name="purpose" class="form-control" required>
                        <option value="agriculture">কৃষি</option>
                        <option value="business">ব্যবসা</option>
                        <option value="education">শিক্ষা</option>
                        <option value="housing">গৃহনির্মাণ</option>
                        <option value="emergency">জরুরী</option>
                        <option value="other">অন্যান্য</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">আবেদনের তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="application_date" class="form-control" value="{{ old('application_date', date('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">উদ্দেশ্যের বিবরণ</label>
                <textarea name="purpose_details" class="form-control">{{ old('purpose_details') }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">জামানতের ধরন</label>
                    <input type="text" name="collateral" class="form-control" value="{{ old('collateral') }}" placeholder="যেমন: জমির দলিল, সোনার গহনা">
                </div>
            </div>
        </div>
    </div>

    {{-- GUARANTORS --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <span class="card-title">গ্যারান্টার তথ্য</span>
            <button type="button" class="btn btn-outline btn-sm" onclick="addGuarantor()"><i class="fa fa-plus"></i> গ্যারান্টার যোগ করুন</button>
        </div>
        <div class="card-body" id="guarantorContainer">
            <div class="guarantor-row" style="border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:12px;">
                <div class="form-grid">
                    <div class="form-group"><label class="form-label">গ্যারান্টারের নাম <span style="color:red">*</span></label><input type="text" name="guarantors[0][name]" class="form-control"></div>
                    <div class="form-group"><label class="form-label">সম্পর্ক <span style="color:red">*</span></label><input type="text" name="guarantors[0][relation]" class="form-control" placeholder="যেমন: ভাই, প্রতিবেশী"></div>
                    <div class="form-group"><label class="form-label">ফোন নম্বর</label><input type="text" name="guarantors[0][phone]" class="form-control"></div>
                    <div class="form-group"><label class="form-label">NID নম্বর</label><input type="text" name="guarantors[0][nid_number]" class="form-control"></div>
                </div>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> আবেদন জমা দিন</button>
</form>
@endsection
@push('scripts')
<script>
let gCount = 1;
function addGuarantor() {
    const c = document.getElementById('guarantorContainer');
    const h = `<div class="guarantor-row" style="border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:12px;">
        <div style="display:flex;justify-content:flex-end;margin-bottom:8px;"><button type="button" onclick="this.closest('.guarantor-row').remove()" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></div>
        <div class="form-grid">
            <div class="form-group"><label class="form-label">গ্যারান্টারের নাম</label><input type="text" name="guarantors[${gCount}][name]" class="form-control"></div>
            <div class="form-group"><label class="form-label">সম্পর্ক</label><input type="text" name="guarantors[${gCount}][relation]" class="form-control"></div>
            <div class="form-group"><label class="form-label">ফোন</label><input type="text" name="guarantors[${gCount}][phone]" class="form-control"></div>
            <div class="form-group"><label class="form-label">NID</label><input type="text" name="guarantors[${gCount}][nid_number]" class="form-control"></div>
        </div>
    </div>`;
    c.insertAdjacentHTML('beforeend', h);
    gCount++;
}
</script>
@endpush

@extends('ngo.layouts.app')
@section('page-title', 'লোকেশন রেকর্ড')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">নতুন লোকেশন ট্র্যাকিং রেকর্ড</div>
    </div>
    <a href="{{ route('ngo.hr.location.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ route('ngo.hr.location.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header"><span class="card-title">ট্র্যাকিং তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">কর্মচারী <span style="color:red">*</span></label>
                    <select name="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" data-branch="{{ $emp->branch_id }}" {{ old('employee_id', $tracking->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->employee_id }} — {{ $emp->name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শাখা</label>
                    <select name="branch_id" class="form-control">
                        <option value="">-- স্বয়ংক্রিয় --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id', $tracking->branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ট্র্যাকিং তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="tracking_date" class="form-control @error('tracking_date') is-invalid @enderror" value="{{ old('tracking_date', $tracking->tracking_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" required>
                    @error('tracking_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">চেক-ইন সময়</label>
                    <input type="time" name="check_in_time" class="form-control" value="{{ old('check_in_time', $tracking->check_in_time ? substr($tracking->check_in_time, 0, 5) : '') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">চেক-আউট সময়</label>
                    <input type="time" name="check_out_time" class="form-control" value="{{ old('check_out_time', $tracking->check_out_time ? substr($tracking->check_out_time, 0, 5) : '') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">লাইভ ট্র্যাকিং</label>
                    <select name="live_tracking_status" class="form-control">
                        @foreach(\App\Models\Ngo\EmployeeLocationTracking::TRACKING_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('live_tracking_status', $tracking->live_tracking_status ?? 'inactive') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">GPS অটো ফেচ</label>
                    <button type="button" class="btn btn-info btn-sm" id="fetchGpsBtn"><i class="fa fa-crosshairs"></i> বর্তমান লোকেশন নিন</button>
                </div>
                <div class="form-group">
                    <label class="form-label">অক্ষাংশ (Latitude)</label>
                    <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude', $tracking->latitude) }}" placeholder="23.8103">
                </div>
                <div class="form-group">
                    <label class="form-label">দ্রাঘিমাংশ (Longitude)</label>
                    <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude', $tracking->longitude) }}" placeholder="90.4125">
                </div>
                <div class="form-group">
                    <label class="form-label">GPS নির্ভুলতা (মি.)</label>
                    <input type="number" step="any" name="gps_accuracy" class="form-control" value="{{ old('gps_accuracy', $tracking->gps_accuracy) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ডিভাইস নাম</label>
                    <input type="text" name="device_name" class="form-control" value="{{ old('device_name', $tracking->device_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">IMEI</label>
                    <input type="text" name="imei_number" class="form-control" value="{{ old('imei_number', $tracking->imei_number) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ইন্টারনেট</label>
                    <select name="internet_status" class="form-control">
                        <option value="">--</option>
                        @foreach(\App\Models\Ngo\EmployeeLocationTracking::INTERNET_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('internet_status', $tracking->internet_status) === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ব্যাটারি (%)</label>
                    <input type="number" name="battery_percentage" class="form-control" min="0" max="100" value="{{ old('battery_percentage', $tracking->battery_percentage) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ভ্রমণ দূরত্ব (কিমি)</label>
                    <input type="number" step="any" name="travel_distance" class="form-control" value="{{ old('travel_distance', $tracking->travel_distance) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ভ্রমণ সময় (মিনিট)</label>
                    <input type="number" name="travel_duration" class="form-control" value="{{ old('travel_duration', $tracking->travel_duration) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">যাচাই স্ট্যাটাস</label>
                    <select name="location_verification_status" class="form-control">
                        @foreach(\App\Models\Ngo\EmployeeLocationTracking::VERIFY_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('location_verification_status', $tracking->location_verification_status ?? 'unverified') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">ঠিকানা</label>
                    <textarea name="location_address" class="form-control" rows="2">{{ old('location_address', $tracking->location_address) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">চেক-ইন সেলফি</label>
                    <input type="file" name="check_in_selfie" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label">চেক-আউট সেলফি</label>
                    <input type="file" name="check_out_selfie" class="form-control" accept="image/*">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $tracking->remarks) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সংরক্ষণ করুন</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('fetchGpsBtn')?.addEventListener('click', function() {
    if (!navigator.geolocation) { alert('GPS সমর্থিত নয়'); return; }
    navigator.geolocation.getCurrentPosition(function(pos) {
        document.querySelector('[name=latitude]').value = pos.coords.latitude.toFixed(7);
        document.querySelector('[name=longitude]').value = pos.coords.longitude.toFixed(7);
        document.querySelector('[name=gps_accuracy]').value = Math.round(pos.coords.accuracy);
        fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + pos.coords.latitude + '&lon=' + pos.coords.longitude)
            .then(r => r.json()).then(d => { document.querySelector('[name=location_address]').value = d.display_name || ''; });
    }, () => alert('GPS পাওয়া যায়নি'), { enableHighAccuracy: true });
});
document.querySelector('[name=employee_id]')?.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const branchSel = document.querySelector('[name=branch_id]');
    if (opt.dataset.branch && branchSel) branchSel.value = opt.dataset.branch;
});
</script>
@endpush

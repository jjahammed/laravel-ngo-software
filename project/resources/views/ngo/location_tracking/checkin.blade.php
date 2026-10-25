@extends('ngo.layouts.app')
@section('page-title', 'লাইভ চেক-ইন')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">লাইভ GPS চেক-ইন</div>
        <div class="page-subtitle">ক্যামেরা + GPS দিয়ে সরাসরি চেক-ইন করুন</div>
    </div>
    <a href="{{ route('ngo.hr.location.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> তালিকায় ফিরুন</a>
</div>

<form action="{{ route('ngo.hr.location.checkin') }}" method="POST" enctype="multipart/form-data" id="checkInForm">
    @csrf
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">কর্মচারী ও ডিভাইস</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">কর্মচারী <span style="color:red">*</span></label>
                    <select name="employee_id" id="employee_id" class="form-control" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" data-code="{{ $emp->employee_id }}" data-branch="{{ $emp->branch_id }}">{{ $emp->employee_id }} — {{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">কর্মচারী কোড</label>
                    <input type="text" id="employee_code" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">শাখা</label>
                    <select name="branch_id" class="form-control">
                        <option value="">-- স্বয়ংক্রিয় --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ডিভাইস নাম</label>
                    <input type="text" name="device_name" id="device_name" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">ইন্টারনেট</label>
                    <select name="internet_status" id="internet_status" class="form-control">
                        <option value="online">অনলাইন</option>
                        <option value="offline">অফলাইন</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ব্যাটারি (%)</label>
                    <input type="number" name="battery_percentage" id="battery_percentage" class="form-control" min="0" max="100">
                </div>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa fa-map-marker-alt"></i> GPS লোকেশন</span></div>
            <div class="card-body">
                <button type="button" class="btn btn-info btn-sm" id="fetchGpsBtn" style="margin-bottom:14px;"><i class="fa fa-crosshairs"></i> GPS লোকেশন নিন</button>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Latitude <span style="color:red">*</span></label>
                        <input type="number" step="any" name="latitude" id="latitude" class="form-control" required readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Longitude <span style="color:red">*</span></label>
                        <input type="number" step="any" name="longitude" id="longitude" class="form-control" required readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label">GPS Accuracy (m)</label>
                        <input type="number" step="any" name="gps_accuracy" id="gps_accuracy" class="form-control" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">ঠিকানা (Auto Fetch)</label>
                    <textarea name="location_address" id="location_address" class="form-control" rows="3" readonly></textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa fa-camera"></i> লাইভ ক্যামেরা সেলফি</span></div>
            <div class="card-body">
                <video id="camera" autoplay playsinline style="width:100%;max-height:240px;background:#000;border-radius:8px;"></video>
                <canvas id="canvas" style="display:none;"></canvas>
                <input type="file" name="check_in_selfie" id="check_in_selfie" accept="image/*" style="display:none;" required>
                <div style="margin-top:12px;display:flex;gap:10px;">
                    <button type="button" class="btn btn-primary btn-sm" id="startCameraBtn"><i class="fa fa-video"></i> ক্যামেরা চালু</button>
                    <button type="button" class="btn btn-success btn-sm" id="captureBtn" disabled><i class="fa fa-camera"></i> ছবি তুলুন</button>
                </div>
                <img id="preview" style="display:none;margin-top:12px;max-width:100%;border-radius:8px;border:2px solid var(--secondary);">
            </div>
        </div>
    </div>

    <div class="card" style="margin-top:20px;">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">মন্তব্য</label>
                <textarea name="remarks" class="form-control" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" id="submitBtn" disabled><i class="fa fa-sign-in-alt"></i> চেক-ইন সম্পন্ন করুন</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('device_name').value = navigator.userAgent.substring(0, 80);
document.getElementById('internet_status').value = navigator.onLine ? 'online' : 'offline';
if (navigator.getBattery) {
    navigator.getBattery().then(b => { document.getElementById('battery_percentage').value = Math.round(b.level * 100); });
}

document.getElementById('employee_id').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    document.getElementById('employee_code').value = opt.dataset.code || '';
});

document.getElementById('fetchGpsBtn').addEventListener('click', function() {
    if (!navigator.geolocation) { alert('GPS সমর্থিত নয়'); return; }
    this.disabled = true;
    this.innerHTML = '<i class="fa fa-spinner fa-spin"></i> GPS খুঁজছি...';
    navigator.geolocation.getCurrentPosition(function(pos) {
        document.getElementById('latitude').value = pos.coords.latitude.toFixed(7);
        document.getElementById('longitude').value = pos.coords.longitude.toFixed(7);
        document.getElementById('gps_accuracy').value = Math.round(pos.coords.accuracy);
        fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + pos.coords.latitude + '&lon=' + pos.coords.longitude)
            .then(r => r.json()).then(d => {
                document.getElementById('location_address').value = d.display_name || '';
            }).catch(() => {});
        document.getElementById('fetchGpsBtn').disabled = false;
        document.getElementById('fetchGpsBtn').innerHTML = '<i class="fa fa-crosshairs"></i> GPS লোকেশন নিন';
        validateForm();
    }, function() {
        alert('GPS পাওয়া যায়নি');
        document.getElementById('fetchGpsBtn').disabled = false;
        document.getElementById('fetchGpsBtn').innerHTML = '<i class="fa fa-crosshairs"></i> GPS লোকেশন নিন';
    }, { enableHighAccuracy: true, timeout: 15000 });
});

let stream = null;
document.getElementById('startCameraBtn').addEventListener('click', async function() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
        document.getElementById('camera').srcObject = stream;
        document.getElementById('captureBtn').disabled = false;
    } catch(e) { alert('ক্যামেরা চালু করা যায়নি: ' + e.message); }
});

document.getElementById('captureBtn').addEventListener('click', function() {
    const video = document.getElementById('camera');
    const canvas = document.getElementById('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    canvas.toBlob(function(blob) {
        const file = new File([blob], 'selfie.jpg', { type: 'image/jpeg' });
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('check_in_selfie').files = dt.files;
        document.getElementById('preview').src = canvas.toDataURL('image/jpeg');
        document.getElementById('preview').style.display = 'block';
        validateForm();
    }, 'image/jpeg', 0.9);
});

function validateForm() {
    const ok = document.getElementById('latitude').value && document.getElementById('check_in_selfie').files.length;
    document.getElementById('submitBtn').disabled = !ok;
}
</script>
@endpush

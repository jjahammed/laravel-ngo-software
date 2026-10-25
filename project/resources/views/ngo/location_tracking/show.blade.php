@extends('ngo.layouts.app')
@section('page-title', 'লোকেশন বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">লোকেশন ট্র্যাকিং — {{ $tracking->location_code }}</div>
        <div class="page-subtitle">{{ $tracking->employee->name ?? '' }} | {{ $tracking->tracking_date?->format('d/m/Y') }}</div>
    </div>
    <div>
        <a href="{{ route('ngo.hr.location.map') }}" class="btn btn-primary" style="margin-right:8px;"><i class="fa fa-map-marked-alt"></i> লাইভ ম্যাপ</a>
        <a href="{{ route('ngo.hr.location.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> তালিকায় ফিরুন</a>
    </div>
</div>

@if($tracking->latitude && $tracking->longitude)
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-map-marker-alt" style="color:var(--danger)"></i> অবস্থান ম্যাপ</span>
        <a href="https://www.google.com/maps?q={{ $tracking->latitude }},{{ $tracking->longitude }}" target="_blank" class="btn btn-outline btn-sm"><i class="fa fa-external-link-alt"></i> Google Maps এ খুলুন</a>
    </div>
    <div class="card-body" style="padding:0;">
        @php $gkey = ($ngoSettings->google_map_api_key ?? null); @endphp
        @if($gkey)
        <iframe width="100%" height="360" style="border:0;display:block;" loading="lazy" allowfullscreen
            src="https://www.google.com/maps/embed/v1/place?key={{ $gkey }}&q={{ $tracking->latitude }},{{ $tracking->longitude }}&zoom=16"></iframe>
        @else
        <iframe width="100%" height="360" style="border:0;display:block;" loading="lazy"
            src="https://maps.google.com/maps?q={{ $tracking->latitude }},{{ $tracking->longitude }}&z=16&output=embed"></iframe>
        @endif
    </div>
</div>
@endif

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">মৌলিক তথ্য</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                @php $fields = [
                    'কর্মচারী' => ($tracking->employee->employee_id ?? '') . ' — ' . ($tracking->employee->name ?? '—'),
                    'শাখা' => $tracking->branch->name ?? '—',
                    'তারিখ' => $tracking->tracking_date?->format('d/m/Y'),
                    'চেক-ইন' => $tracking->check_in_time ? substr($tracking->check_in_time, 0, 8) : '—',
                    'চেক-আউট' => $tracking->check_out_time ? substr($tracking->check_out_time, 0, 8) : '—',
                    'লাইভ ট্র্যাকিং' => \App\Models\Ngo\EmployeeLocationTracking::TRACKING_LABELS[$tracking->live_tracking_status] ?? $tracking->live_tracking_status,
                    'যাচাই' => \App\Models\Ngo\EmployeeLocationTracking::VERIFY_LABELS[$tracking->location_verification_status] ?? ($tracking->location_verification_status ?? '—'),
                    'ইন্টারনেট' => \App\Models\Ngo\EmployeeLocationTracking::INTERNET_LABELS[$tracking->internet_status] ?? ($tracking->internet_status ?? '—'),
                    'ডিভাইস' => $tracking->device_name,
                    'IMEI' => $tracking->imei_number,
                    'ব্যাটারি' => $tracking->battery_percentage !== null ? $tracking->battery_percentage . '%' : null,
                    'ভ্রমণ দূরত্ব' => $tracking->travel_distance ? number_format($tracking->travel_distance, 2) . ' কিমি' : null,
                    'ভ্রমণ সময়' => $tracking->travel_duration ? $tracking->travel_duration . ' মিনিট' : null,
                ]; @endphp
                @foreach($fields as $label => $value)
                @if($value)
                <div>
                    <div style="font-size:11px;text-transform:uppercase;color:var(--text-light);margin-bottom:3px;">{{ $label }}</div>
                    <div style="font-size:14px;font-weight:500;">{{ $value }}</div>
                </div>
                @endif
                @endforeach
            </div>
            @if($tracking->location_address)
            <div style="margin-top:16px;">
                <div style="font-size:11px;text-transform:uppercase;color:var(--text-light);margin-bottom:3px;">ঠিকানা</div>
                <div style="font-size:14px;">{{ $tracking->location_address }}</div>
            </div>
            @endif
            @if($tracking->latitude && $tracking->longitude)
            <div style="margin-top:16px;">
                <div style="font-size:11px;text-transform:uppercase;color:var(--text-light);margin-bottom:3px;">GPS স্থানাঙ্ক</div>
                <div style="font-size:14px;">{{ $tracking->latitude }}, {{ $tracking->longitude }} @if($tracking->gps_accuracy)(±{{ $tracking->gps_accuracy }}m)@endif</div>
            </div>
            @endif
            @if($tracking->remarks)
            <div style="margin-top:16px;">
                <div style="font-size:11px;text-transform:uppercase;color:var(--text-light);margin-bottom:3px;">মন্তব্য</div>
                <div style="font-size:14px;">{{ $tracking->remarks }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">সেলফি</span></div>
        <div class="card-body" style="display:flex;gap:16px;flex-wrap:wrap;">
            @if($tracking->check_in_selfie)
            <div style="text-align:center;">
                <div style="font-size:12px;color:var(--text-light);margin-bottom:8px;">চেক-ইন</div>
                <img src="{{ asset('storage/' . $tracking->check_in_selfie) }}" style="max-width:180px;border-radius:8px;border:1px solid var(--border);">
            </div>
            @endif
            @if($tracking->check_out_selfie)
            <div style="text-align:center;">
                <div style="font-size:12px;color:var(--text-light);margin-bottom:8px;">চেক-আউট</div>
                <img src="{{ asset('storage/' . $tracking->check_out_selfie) }}" style="max-width:180px;border-radius:8px;border:1px solid var(--border);">
            </div>
            @endif
            @if(!$tracking->check_in_selfie && !$tracking->check_out_selfie)
            <div style="color:var(--text-light);padding:20px;">কোনো সেলফি আপলোড করা হয়নি</div>
            @endif
        </div>
    </div>
</div>

@if(!$tracking->check_out_time)
<div class="card">
    <div class="card-header"><span class="card-title">চেক-আউট রেকর্ড করুন</span></div>
    <div class="card-body">
        <form action="{{ route('ngo.hr.location.checkout', $tracking) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">অক্ষাংশ</label>
                    <input type="number" step="any" name="latitude" class="form-control" value="{{ old('latitude') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">দ্রাঘিমাংশ</label>
                    <input type="number" step="any" name="longitude" class="form-control" value="{{ old('longitude') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ভ্রমণ দূরত্ব (কিমি)</label>
                    <input type="number" step="any" name="travel_distance" class="form-control" value="{{ old('travel_distance') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ভ্রমণ সময় (মিনিট)</label>
                    <input type="number" name="travel_duration" class="form-control" value="{{ old('travel_duration') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">চেক-আউট সেলফি</label>
                    <input type="file" name="check_out_selfie" class="form-control" accept="image/*">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">ঠিকানা</label>
                    <textarea name="location_address" class="form-control" rows="2">{{ old('location_address') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-success" style="margin-top:12px;"><i class="fa fa-sign-out-alt"></i> চেক-আউট করুন</button>
        </form>
    </div>
</div>
@endif
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'সিস্টেম সেটিংস')
@section('content')
<div class="page-header">
    <div><div class="page-title">সিস্টেম সেটিংস</div><div class="page-subtitle">NGO সিস্টেমের মূল কনফিগারেশন</div></div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('ngo.settings.schemes') }}" class="btn btn-outline btn-sm"><i class="fa fa-list"></i> স্কিম/পণ্য সেটআপ</a>
        <a href="{{ route('ngo.settings.audit_logs') }}" class="btn btn-outline btn-sm"><i class="fa fa-history"></i> অডিট লগ</a>
    </div>
</div>

<form action="{{ route('ngo.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fa fa-building"></i> প্রতিষ্ঠানের তথ্য</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">প্রতিষ্ঠানের নাম</label>
                    <input type="text" name="org_name" class="form-control" value="{{ old('org_name', $settings->org_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">সংক্ষিপ্ত নাম</label>
                    <input type="text" name="org_short_name" class="form-control" value="{{ old('org_short_name', $settings->org_short_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">নিবন্ধন নম্বর</label>
                    <input type="text" name="reg_number" class="form-control" value="{{ old('reg_number', $settings->reg_number) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ঠিকানা</label>
                    <textarea name="address" class="form-control">{{ old('address', $settings->address) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">ফোন</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ইমেইল</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $settings->email) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">লোগো</label>
                    @if($settings->logoUrl())
                        <img src="{{ $settings->logoUrl() }}?v={{ optional($settings->updated_at)->timestamp ?? time() }}" alt="Logo" style="height:60px;margin-bottom:8px;display:block;object-fit:contain;">
                    @endif
                    <input type="file" name="logo" class="form-control" accept="image/jpeg,image/png,image/svg+xml,image/webp,image/gif">
                    <div class="form-text">এডমিন প্যানেল সাইডবারে দেখা যাবে (JPG, PNG, SVG, WebP)</div>
                </div>
                <div class="form-group">
                    <label class="form-label">ফেভআইকন</label>
                    @if($settings->faviconUrl())
                        <img src="{{ $settings->faviconUrl() }}?v={{ optional($settings->updated_at)->timestamp ?? time() }}" alt="Favicon" style="height:32px;width:32px;margin-bottom:8px;display:block;object-fit:contain;">
                    @endif
                    <input type="file" name="favicon" class="form-control" accept="image/jpeg,image/png,image/svg+xml,image/x-icon,image/vnd.microsoft.icon,.ico,.webp,.gif">
                    <div class="form-text">ব্রাউজার ট্যাব আইকন (PNG বা ICO, বর্গাকার ছবি ভালো)</div>
                    @error('favicon')
                        <div class="form-text" style="color:#c5221f;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div>
            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><span class="card-title"><i class="fa fa-cog"></i> আর্থিক কনফিগারেশন</span></div>
                <div class="card-body">
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">মুদ্রার প্রতীক</label>
                            <input type="text" name="currency_symbol" class="form-control" value="{{ old('currency_symbol', $settings->currency_symbol ?? '৳') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">মুদ্রার কোড</label>
                            <input type="text" name="currency_code" class="form-control" value="{{ old('currency_code', $settings->currency_code ?? 'BDT') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">আর্থিক বছর শুরু (MM-DD)</label>
                            <input type="text" name="financial_year_start" class="form-control" value="{{ old('financial_year_start', $settings->financial_year_start ?? '01-01') }}" placeholder="01-01">
                        </div>
                        <div class="form-group">
                            <label class="form-label">আর্থিক বছর শেষ (MM-DD)</label>
                            <input type="text" name="financial_year_end" class="form-control" value="{{ old('financial_year_end', $settings->financial_year_end ?? '12-31') }}" placeholder="12-31">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">টাইমজোন</label>
                        <select name="timezone" class="form-control">
                            <option value="Asia/Dhaka" {{ ($settings->timezone ?? 'Asia/Dhaka') === 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka (Bangladesh)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><span class="card-title"><i class="fa fa-sms"></i> SMS সেটিংস</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">SMS API URL</label>
                        <input type="url" name="sms_api_url" class="form-control" value="{{ old('sms_api_url', $settings->sms_api_url) }}" placeholder="https://api.sms-provider.com/send">
                    </div>
                    <div class="form-group">
                        <label class="form-label">API Key</label>
                        <input type="text" name="sms_api_key" class="form-control" value="{{ old('sms_api_key', $settings->sms_api_key) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sender ID</label>
                        <input type="text" name="sms_sender_id" class="form-control" value="{{ old('sms_sender_id', $settings->sms_sender_id) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <input type="checkbox" name="sms_enabled" value="1" {{ $settings->sms_enabled ? 'checked' : '' }}>
                            SMS সক্রিয় করুন
                        </label>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-bottom:16px;">
                <div class="card-header"><span class="card-title"><i class="fa fa-map-marked-alt"></i> Google Map / লাইভ ট্র্যাকিং</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Google Maps API Key</label>
                        <input type="text" name="google_map_api_key" class="form-control" value="{{ old('google_map_api_key', $settings->google_map_api_key ?? '') }}" placeholder="AIza...">
                        <div class="form-text">
                            Google Cloud Console থেকে "Maps JavaScript API" ও "Maps Embed API" সক্রিয় করে key নিন।
                            খালি রাখলে OpenStreetMap ব্যবহার হবে (বিনামূল্যে, key ছাড়াই কাজ করে)।
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <input type="checkbox" name="live_tracking_enabled" value="1" {{ ($settings->live_tracking_enabled ?? true) ? 'checked' : '' }}>
                            লাইভ ট্র্যাকিং সক্রিয় করুন
                        </label>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="card-title"><i class="fa fa-lock"></i> নিরাপত্তা</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">অটো লগআউট (মিনিট)</label>
                        <input type="number" name="auto_logout_minutes" class="form-control" value="{{ old('auto_logout_minutes', $settings->auto_logout_minutes ?? 30) }}" min="5">
                        <div class="form-text">নির্দিষ্ট সময় নিষ্ক্রিয় থাকলে স্বয়ংক্রিয়ভাবে লগআউট হবে</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:20px;">
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> সেটিংস সংরক্ষণ করুন</button>
    </div>
</form>
@endsection

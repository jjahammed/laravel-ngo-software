@extends('ngo.layouts.app')
@section('page-title', 'লাইভ ম্যাপ ট্র্যাকিং')
@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
#liveMap { width:100%; height:600px; border-radius:10px; }
.map-legend { display:flex; gap:16px; flex-wrap:wrap; font-size:12px; }
.map-legend span { display:inline-flex; align-items:center; gap:6px; }
.dot { width:12px; height:12px; border-radius:50%; display:inline-block; }
.gm-info { font-size:13px; max-width:220px; }
.gm-info img { width:100%; border-radius:6px; margin-top:6px; }
</style>
@endpush
@section('content')
<div class="page-header">
    <div>
        <div class="page-title"><i class="fa fa-map-marked-alt" style="color:var(--primary)"></i> লাইভ ম্যাপ ট্র্যাকিং</div>
        <div class="page-subtitle">কর্মচারীদের বর্তমান অবস্থান ম্যাপে দেখুন — <span id="liveClock"></span></div>
    </div>
    <a href="{{ route('ngo.hr.location.index') }}" class="btn btn-outline"><i class="fa fa-list"></i> রেকর্ড তালিকা</a>
</div>

@if(empty($settings->google_map_api_key))
<div class="alert alert-warning">
    <i class="fa fa-info-circle"></i>
    Google Map API key সেট করা নেই — আপাতত OpenStreetMap দেখানো হচ্ছে। Google ম্যাপ চালু করতে
    <a href="{{ route('ngo.settings.index') }}" style="font-weight:700;">সেটিংসে API key</a> যোগ করুন।
</div>
@endif

<div class="card" style="margin-bottom:16px;">
    <div class="card-body" style="padding:14px 20px;">
        <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:160px;">
                <label class="form-label">কর্মচারী</label>
                <select id="f_employee" class="form-control">
                    <option value="">সব কর্মচারী</option>
                    @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->employee_id }} — {{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select id="f_branch" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}">{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">তারিখ</label>
                <input type="date" id="f_date" class="form-control" value="{{ today()->format('Y-m-d') }}">
            </div>
            <div class="form-group" style="margin:0;">
                <label class="form-label" style="display:block;">&nbsp;</label>
                <label style="display:inline-flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;">
                    <input type="checkbox" id="f_active"> শুধু সক্রিয়
                </label>
            </div>
            <button class="btn btn-primary" id="refreshBtn" style="margin:0"><i class="fa fa-sync"></i> রিফ্রেশ</button>
            <label style="display:inline-flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;margin-left:8px;">
                <input type="checkbox" id="autoRefresh" checked> অটো রিফ্রেশ (১৫সে.)
            </label>
            <div style="margin-left:auto;" class="map-legend">
                <span><span class="dot" style="background:#188038"></span> সক্রিয়</span>
                <span><span class="dot" style="background:#c5221f"></span> নিষ্ক্রিয়</span>
                <span id="pointCount" style="font-weight:700;color:var(--primary)"></span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div id="liveMap"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const MAP_DATA_URL = "{{ route('ngo.hr.location.map_data') }}";
const GMAP_KEY = "{{ $settings->google_map_api_key }}";
const DEFAULT_CENTER = { lat: 23.8103, lng: 90.4125 }; // Dhaka
let map, markers = [], infoWindow, useGoogle = !!GMAP_KEY;
let leafletMarkers = [];

function filters() {
    const p = new URLSearchParams();
    if (document.getElementById('f_employee').value) p.set('employee_id', document.getElementById('f_employee').value);
    if (document.getElementById('f_branch').value) p.set('branch_id', document.getElementById('f_branch').value);
    if (document.getElementById('f_date').value) p.set('date', document.getElementById('f_date').value);
    if (document.getElementById('f_active').checked) p.set('active_only', '1');
    return p.toString();
}

function tickClock() {
    document.getElementById('liveClock').textContent = new Date().toLocaleTimeString('bn-BD');
}
setInterval(tickClock, 1000); tickClock();

/* ---------------- GOOGLE MAPS ---------------- */
function initGoogle() {
    map = new google.maps.Map(document.getElementById('liveMap'), {
        center: DEFAULT_CENTER, zoom: 12, mapTypeControl: true, streetViewControl: false,
    });
    infoWindow = new google.maps.InfoWindow();
    loadPoints();
}

function renderGoogle(points) {
    markers.forEach(m => m.setMap(null)); markers = [];
    const bounds = new google.maps.LatLngBounds();
    points.forEach(pt => {
        const color = pt.status === 'active' ? '#188038' : '#c5221f';
        const marker = new google.maps.Marker({
            position: { lat: pt.lat, lng: pt.lng }, map,
            title: pt.employee,
            icon: {
                path: google.maps.SymbolPath.CIRCLE, scale: 9,
                fillColor: color, fillOpacity: 1, strokeColor: '#fff', strokeWeight: 2,
            },
        });
        marker.addListener('click', () => { infoWindow.setContent(infoHtml(pt)); infoWindow.open(map, marker); });
        markers.push(marker);
        bounds.extend(marker.getPosition());
    });
    if (points.length) map.fitBounds(bounds);
    if (points.length === 1) map.setZoom(15);
}

/* ---------------- LEAFLET FALLBACK ---------------- */
function initLeaflet() {
    map = L.map('liveMap').setView([DEFAULT_CENTER.lat, DEFAULT_CENTER.lng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap', maxZoom: 19,
    }).addTo(map);
    loadPoints();
}

function renderLeaflet(points) {
    leafletMarkers.forEach(m => map.removeLayer(m)); leafletMarkers = [];
    const latlngs = [];
    points.forEach(pt => {
        const color = pt.status === 'active' ? '#188038' : '#c5221f';
        const marker = L.circleMarker([pt.lat, pt.lng], {
            radius: 9, fillColor: color, color: '#fff', weight: 2, fillOpacity: 1,
        }).addTo(map);
        marker.bindPopup(infoHtml(pt));
        leafletMarkers.push(marker);
        latlngs.push([pt.lat, pt.lng]);
    });
    if (latlngs.length) map.fitBounds(latlngs, { padding: [40, 40], maxZoom: 15 });
}

function infoHtml(pt) {
    return `<div class="gm-info">
        <strong>${pt.employee}</strong> <small>(${pt.employee_code})</small><br>
        <span style="color:#666">${pt.branch}</span><br>
        ${pt.address ? '<div style="margin:4px 0">'+pt.address+'</div>' : ''}
        চেক-ইন: ${pt.check_in || '—'} | চেক-আউট: ${pt.check_out || '—'}<br>
        ব্যাটারি: ${pt.battery ?? '—'}% | স্ট্যাটাস: ${pt.status === 'active' ? 'সক্রিয়' : 'নিষ্ক্রিয়'}<br>
        <small style="color:#999">আপডেট: ${pt.updated || ''}</small>
        ${pt.selfie ? '<img src="'+pt.selfie+'">' : ''}
        <div style="margin-top:6px"><a href="${pt.url}" style="color:#1a5f7a;font-weight:700">বিস্তারিত →</a></div>
    </div>`;
}

function loadPoints() {
    fetch(MAP_DATA_URL + '?' + filters())
        .then(r => r.json())
        .then(d => {
            document.getElementById('pointCount').textContent = d.points.length + ' টি অবস্থান';
            if (useGoogle) renderGoogle(d.points); else renderLeaflet(d.points);
        })
        .catch(e => console.error(e));
}

document.getElementById('refreshBtn').addEventListener('click', loadPoints);
['f_employee','f_branch','f_date','f_active'].forEach(id =>
    document.getElementById(id).addEventListener('change', loadPoints));

let autoTimer = setInterval(() => { if (document.getElementById('autoRefresh').checked) loadPoints(); }, 15000);

if (useGoogle) {
    window.initGoogle = initGoogle;
    const s = document.createElement('script');
    s.src = 'https://maps.googleapis.com/maps/api/js?key=' + GMAP_KEY + '&callback=initGoogle';
    s.async = true; s.defer = true;
    document.head.appendChild(s);
} else {
    const s = document.createElement('script');
    s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    s.onload = initLeaflet;
    document.head.appendChild(s);
}
</script>
@endpush

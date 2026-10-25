@extends('staff.layouts.app')
@section('title', 'হাজিরা')
@section('page-title', 'হাজিরা')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">আমার হাজিরা</div>
        <div class="page-subtitle">মাসভিত্তিক উপস্থিতির রেকর্ড</div>
    </div>
    <div style="display:flex;gap:10px;">
        @if($todayTracking)
            <form action="{{ route('staff.checkout', $todayTracking) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger"><i class="fa fa-sign-out-alt"></i> চেক-আউট</button>
            </form>
        @endif
        <a href="{{ route('staff.checkin') }}" class="btn btn-primary"><i class="fa fa-camera"></i> লাইভ চেক-ইন</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-check"></i></div>
        <div>
            <div class="stat-value">{{ $monthStats['present'] ?? 0 }}</div>
            <div class="stat-label">উপস্থিত</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ $monthStats['late'] ?? 0 }}</div>
            <div class="stat-label">দেরি</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-times"></i></div>
        <div>
            <div class="stat-value">{{ $monthStats['absent'] ?? 0 }}</div>
            <div class="stat-label">অনুপস্থিত</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info" style="background:#e8f0fe;color:#1a73e8;"><i class="fa fa-plane"></i></div>
        <div>
            <div class="stat-value">{{ $monthStats['leave'] ?? 0 }}</div>
            <div class="stat-label">ছুটি</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-clipboard-check"></i> হাজিরা রেকর্ড</span>
        <form method="GET" style="display:flex;gap:8px;align-items:center;">
            <input type="month" name="month" value="{{ $month }}" class="form-control" style="width:auto;" onchange="this.form.submit()">
        </form>
    </div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>ধরন</th>
                    <th>চেক-ইন</th>
                    <th>চেক-আউট</th>
                    <th>কর্মঘণ্টা</th>
                    <th>যাচাই</th>
                    <th>স্ট্যাটাস</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $att)
                <tr>
                    <td>{{ $att->attendance_date?->format('d M Y (D)') }}</td>
                    <td>{{ \App\Models\Ngo\Attendance::TYPE_LABELS[$att->attendance_type] ?? '—' }}</td>
                    <td>{{ $att->check_in ? substr($att->check_in, 0, 5) : '—' }}</td>
                    <td>{{ $att->check_out ? substr($att->check_out, 0, 5) : '—' }}</td>
                    <td>{{ $att->working_hours ? $att->working_hours . ' ঘ.' : '—' }}</td>
                    <td>@if($att->gps_verification)<span class="badge badge-success"><i class="fa fa-map-marker-alt"></i> GPS</span>@else <span class="badge badge-secondary">—</span>@endif</td>
                    <td>
                        @php $as = ['present'=>'success','late'=>'warning','absent'=>'danger','leave'=>'info','half_day'=>'warning','holiday'=>'secondary','weekend'=>'secondary'][$att->status] ?? 'secondary'; @endphp
                        <span class="badge badge-{{ $as }}">{{ \App\Models\Ngo\Attendance::STATUS_LABELS[$att->status] ?? $att->status }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:var(--text-light);padding:24px;">এই মাসে কোনো হাজিরা রেকর্ড নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
    <div class="card-footer">{{ $records->links() }}</div>
    @endif
</div>

@endsection

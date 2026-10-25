@extends('ngo.layouts.app')
@section('page-title', 'GPS ট্র্যাকিং')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">GPS লোকেশন ট্র্যাকিং</div>
        <div class="page-subtitle">মোট {{ $trackings->total() }} টি রেকর্ড</div>
    </div>
    <div>
        <a href="{{ route('ngo.hr.location.map') }}" class="btn btn-info" style="margin-right:8px;"><i class="fa fa-map-marked-alt"></i> লাইভ ম্যাপ</a>
        <a href="{{ route('ngo.hr.location.checkin_page') }}" class="btn btn-success" style="margin-right:8px;"><i class="fa fa-camera"></i> লাইভ চেক-ইন</a>
        <a href="{{ route('ngo.hr.location.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন রেকর্ড</a>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:160px;">
                <label class="form-label">কর্মচারী</label>
                <select name="employee_id" class="form-control">
                    <option value="">সব কর্মচারী</option>
                    @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->employee_id }} — {{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">শুরু</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">শেষ</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.hr.location.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>কোড</th>
                        <th>কর্মচারী</th>
                        <th>শাখা</th>
                        <th>তারিখ</th>
                        <th>চেক-ইন</th>
                        <th>চেক-আউট</th>
                        <th>ট্র্যাকিং</th>
                        <th>যাচাই</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($trackings as $t)
                <tr>
                    <td><code>{{ $t->location_code }}</code></td>
                    <td>
                        <strong>{{ $t->employee->name ?? '—' }}</strong><br>
                        <small style="color:var(--text-light)">{{ $t->employee->employee_id ?? '' }}</small>
                    </td>
                    <td>{{ $t->branch->name ?? '—' }}</td>
                    <td>{{ $t->tracking_date?->format('d/m/Y') }}</td>
                    <td>{{ $t->check_in_time ? substr($t->check_in_time, 0, 5) : '—' }}</td>
                    <td>{{ $t->check_out_time ? substr($t->check_out_time, 0, 5) : '—' }}</td>
                    <td>
                        @php $trackColors = ['active'=>'success','inactive'=>'secondary']; @endphp
                        <span class="badge badge-{{ $trackColors[$t->live_tracking_status] ?? 'secondary' }}">{{ \App\Models\Ngo\EmployeeLocationTracking::TRACKING_LABELS[$t->live_tracking_status] ?? $t->live_tracking_status }}</span>
                    </td>
                    <td>
                        @php $verifyColors = ['verified'=>'success','unverified'=>'warning']; @endphp
                        <span class="badge badge-{{ $verifyColors[$t->location_verification_status] ?? 'secondary' }}">{{ \App\Models\Ngo\EmployeeLocationTracking::VERIFY_LABELS[$t->location_verification_status] ?? ($t->location_verification_status ?? '—') }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.hr.location.show', $t) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-light)">কোনো ট্র্যাকিং রেকর্ড নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($trackings->hasPages())
    <div class="card-footer">{{ $trackings->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'উপস্থিতি তালিকা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">উপস্থিতি রেকর্ড তালিকা</div>
        <div class="page-subtitle">মোট {{ $records->total() }} টি রেকর্ড</div>
    </div>
    <a href="{{ route('ngo.hr.attendance') }}" class="btn btn-primary"><i class="fa fa-edit"></i> দৈনিক মার্কিং</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:160px;">
                <label class="form-label">কর্মচারী</label>
                <select name="employee_id" class="form-control">
                    <option value="">সব</option>
                    @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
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
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\Attendance::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">ধরন</label>
                <select name="attendance_type" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\Attendance::TYPE_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('attendance_type') === $k ? 'selected' : '' }}>{{ $l }}</option>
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
            <a href="{{ route('ngo.hr.attendance.list') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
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
                        <th>তারিখ</th>
                        <th>ধরন</th>
                        <th>স্ট্যাটাস</th>
                        <th>ইন</th>
                        <th>আউট</th>
                        <th>দেরি (মিনিট)</th>
                        <th>কাজের ঘণ্টা</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($records as $rec)
                <tr>
                    <td><code>{{ $rec->attendance_code }}</code></td>
                    <td>
                        <strong>{{ $rec->employee->name ?? '—' }}</strong><br>
                        <small style="color:var(--text-light)">{{ $rec->employee->branch->name ?? '' }}</small>
                    </td>
                    <td>{{ $rec->attendance_date?->format('d/m/Y') }}</td>
                    <td>{{ \App\Models\Ngo\Attendance::TYPE_LABELS[$rec->attendance_type] ?? $rec->attendance_type }}</td>
                    <td>
                        @php $stColors = ['present'=>'success','absent'=>'danger','late'=>'warning','leave'=>'info','half_day'=>'warning','holiday'=>'secondary','weekend'=>'secondary']; @endphp
                        <span class="badge badge-{{ $stColors[$rec->status] ?? 'secondary' }}">{{ \App\Models\Ngo\Attendance::STATUS_LABELS[$rec->status] ?? $rec->status }}</span>
                    </td>
                    <td>{{ $rec->check_in ? substr($rec->check_in, 0, 5) : '—' }}</td>
                    <td>{{ $rec->check_out ? substr($rec->check_out, 0, 5) : '—' }}</td>
                    <td>{{ $rec->late_minutes ?? 0 }}</td>
                    <td>{{ $rec->working_hours ?? 0 }}</td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-light)">কোনো রেকর্ড নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($records->hasPages())
    <div class="card-footer">{{ $records->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

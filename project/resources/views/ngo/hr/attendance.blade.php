@extends('ngo.layouts.app')
@section('page-title', 'উপস্থিতি')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">দৈনিক উপস্থিতি</div>
        <div class="page-subtitle">তারিখ: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</div>
    </div>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">তারিখ</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}">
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
            <button type="submit" class="btn btn-primary" style="margin:0">লোড করুন</button>
        </form>
    </div>
</div>

<form action="{{ route('ngo.hr.attendance.save') }}" method="POST">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">
    <div class="card">
        <div class="card-header"><span class="card-title">কর্মচারী উপস্থিতি মার্কিং</span></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead>
                        <tr>
                            <th>আইডি</th>
                            <th>নাম</th>
                            <th>পদবি</th>
                            <th>ধরন</th>
                            <th>উপস্থিতি</th>
                            <th>ইন</th>
                            <th>আউট</th>
                            <th>দেরি (মিনিট)</th>
                            <th>কাজের ঘণ্টা</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($employees as $idx => $emp)
                    @php $att = $emp->attendance->first(); @endphp
                    <tr>
                        <td><code>{{ $emp->employee_id }}</code></td>
                        <td><strong>{{ $emp->name }}</strong></td>
                        <td>{{ $emp->designation }}</td>
                        <td>
                            <input type="hidden" name="attendance[{{ $idx }}][employee_id]" value="{{ $emp->id }}">
                            <select name="attendance[{{ $idx }}][attendance_type]" class="form-control" style="min-width:110px">
                                @foreach(\App\Models\Ngo\Attendance::TYPE_LABELS as $v => $l)
                                <option value="{{ $v }}" {{ ($att->attendance_type ?? 'office') === $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="attendance[{{ $idx }}][status]" class="form-control" style="min-width:120px">
                                @foreach(\App\Models\Ngo\Attendance::STATUS_LABELS as $v => $l)
                                <option value="{{ $v }}" {{ ($att->status ?? 'present') === $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="time" name="attendance[{{ $idx }}][check_in]" class="form-control"
                                value="{{ $att->check_in ? substr($att->check_in, 0, 5) : '' }}" style="min-width:100px">
                        </td>
                        <td>
                            <input type="time" name="attendance[{{ $idx }}][check_out]" class="form-control"
                                value="{{ $att->check_out ? substr($att->check_out, 0, 5) : '' }}" style="min-width:100px">
                        </td>
                        <td>
                            <input type="number" name="attendance[{{ $idx }}][late_minutes]" class="form-control" min="0"
                                value="{{ $att->late_minutes ?? 0 }}" style="min-width:70px" readonly title="সংরক্ষণের সময় স্বয়ংক্রিয় গণনা">
                        </td>
                        <td>
                            <input type="number" step="0.01" name="attendance[{{ $idx }}][working_hours]" class="form-control" min="0"
                                value="{{ $att->working_hours ?? 0 }}" style="min-width:70px" readonly title="সংরক্ষণের সময় স্বয়ংক্রিয় গণনা">
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-light)">কোনো সক্রিয় কর্মচারী নেই</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($employees->count())
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> উপস্থিতি সংরক্ষণ করুন</button>
        </div>
        @endif
    </div>
</form>
@endsection

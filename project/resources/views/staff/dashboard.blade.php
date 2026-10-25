@extends('staff.layouts.app')
@section('title', 'ড্যাশবোর্ড')
@section('page-title', 'ড্যাশবোর্ড')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">স্বাগতম, {{ $employee->name }}</div>
        <div class="page-subtitle">
            {{ $employee->employee_id }} • {{ $employee->designation ?? 'কর্মচারী' }}
            @if($employee->branch) • {{ $employee->branch->name }} @endif
        </div>
    </div>
    <a href="{{ route('staff.checkin') }}" class="btn btn-primary"><i class="fa fa-camera"></i> লাইভ চেক-ইন</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-calendar-check"></i></div>
        <div>
            <div class="stat-value">{{ $presentDays }}</div>
            <div class="stat-label">এই মাসে উপস্থিত দিন</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-tasks"></i></div>
        <div>
            <div class="stat-value">{{ $totalTasks }}</div>
            <div class="stat-label">মোট টাস্ক</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-hourglass-half"></i></div>
        <div>
            <div class="stat-value">{{ $pendingTasks }}</div>
            <div class="stat-label">অপেক্ষমাণ টাস্ক</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-plane-departure"></i></div>
        <div>
            <div class="stat-value">{{ $pendingLeaves }}</div>
            <div class="stat-label">অপেক্ষমাণ ছুটি</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-percent"></i></div>
        <div>
            <div class="stat-value">{{ $attendancePercent }}%</div>
            <div class="stat-label">এই মাসের হাজিরা</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-check-double"></i></div>
        <div>
            <div class="stat-value">{{ $completedTasks }}</div>
            <div class="stat-label">সম্পন্ন টাস্ক</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa fa-tasks"></i> সাম্প্রতিক টাস্ক</span>
            <a href="{{ route('staff.tasks') }}" class="btn btn-outline btn-sm">সব দেখুন</a>
        </div>
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr><th>টাস্ক</th><th>অগ্রাধিকার</th><th>স্ট্যাটাস</th></tr>
                </thead>
                <tbody>
                    @forelse($recentTasks as $task)
                    <tr>
                        <td>
                            <a href="{{ route('staff.tasks.show', $task) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">{{ $task->title }}</a>
                            <div style="font-size:11px;color:var(--text-light);">{{ $task->task_number }}</div>
                        </td>
                        <td>
                            @php $pr = ['low'=>'secondary','medium'=>'info','high'=>'warning','urgent'=>'danger'][$task->task_priority] ?? 'secondary'; @endphp
                            <span class="badge badge-{{ $pr }}">{{ \App\Models\Ngo\EmployeeTask::PRIORITY_LABELS[$task->task_priority] ?? $task->task_priority }}</span>
                        </td>
                        <td>
                            @php $st = ['pending'=>'secondary','in_progress'=>'info','completed'=>'success','cancelled'=>'danger'][$task->task_status] ?? 'secondary'; @endphp
                            <span class="badge badge-{{ $st }}">{{ \App\Models\Ngo\EmployeeTask::STATUS_LABELS[$task->task_status] ?? $task->task_status }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:var(--text-light);padding:24px;">কোনো টাস্ক নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa fa-clipboard-check"></i> সাম্প্রতিক হাজিরা</span>
            <a href="{{ route('staff.attendance') }}" class="btn btn-outline btn-sm">সব দেখুন</a>
        </div>
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr><th>তারিখ</th><th>চেক-ইন</th><th>স্ট্যাটাস</th></tr>
                </thead>
                <tbody>
                    @forelse($recentAttendance as $att)
                    <tr>
                        <td>{{ $att->attendance_date?->format('d M Y') }}</td>
                        <td>{{ $att->check_in ? substr($att->check_in, 0, 5) : '—' }}</td>
                        <td>
                            @php $as = ['present'=>'success','late'=>'warning','absent'=>'danger','leave'=>'info','half_day'=>'warning','holiday'=>'secondary','weekend'=>'secondary'][$att->status] ?? 'secondary'; @endphp
                            <span class="badge badge-{{ $as }}">{{ \App\Models\Ngo\Attendance::STATUS_LABELS[$att->status] ?? $att->status }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;color:var(--text-light);padding:24px;">কোনো হাজিরা রেকর্ড নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

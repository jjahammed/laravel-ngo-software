@extends('staff.layouts.app')
@section('title', 'আমার টাস্ক')
@section('page-title', 'আমার টাস্ক')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">আমার টাস্ক</div>
        <div class="page-subtitle">আপনাকে বরাদ্দকৃত কাজসমূহ</div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-hourglass-start"></i></div>
        <div><div class="stat-value">{{ $counts['pending'] ?? 0 }}</div><div class="stat-label">অপেক্ষমাণ</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-spinner"></i></div>
        <div><div class="stat-value">{{ $counts['in_progress'] ?? 0 }}</div><div class="stat-label">চলমান</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-check-double"></i></div>
        <div><div class="stat-value">{{ $counts['completed'] ?? 0 }}</div><div class="stat-label">সম্পন্ন</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-ban"></i></div>
        <div><div class="stat-value">{{ $counts['cancelled'] ?? 0 }}</div><div class="stat-label">বাতিল</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-tasks"></i> টাস্ক তালিকা</span>
        <form method="GET" style="display:flex;gap:8px;">
            <select name="status" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">সব স্ট্যাটাস</option>
                @foreach(\App\Models\Ngo\EmployeeTask::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="priority" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">সব অগ্রাধিকার</option>
                @foreach(\App\Models\Ngo\EmployeeTask::PRIORITY_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ request('priority') === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>টাস্ক নং</th>
                    <th>শিরোনাম</th>
                    <th>অগ্রাধিকার</th>
                    <th>শুরু</th>
                    <th>শেষ</th>
                    <th>স্ট্যাটাস</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->task_number }}</td>
                    <td><strong>{{ $task->title }}</strong></td>
                    <td>
                        @php $pr = ['low'=>'secondary','medium'=>'info','high'=>'warning','urgent'=>'danger'][$task->task_priority] ?? 'secondary'; @endphp
                        <span class="badge badge-{{ $pr }}">{{ \App\Models\Ngo\EmployeeTask::PRIORITY_LABELS[$task->task_priority] ?? $task->task_priority }}</span>
                    </td>
                    <td>{{ $task->task_start_date?->format('d M Y') ?? '—' }}</td>
                    <td>{{ $task->task_end_date?->format('d M Y') ?? '—' }}</td>
                    <td>
                        @php $st = ['pending'=>'secondary','in_progress'=>'info','completed'=>'success','cancelled'=>'danger'][$task->task_status] ?? 'secondary'; @endphp
                        <span class="badge badge-{{ $st }}">{{ \App\Models\Ngo\EmployeeTask::STATUS_LABELS[$task->task_status] ?? $task->task_status }}</span>
                    </td>
                    <td><a href="{{ route('staff.tasks.show', $task) }}" class="btn btn-outline btn-sm"><i class="fa fa-eye"></i> বিস্তারিত</a></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;color:var(--text-light);padding:24px;">কোনো টাস্ক পাওয়া যায়নি</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tasks->hasPages())
    <div class="card-footer">{{ $tasks->links() }}</div>
    @endif
</div>

@endsection

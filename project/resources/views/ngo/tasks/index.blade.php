@extends('ngo.layouts.app')
@section('page-title', 'কর্মচারী টাস্ক')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">কর্মচারী টাস্ক ব্যবস্থাপনা</div>
        <div class="page-subtitle">মোট {{ $tasks->total() }} টি টাস্ক</div>
    </div>
    <a href="{{ route('ngo.tasks.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন টাস্ক</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">অনুসন্ধান</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="টাস্ক নং / শিরোনাম">
            </div>
            <div class="form-group" style="margin:0;min-width:160px;">
                <label class="form-label">কর্মচারী</label>
                <select name="employee_id" class="form-control">
                    <option value="">সব</option>
                    @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="task_status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\EmployeeTask::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('task_status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">অগ্রাধিকার</label>
                <select name="task_priority" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\EmployeeTask::PRIORITY_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('task_priority') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.tasks.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>টাস্ক নং</th>
                        <th>শিরোনাম</th>
                        <th>কর্মচারী</th>
                        <th>অগ্রাধিকার</th>
                        <th>শুরু</th>
                        <th>শেষ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td><code>{{ $task->task_number }}</code></td>
                    <td><strong>{{ Str::limit($task->title, 40) }}</strong></td>
                    <td>{{ $task->employee->name ?? '—' }}</td>
                    <td>
                        @php $priColors = ['low'=>'secondary','medium'=>'info','high'=>'warning','urgent'=>'danger']; @endphp
                        <span class="badge badge-{{ $priColors[$task->task_priority] ?? 'secondary' }}">{{ \App\Models\Ngo\EmployeeTask::PRIORITY_LABELS[$task->task_priority] ?? $task->task_priority }}</span>
                    </td>
                    <td>{{ $task->task_start_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $task->task_end_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        @php $stColors = ['pending'=>'warning','in_progress'=>'info','completed'=>'success','cancelled'=>'danger']; @endphp
                        <span class="badge badge-{{ $stColors[$task->task_status] ?? 'secondary' }}">{{ \App\Models\Ngo\EmployeeTask::STATUS_LABELS[$task->task_status] ?? $task->task_status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.tasks.show', $task) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-light)">কোনো টাস্ক নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tasks->hasPages())
    <div class="card-footer">{{ $tasks->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

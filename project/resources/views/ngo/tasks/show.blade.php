@extends('ngo.layouts.app')
@section('page-title', 'টাস্ক বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $task->title }}</div>
        <div class="page-subtitle">টাস্ক: <code>{{ $task->task_number }}</code></div>
    </div>
    <a href="{{ route('ngo.tasks.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">টাস্কের বিবরণ</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                @php $fields = [
                    'কর্মচারী' => ($task->employee->employee_id ?? '') . ' — ' . ($task->employee->name ?? '—'),
                    'অগ্রাধিকার' => \App\Models\Ngo\EmployeeTask::PRIORITY_LABELS[$task->task_priority] ?? $task->task_priority,
                    'শুরু' => $task->task_start_date?->format('d/m/Y'),
                    'শেষ' => $task->task_end_date?->format('d/m/Y'),
                    'সম্পন্ন' => $task->completion_date?->format('d/m/Y'),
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
            @php $stColors = ['pending'=>'warning','in_progress'=>'info','completed'=>'success','cancelled'=>'danger']; @endphp
            <span class="badge badge-{{ $stColors[$task->task_status] ?? 'secondary' }}">{{ \App\Models\Ngo\EmployeeTask::STATUS_LABELS[$task->task_status] ?? $task->task_status }}</span>
            @if($task->description)
            <div style="margin-top:16px;background:var(--bg);padding:14px;border-radius:8px;font-size:14px;line-height:1.6;">{{ $task->description }}</div>
            @endif
            @if($task->remarks)
            <div style="margin-top:12px;font-size:13px;color:var(--text-light);"><strong>মন্তব্য:</strong> {{ $task->remarks }}</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">স্ট্যাটাস আপডেট</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.tasks.status', $task) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="task_status" class="form-control" required>
                        @foreach(\App\Models\Ngo\EmployeeTask::STATUS_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ $task->task_status === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">সম্পন্নের তারিখ</label>
                    <input type="date" name="completion_date" class="form-control" value="{{ $task->completion_date?->format('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ $task->remarks }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-sync"></i> আপডেট করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

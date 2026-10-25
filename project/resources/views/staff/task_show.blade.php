@extends('staff.layouts.app')
@section('title', 'টাস্ক বিবরণ')
@section('page-title', 'টাস্ক বিবরণ')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">{{ $task->title }}</div>
        <div class="page-subtitle">{{ $task->task_number }}</div>
    </div>
    <a href="{{ route('staff.tasks') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> টাস্ক তালিকা</a>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;align-items:start;">
    <div class="card">
        <div class="card-header"><span class="card-title">বিস্তারিত</span></div>
        <div class="card-body">
            <table class="ngo-table">
                <tbody>
                    <tr><th style="width:35%;">অগ্রাধিকার</th>
                        <td>
                            @php $pr = ['low'=>'secondary','medium'=>'info','high'=>'warning','urgent'=>'danger'][$task->task_priority] ?? 'secondary'; @endphp
                            <span class="badge badge-{{ $pr }}">{{ \App\Models\Ngo\EmployeeTask::PRIORITY_LABELS[$task->task_priority] ?? $task->task_priority }}</span>
                        </td>
                    </tr>
                    <tr><th>স্ট্যাটাস</th>
                        <td>
                            @php $st = ['pending'=>'secondary','in_progress'=>'info','completed'=>'success','cancelled'=>'danger'][$task->task_status] ?? 'secondary'; @endphp
                            <span class="badge badge-{{ $st }}">{{ \App\Models\Ngo\EmployeeTask::STATUS_LABELS[$task->task_status] ?? $task->task_status }}</span>
                        </td>
                    </tr>
                    <tr><th>শুরুর তারিখ</th><td>{{ $task->task_start_date?->format('d M Y') ?? '—' }}</td></tr>
                    <tr><th>শেষ তারিখ</th><td>{{ $task->task_end_date?->format('d M Y') ?? '—' }}</td></tr>
                    <tr><th>সম্পন্নের তারিখ</th><td>{{ $task->completion_date?->format('d M Y') ?? '—' }}</td></tr>
                </tbody>
            </table>

            <div style="margin-top:18px;">
                <div class="form-label">বিবরণ</div>
                <div style="background:var(--bg);padding:14px;border-radius:8px;font-size:13.5px;line-height:1.7;white-space:pre-line;">{{ $task->description ?: 'কোনো বিবরণ নেই' }}</div>
            </div>

            @if($task->remarks)
            <div style="margin-top:14px;">
                <div class="form-label">মন্তব্য</div>
                <div style="background:var(--bg);padding:14px;border-radius:8px;font-size:13.5px;line-height:1.7;white-space:pre-line;">{{ $task->remarks }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">স্ট্যাটাস আপডেট</span></div>
        <div class="card-body">
            <form action="{{ route('staff.tasks.status', $task) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস <span style="color:red">*</span></label>
                    <select name="task_status" class="form-control" required>
                        @foreach(\App\Models\Ngo\EmployeeTask::STATUS_LABELS as $key => $label)
                            <option value="{{ $key }}" {{ $task->task_status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="3">{{ $task->remarks }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fa fa-save"></i> আপডেট করুন</button>
            </form>
        </div>
    </div>
</div>

@endsection

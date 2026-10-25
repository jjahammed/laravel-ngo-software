@extends('ngo.layouts.app')
@section('page-title', 'নতুন টাস্ক')
@section('content')
<div class="page-header">
    <div><div class="page-title">কর্মচারীকে টাস্ক অ্যাসাইন করুন</div></div>
    <a href="{{ route('ngo.tasks.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ route('ngo.tasks.store') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header"><span class="card-title">টাস্কের তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">কর্মচারী <span style="color:red">*</span></label>
                    <select name="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ old('employee_id', $task->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->employee_id }} — {{ $emp->name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">অগ্রাধিকার <span style="color:red">*</span></label>
                    <select name="task_priority" class="form-control" required>
                        @foreach(\App\Models\Ngo\EmployeeTask::PRIORITY_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('task_priority', $task->task_priority ?? 'medium') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">শিরোনাম <span style="color:red">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $task->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শুরুর তারিখ</label>
                    <input type="date" name="task_start_date" class="form-control" value="{{ old('task_start_date', $task->task_start_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">শেষ তারিখ</label>
                    <input type="date" name="task_end_date" class="form-control" value="{{ old('task_end_date', $task->task_end_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">বিবরণ</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $task->description) }}</textarea>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $task->remarks) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-tasks"></i> টাস্ক অ্যাসাইন করুন</button>
        </div>
    </div>
</form>
@endsection

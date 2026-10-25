@extends('staff.layouts.app')
@section('title', 'ছুটির আবেদন')
@section('page-title', 'ছুটির আবেদন')
@section('content')

<div class="page-header">
    <div>
        <div class="page-title">ছুটির আবেদন</div>
        <div class="page-subtitle">নতুন আবেদন করুন ও অবস্থা দেখুন</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:360px 1fr;gap:20px;align-items:start;">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa fa-plus-circle"></i> নতুন আবেদন</span></div>
        <div class="card-body">
            <form action="{{ route('staff.leaves.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">ছুটির ধরন <span style="color:red">*</span></label>
                    <select name="leave_type" class="form-control @error('leave_type') is-invalid @enderror" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach(\App\Models\Ngo\LeaveRequest::TYPE_LABELS as $key => $label)
                            <option value="{{ $key }}" {{ old('leave_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('leave_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শুরুর তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="from_date" class="form-control @error('from_date') is-invalid @enderror" value="{{ old('from_date') }}" required>
                    @error('from_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শেষ তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="to_date" class="form-control @error('to_date') is-invalid @enderror" value="{{ old('to_date') }}" required>
                    @error('to_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">কারণ <span style="color:red">*</span></label>
                    <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" rows="4" required>{{ old('reason') }}</textarea>
                    @error('reason')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;"><i class="fa fa-paper-plane"></i> আবেদন জমা দিন</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa fa-list"></i> আমার আবেদনসমূহ</span></div>
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>আবেদন নং</th>
                        <th>ধরন</th>
                        <th>থেকে</th>
                        <th>পর্যন্ত</th>
                        <th>দিন</th>
                        <th>স্ট্যাটাস</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                    <tr>
                        <td>{{ $leave->application_number }}</td>
                        <td>{{ \App\Models\Ngo\LeaveRequest::TYPE_LABELS[$leave->leave_type] ?? $leave->leave_type }}</td>
                        <td>{{ $leave->from_date?->format('d M Y') }}</td>
                        <td>{{ $leave->to_date?->format('d M Y') }}</td>
                        <td>{{ $leave->total_days }}</td>
                        <td>
                            @php $ls = ['pending'=>'warning','approved'=>'success','rejected'=>'danger','cancelled'=>'secondary'][$leave->status] ?? 'secondary'; @endphp
                            <span class="badge badge-{{ $ls }}">{{ \App\Models\Ngo\LeaveRequest::STATUS_LABELS[$leave->status] ?? $leave->status }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--text-light);padding:24px;">কোনো ছুটির আবেদন নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leaves->hasPages())
        <div class="card-footer">{{ $leaves->links() }}</div>
        @endif
    </div>
</div>

@endsection

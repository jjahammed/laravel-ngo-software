@extends('ngo.layouts.app')
@section('page-title', 'ছুটির আবেদন')
@section('content')
<div class="page-header">
    <div><div class="page-title">ছুটির আবেদন তালিকা</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">আবেদন তালিকা</span></div>
        <div class="card-body" style="padding:0;">
            <div class="card" style="margin:0;border:none;box-shadow:none;">
                <div class="card-body" style="padding:14px 20px;border-bottom:1px solid var(--border);">
                    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;">
                        <div class="form-group" style="margin:0;min-width:120px;">
                            <label class="form-label">স্ট্যাটাস</label>
                            <select name="status" class="form-control">
                                <option value="">সব</option>
                                @foreach(\App\Models\Ngo\LeaveRequest::STATUS_LABELS as $v => $l)
                                <option value="{{ $v }}" {{ request('status') === $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" style="margin:0">ফিল্টার</button>
                    </form>
                </div>
            </div>
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead>
                        <tr>
                            <th>কর্মচারী</th>
                            <th>ধরন</th>
                            <th>তারিখ</th>
                            <th>দিন</th>
                            <th>স্ট্যাটাস</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($leaves as $leave)
                    <tr>
                        <td>{{ $leave->employee->name ?? '—' }}</td>
                        <td>{{ $leave->leave_type }}</td>
                        <td>{{ $leave->from_date?->format('d/m') }} — {{ $leave->to_date?->format('d/m/Y') }}</td>
                        <td>{{ $leave->total_days }}</td>
                        <td>
                            @php $colors = ['pending'=>'warning','approved'=>'success','rejected'=>'danger']; @endphp
                            <span class="badge badge-{{ $colors[$leave->status] ?? 'secondary' }}">{{ $leave->status }}</span>
                        </td>
                        <td>
                            @if($leave->status === 'pending')
                            <form action="{{ route('ngo.hr.leave.approve', $leave) }}" method="POST" style="display:inline">@csrf
                                <button class="btn btn-success btn-sm" title="অনুমোদন"><i class="fa fa-check"></i></button>
                            </form>
                            <form action="{{ route('ngo.hr.leave.reject', $leave) }}" method="POST" style="display:inline">@csrf
                                <button class="btn btn-danger btn-sm" title="প্রত্যাখ্যান"><i class="fa fa-times"></i></button>
                            </form>
                            @endif
                            <a href="{{ route('ngo.hr.leave.show', $leave) }}" class="btn btn-info btn-sm" title="বিস্তারিত"><i class="fa fa-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-light)">কোনো আবেদন নেই</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($leaves->hasPages())
        <div class="card-footer">{{ $leaves->withQueryString()->links() }}</div>
        @endif
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">নতুন ছুটির আবেদন</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.hr.leave.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">কর্মচারী <span style="color:red">*</span></label>
                    <select name="employee_id" class="form-control" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach(\App\Models\Ngo\Employee::where('status','active')->orderBy('name')->get() as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->employee_id }} — {{ $emp->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ছুটির ধরন <span style="color:red">*</span></label>
                    <select name="leave_type" class="form-control" required>
                        @foreach(\App\Models\Ngo\LeaveRequest::TYPE_LABELS as $v => $l)
                        <option value="{{ $v }}">{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">শুরুর তারিখ <span style="color:red">*</span></label>
                        <input type="date" name="from_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">শেষ তারিখ <span style="color:red">*</span></label>
                        <input type="date" name="to_date" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">কারণ</label>
                    <textarea name="reason" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> আবেদন জমা দিন</button>
            </form>
        </div>
    </div>
</div>
@endsection

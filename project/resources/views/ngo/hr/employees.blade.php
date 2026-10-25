@extends('ngo.layouts.app')
@section('page-title', 'কর্মচারী তালিকা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">কর্মচারী তালিকা</div>
        <div class="page-subtitle">মোট {{ $employees->total() }} জন কর্মচারী</div>
    </div>
    <a href="{{ route('ngo.hr.employee.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন কর্মচারী</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:160px;">
                <label class="form-label">নাম / আইডি</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}">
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
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    @foreach(['active'=>'সক্রিয়','resigned'=>'অবসর','terminated'=>'বরখাস্ত'] as $v => $l)
                    <option value="{{ $v }}" {{ request('status') === $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>আইডি</th>
                        <th>নাম</th>
                        <th>পদবি</th>
                        <th>শাখা</th>
                        <th>মোবাইল</th>
                        <th>মূল বেতন</th>
                        <th>যোগদান</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td><code>{{ $emp->employee_id }}</code></td>
                    <td><strong>{{ $emp->name }}</strong></td>
                    <td>{{ $emp->designation }}</td>
                    <td>{{ $emp->branch->name ?? '—' }}</td>
                    <td>{{ $emp->phone ?? '—' }}</td>
                    <td>৳{{ number_format($emp->basic_salary) }}</td>
                    <td>{{ $emp->join_date?->format('d/m/Y') }}</td>
                    <td>
                        @php $statusColors = ['active'=>'success','resigned'=>'secondary','terminated'=>'danger']; @endphp
                        <span class="badge badge-{{ $statusColors[$emp->status] ?? 'secondary' }}">{{ $emp->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.hr.employee.edit', $emp) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-light)">কোনো কর্মচারী নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($employees->hasPages())
    <div class="card-footer">{{ $employees->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

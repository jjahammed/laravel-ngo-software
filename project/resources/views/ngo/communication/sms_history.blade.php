@extends('ngo.layouts.app')
@section('page-title', 'SMS ইতিহাস')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">SMS পাঠানোর ইতিহাস</div>
        <div class="page-subtitle">মোট {{ $logs->total() }} টি রেকর্ড</div>
    </div>
    <a href="{{ route('ngo.sms.compose') }}" class="btn btn-primary"><i class="fa fa-paper-plane"></i> নতুন SMS</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:150px;">
                <label class="form-label">ফোন</label>
                <input type="text" name="phone" class="form-control" value="{{ request('phone') }}" placeholder="01XXXXXXXXX">
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">ধরন</label>
                <select name="type" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\SmsLog::TYPE_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\SmsLog::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">শুরু</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">শেষ</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.communication.sms_history') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>মেসেজ নং</th>
                        <th>ফোন</th>
                        <th>গ্রাহক</th>
                        <th>ধরন</th>
                        <th>বার্তা</th>
                        <th>তারিখ</th>
                        <th>স্ট্যাটাস</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                <tr>
                    <td><code>{{ $log->message_number }}</code></td>
                    <td>{{ $log->phone }}</td>
                    <td>{{ $log->customer_name ?? ($log->member->name ?? '—') }}</td>
                    <td>{{ \App\Models\Ngo\SmsLog::TYPE_LABELS[$log->type] ?? ($log->type ?? '—') }}</td>
                    <td>{{ Str::limit($log->message, 50) }}</td>
                    <td>{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                    <td>
                        @php $stColors = ['sent'=>'success','failed'=>'danger','pending'=>'warning']; @endphp
                        <span class="badge badge-{{ $stColors[$log->status] ?? 'secondary' }}">{{ \App\Models\Ngo\SmsLog::STATUS_LABELS[$log->status] ?? $log->status }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">কোনো SMS লগ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
    <div class="card-footer">{{ $logs->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

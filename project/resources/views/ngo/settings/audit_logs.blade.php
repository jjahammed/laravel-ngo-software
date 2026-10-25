@extends('ngo.layouts.app')
@section('page-title', 'অডিট লগ')
@section('content')
<div class="page-header">
    <div><div class="page-title">অডিট ট্রেইল</div><div class="page-subtitle">কে, কখন, কী করেছে তার সম্পূর্ণ রেকর্ড</div></div>
</div>
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;"><label class="form-label">মডিউল</label><input type="text" name="module" class="form-control" value="{{ request('module') }}" placeholder="যেমন: Member, Loan"></div>
            <div class="form-group" style="margin:0;min-width:140px;"><label class="form-label">শুরুর তারিখ</label><input type="date" name="from" class="form-control" value="{{ request('from') }}"></div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead><tr><th>সময়</th><th>ব্যবহারকারী</th><th>কার্যক্রম</th><th>মডিউল</th><th>বিবরণ</th><th>IP</th></tr></thead>
                <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->admin->name ?? 'System' }}</td>
                    <td><span class="badge badge-info">{{ $log->action }}</span></td>
                    <td>{{ $log->module }}</td>
                    <td>{{ $log->description }}</td>
                    <td><code>{{ $log->ip_address }}</code></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-light)">কোনো লগ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages()) <div class="card-footer">{{ $logs->withQueryString()->links() }}</div> @endif
</div>
@endsection

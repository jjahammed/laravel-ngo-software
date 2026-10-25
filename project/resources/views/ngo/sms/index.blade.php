@extends('ngo.layouts.app')
@section('page-title', 'SMS লগ')
@section('content')
<div class="page-header">
    <div><div class="page-title">এসএমএস ব্যবস্থাপনা</div></div>
    <a href="{{ route('ngo.sms.compose') }}" class="btn btn-primary"><i class="fa fa-paper-plane"></i> SMS পাঠান</a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr><th>তারিখ</th><th>প্রাপক</th><th>ধরন</th><th>বার্তা</th><th>স্ট্যাটাস</th></tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->phone }} @if($log->member)<br><small>{{ $log->member->name }}</small>@endif</td>
                    <td><span class="badge badge-info">{{ $log->type }}</span></td>
                    <td style="max-width:300px">{{ Str::limit($log->message, 60) }}</td>
                    <td><span class="badge badge-{{ $log->status === 'sent' ? 'success' : ($log->status === 'failed' ? 'danger' : 'warning') }}">{{ $log->status }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-light)">কোনো SMS ইতিহাস নেই</td></tr>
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

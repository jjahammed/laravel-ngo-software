@extends('ngo.layouts.app')
@section('page-title', 'ডাটাবেস ব্যাকআপ')
@section('content')
<div class="page-header">
    <div><div class="page-title">ডাটাবেস ব্যাকআপ</div><div class="page-subtitle">সিস্টেমের ডাটা সুরক্ষিত রাখুন</div></div>
    <form action="{{ route('ngo.backup.create') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary"><i class="fa fa-download"></i> এখনই ব্যাকআপ নিন</button>
    </form>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="background:var(--primary-light);border-radius:var(--card-radius);">
        <div style="display:flex;align-items:center;gap:16px;">
            <i class="fa fa-info-circle" style="font-size:24px;color:var(--primary)"></i>
            <div>
                <strong>অটোমেটিক ব্যাকআপ</strong><br>
                <small>প্রতিদিন স্বয়ংক্রিয় ব্যাকআপের জন্য Cron Job সেটআপ করুন:<br>
                <code style="background:#fff;padding:2px 6px;border-radius:4px;">* * * * * cd /path/to/project && php artisan schedule:run</code></small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">ব্যাকআপ তালিকা</span></div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr><th>ফাইলের নাম</th><th>আকার</th><th>ধরন</th><th>স্ট্যাটাস</th><th>তৈরির সময়</th><th>অ্যাকশন</th></tr>
                </thead>
                <tbody>
                @forelse($backups as $backup)
                <tr>
                    <td><i class="fa fa-database" style="color:var(--primary)"></i> {{ $backup->filename }}</td>
                    <td>{{ number_format($backup->file_size / 1024, 1) }} KB</td>
                    <td><span class="badge badge-{{ $backup->type === 'auto' ? 'info' : 'secondary' }}">{{ $backup->type === 'auto' ? 'অটো' : 'ম্যানুয়াল' }}</span></td>
                    <td><span class="badge badge-{{ $backup->status === 'success' ? 'success' : 'danger' }}">{{ $backup->status === 'success' ? 'সফল' : 'ব্যর্থ' }}</span></td>
                    <td>{{ $backup->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @if($backup->status === 'success')
                        <a href="{{ route('ngo.backup.download', $backup) }}" class="btn btn-success btn-sm"><i class="fa fa-download"></i> ডাউনলোড</a>
                        @endif
                        <form action="{{ route('ngo.backup.destroy', $backup) }}" method="POST" style="display:inline" onsubmit="return confirm('মুছে ফেলবেন?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-light)"><i class="fa fa-database" style="font-size:40px;opacity:.3"></i><br>কোনো ব্যাকআপ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($backups->hasPages())
    <div class="card-footer">{{ $backups->links() }}</div>
    @endif
</div>
@endsection

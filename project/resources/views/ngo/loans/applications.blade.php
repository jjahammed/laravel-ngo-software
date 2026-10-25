@extends('ngo.layouts.app')
@section('page-title', 'ঋণের আবেদন')
@section('content')
<div class="page-header">
    <div><div class="page-title">ঋণের আবেদন তালিকা</div></div>
    <a href="{{ route('ngo.loans.apply') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন আবেদন</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:160px;">
                <label class="form-label">সদস্য নাম / একাউন্ট</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    @foreach(['pending'=>'অপেক্ষমান','verified'=>'যাচাইকৃত','approved'=>'অনুমোদিত','rejected'=>'প্রত্যাখ্যাত','disbursed'=>'বিতরণকৃত'] as $v => $l)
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
                    <tr><th>আবেদন নং</th><th>সদস্য</th><th>পরিমাণ</th><th>মেয়াদ</th><th>উদ্দেশ্য</th><th>তারিখ</th><th>স্ট্যাটাস</th><th>অ্যাকশন</th></tr>
                </thead>
                <tbody>
                @forelse($apps as $app)
                <tr>
                    <td><strong>{{ $app->application_number }}</strong></td>
                    <td>{{ $app->member->name ?? '—' }}</td>
                    <td>৳{{ number_format($app->requested_amount) }}</td>
                    <td>{{ $app->duration_months }} মাস</td>
                    <td>{{ $app->purpose }}</td>
                    <td>{{ $app->application_date?->format('d/m/Y') }}</td>
                    <td>
                        @php $statusMap = ['pending'=>'warning','verified'=>'info','approved'=>'success','rejected'=>'danger','disbursed'=>'purple','cancelled'=>'secondary']; @endphp
                        <span class="badge badge-{{ $statusMap[$app->status] ?? 'secondary' }}">{{ $app->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.loans.application.show', $app) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                        @if($app->status === 'pending')
                        <form action="{{ route('ngo.loans.application.verify', $app) }}" method="POST" style="display:inline">@csrf<button class="btn btn-outline btn-sm" title="যাচাই করুন"><i class="fa fa-check"></i></button></form>
                        @endif
                        @if($app->status === 'verified')
                        <form action="{{ route('ngo.loans.application.approve', $app) }}" method="POST" style="display:inline">@csrf<button class="btn btn-success btn-sm" title="অনুমোদন"><i class="fa fa-thumbs-up"></i></button></form>
                        @endif
                        @if($app->status === 'approved')
                        <a href="{{ route('ngo.loans.disburse.form', $app) }}" class="btn btn-primary btn-sm"><i class="fa fa-money-bill"></i> বিতরণ</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-light)">কোনো আবেদন পাওয়া যায়নি</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($apps->hasPages())
    <div class="card-footer">{{ $apps->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'কেন্দ্রীয় ড্যাশবোর্ড')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">কেন্দ্রীয় ড্যাশবোর্ড</div>
        <div class="page-subtitle">সব শাখার সামগ্রিক অবস্থা একনজরে দেখুন — {{ now()->format('d F Y') }}</div>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('ngo.members.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-user-plus"></i> নতুন সদস্য</a>
        <a href="{{ route('ngo.loans.apply') }}" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> ঋণ আবেদন</a>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-users"></i></div>
        <div>
            <div class="stat-value">{{ number_format($total_members) }}</div>
            <div class="stat-label">সক্রিয় সদস্য</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-piggy-bank"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($total_savings, 0) }}</div>
            <div class="stat-label">মোট সঞ্চয়</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fa fa-hand-holding-usd"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($total_loan_outstanding, 0) }}</div>
            <div class="stat-label">মোট ঋণ বকেয়া</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon teal"><i class="fa fa-money-bill-wave"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($total_disbursed, 0) }}</div>
            <div class="stat-label">মোট ঋণ বিতরণ</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fa fa-coins"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($today_collection, 0) }}</div>
            <div class="stat-label">আজকের কালেকশন</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-arrow-circle-down"></i></div>
        <div>
            <div class="stat-value">৳{{ number_format($today_savings, 0) }}</div>
            <div class="stat-label">আজকের সঞ্চয় জমা</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-value">{{ number_format($defaulters_count) }}</div>
            <div class="stat-label">ডিফল্টার (ঋণ)</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa fa-file-invoice-dollar"></i></div>
        <div>
            <div class="stat-value">{{ number_format($active_loans) }}</div>
            <div class="stat-label">সক্রিয় ঋণ</div>
        </div>
    </div>
</div>

{{-- CHARTS --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa fa-chart-line" style="color:var(--primary)"></i> গত ৬ মাসের কালেকশন</span></div>
        <div class="card-body">
            <div class="chart-container"><canvas id="collectionChart"></canvas></div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fa fa-chart-bar" style="color:var(--secondary)"></i> গত ৬ মাসের সঞ্চয়</span></div>
        <div class="card-body">
            <div class="chart-container"><canvas id="savingsChart"></canvas></div>
        </div>
    </div>
</div>

{{-- BRANCH PERFORMANCE (Super Admin) --}}
@if($branch_performance->count() > 0)
<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-code-branch" style="color:var(--primary)"></i> ব্রাঞ্চ পারফরম্যান্স</span>
        <a href="{{ route('ngo.reports.branch_performance') }}" class="btn btn-outline btn-sm">বিস্তারিত</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>শাখা</th>
                        <th>কোড</th>
                        <th>সদস্য</th>
                        <th>মোট সঞ্চয়</th>
                        <th>ঋণ বকেয়া</th>
                        <th>স্ট্যাটাস</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($branch_performance as $b)
                <tr>
                    <td><strong>{{ $b->name }}</strong></td>
                    <td><code>{{ $b->code }}</code></td>
                    <td>{{ number_format($b->active_members ?? 0) }}</td>
                    <td>৳{{ number_format($b->total_savings_sum ?? 0) }}</td>
                    <td>৳{{ number_format($b->outstanding_sum ?? 0) }}</td>
                    <td><span class="badge badge-{{ $b->status === 'active' ? 'success' : 'danger' }}">{{ $b->status === 'active' ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- NOTIFICATIONS --}}
@if($notifications->count() > 0)
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa fa-bell" style="color:var(--warning)"></i> সিস্টেম নোটিফিকেশন</span>
        <button class="btn btn-outline btn-sm" onclick="markAllRead()">সব পড়া হয়েছে</button>
    </div>
    <div class="card-body" style="padding:0;">
        @foreach($notifications as $notif)
        <div style="display:flex;gap:12px;align-items:flex-start;padding:14px 20px;border-bottom:1px solid var(--border);">
            <div style="width:36px;height:36px;background:var(--{{ $notif->type === 'danger' ? 'danger' : ($notif->type === 'warning' ? 'warning' : 'info') }});border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
                <i class="fa fa-{{ $notif->icon ?? 'info-circle' }}"></i>
            </div>
            <div style="flex:1">
                <div style="font-weight:600;font-size:14px;">{{ $notif->title }}</div>
                <div style="font-size:13px;color:var(--text-light);">{{ $notif->message }}</div>
                <div style="font-size:11px;color:var(--text-light);margin-top:4px;">{{ $notif->created_at->diffForHumans() }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
const collectionData = @json($monthly_collection);
const savingsData = @json($monthly_savings);

const labels = [...new Set([...Object.keys(collectionData), ...Object.keys(savingsData)])].sort();

function buildChart(id, label, data, color) {
    const ctx = document.getElementById(id).getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: label,
                data: labels.map(l => data[l] || 0),
                backgroundColor: color + '88',
                borderColor: color,
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => '৳' + v.toLocaleString('bn-BD') } },
                x: { grid: { display: false } }
            }
        }
    });
}

buildChart('collectionChart', 'কালেকশন', collectionData, '#1a5f7a');
buildChart('savingsChart', 'সঞ্চয়', savingsData, '#2ecc71');

function markAllRead() {
    fetch('{{ route("ngo.notifications.read") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
    }).then(() => location.reload());
}
</script>
@endpush

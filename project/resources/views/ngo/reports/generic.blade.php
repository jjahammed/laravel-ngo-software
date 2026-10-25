@extends('ngo.layouts.app')
@section('page-title', $title)
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $title }}</div>
        <div class="page-subtitle">{{ $categoryTitle }} রিপোর্ট</div>
    </div>
    <a href="{{ route('ngo.reports.hub') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> রিপোর্ট হাব</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শুরুর তারিখ</label>
                <input type="date" name="from" class="form-control" value="{{ request('from', $data['filters']['from'] ?? '') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শেষ তারিখ</label>
                <input type="date" name="to" class="form-control" value="{{ request('to', $data['filters']['to'] ?? '') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">অনুসন্ধান তারিখ (As of)</label>
                <input type="date" name="as_of" class="form-control" value="{{ request('as_of', $data['filters']['as_of'] ?? '') }}">
            </div>
            <div class="form-group" style="margin:0;min-width:160px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0"><i class="fa fa-filter"></i> ফিল্টার</button>
            <a href="{{ route('ngo.reports.show', [$category, $type]) }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

@if(!empty($data['summary']))
<div class="stats-grid">
    @foreach($data['summary'] as $key => $value)
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa fa-chart-line"></i></div>
        <div>
            <div class="stat-value">{{ is_numeric($value) ? number_format($value) : $value }}</div>
            <div class="stat-label">{{ ucfirst(str_replace('_', ' ', $key)) }}</div>
        </div>
    </div>
    @endforeach
</div>
@endif

<div class="card">
    <div class="card-header">
        <span class="card-title">রিপোর্ট ডেটা</span>
        <span class="badge badge-secondary">{{ count($data['rows'] ?? []) }} টি সারি</span>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        @foreach($data['columns'] ?? [] as $col)
                        <th>{{ $col['label'] ?? $col['key'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                @forelse($data['rows'] ?? [] as $row)
                <tr>
                    @foreach($data['columns'] ?? [] as $col)
                    <td>{{ $row[$col['key']] ?? '—' }}</td>
                    @endforeach
                </tr>
                @empty
                <tr><td colspan="{{ max(count($data['columns'] ?? []), 1) }}" style="text-align:center;padding:40px;color:var(--text-light)">কোনো ডেটা পাওয়া যায়নি</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'রিপোর্ট হাব')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">রিপোর্ট হাব</div>
        <div class="page-subtitle">সকল বিভাগের রিপোর্ট এক জায়গায়</div>
    </div>
</div>

@foreach($categories as $catKey => $category)
<div class="card" style="margin-bottom:20px;">
    <div class="card-header">
        <span class="card-title"><i class="fa {{ $category['icon'] ?? 'fa-chart-bar' }}" style="margin-right:8px;color:var(--primary);"></i>{{ $category['title'] }}</span>
        <span class="badge badge-info">{{ count($category['reports']) }} টি রিপোর্ট</span>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px;">
            @foreach($category['reports'] as $typeKey => $reportTitle)
            <a href="{{ route('ngo.reports.show', [$catKey, $typeKey]) }}" style="display:flex;align-items:center;gap:10px;padding:14px 16px;border:1.5px solid var(--border);border-radius:8px;text-decoration:none;color:var(--text);transition:all .2s;" onmouseover="this.style.borderColor='var(--primary)';this.style.background='var(--primary-light)'" onmouseout="this.style.borderColor='var(--border)';this.style.background='transparent'">
                <i class="fa fa-file-alt" style="color:var(--primary);font-size:18px;"></i>
                <span style="font-size:13.5px;font-weight:600;">{{ $reportTitle }}</span>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endforeach
@endsection

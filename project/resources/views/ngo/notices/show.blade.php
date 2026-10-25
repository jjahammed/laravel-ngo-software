@extends('ngo.layouts.app')
@section('page-title', 'নোটিশ বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $notice->title }}</div>
        <div class="page-subtitle">নোটিশ: <code>{{ $notice->notice_number }}</code> | {{ $notice->notice_date?->format('d/m/Y') }}</div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @if($notice->notice_status === 'draft')
        <form action="{{ route('ngo.notices.publish', $notice) }}" method="POST" style="display:inline">@csrf
            <button class="btn btn-success btn-sm"><i class="fa fa-bullhorn"></i> প্রকাশ করুন</button>
        </form>
        @endif
        <a href="{{ route('ngo.notices.edit', $notice) }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> সম্পাদনা</a>
        <a href="{{ route('ngo.notices.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">নোটিশের বিবরণ</span>
        @php $stColors = ['draft'=>'secondary','published'=>'success','expired'=>'warning','cancelled'=>'danger']; @endphp
        <span class="badge badge-{{ $stColors[$notice->notice_status] ?? 'secondary' }}">{{ \App\Models\Ngo\InternalNotice::STATUS_LABELS[$notice->notice_status] ?? $notice->notice_status }}</span>
    </div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;margin-bottom:20px;">
            @php $fields = [
                'ধরন' => \App\Models\Ngo\InternalNotice::TYPE_LABELS[$notice->notice_type] ?? $notice->notice_type,
                'শাখা' => $notice->branch->name ?? 'সকল শাখা',
                'বিভাগ' => $notice->applicable_department,
                'কার্যকর তারিখ' => $notice->effective_date?->format('d/m/Y'),
                'মেয়াদ শেষ' => $notice->expiry_date?->format('d/m/Y'),
                'শাখা নোটিশ' => $notice->branch_notice ? 'হ্যাঁ' : 'না',
            ]; @endphp
            @foreach($fields as $label => $value)
            @if($value)
            <div>
                <div style="font-size:11px;text-transform:uppercase;color:var(--text-light);margin-bottom:3px;">{{ $label }}</div>
                <div style="font-size:14px;font-weight:500;">{{ $value }}</div>
            </div>
            @endif
            @endforeach
        </div>
        @if($notice->description)
        <div style="background:var(--bg);padding:16px;border-radius:8px;font-size:14px;line-height:1.7;white-space:pre-wrap;">{{ $notice->description }}</div>
        @endif
        @if($notice->attachment)
        <div style="margin-top:16px;">
            <a href="{{ asset('storage/' . $notice->attachment) }}" class="btn btn-outline btn-sm" target="_blank"><i class="fa fa-paperclip"></i> সংযুক্তি ডাউনলোড</a>
        </div>
        @endif
        @if($notice->remarks)
        <div style="margin-top:16px;font-size:13px;color:var(--text-light);"><strong>মন্তব্য:</strong> {{ $notice->remarks }}</div>
        @endif
    </div>
</div>
@endsection

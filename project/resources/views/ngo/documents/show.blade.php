@extends('ngo.layouts.app')
@section('page-title', 'ডকুমেন্ট বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ডকুমেন্ট — {{ $document->document_number }}</div>
        <div class="page-subtitle">{{ $document->document_type }} | {{ $document->member->name ?? '' }}</div>
    </div>
    <a href="{{ route('ngo.documents.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">ডকুমেন্টের বিবরণ</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                @php $fields = [
                    'সদস্য' => ($document->member->account_number ?? '') . ' — ' . ($document->member->name ?? '—'),
                    'শাখা' => $document->branch->name ?? '—',
                    'ধরন' => $document->document_type,
                    'যাচাই তারিখ' => $document->verified_date?->format('d/m/Y'),
                    'কুরিয়ার রেফ' => $document->courier_ref,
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
            @php $stColors = ['pending'=>'warning','verified'=>'success','rejected'=>'danger','archived'=>'secondary','returned'=>'info','transferred'=>'purple']; @endphp
            <span class="badge badge-{{ $stColors[$document->status] ?? 'secondary' }}">{{ \App\Models\Ngo\MemberDocument::STATUS_LABELS[$document->status] ?? $document->status }}</span>
            @if($document->file_path)
            <div style="margin-top:16px;">
                <a href="{{ asset('storage/' . $document->file_path) }}" class="btn btn-outline btn-sm" target="_blank"><i class="fa fa-download"></i> ফাইল ডাউনলোড</a>
            </div>
            @endif
            @if($document->remarks)
            <div style="margin-top:12px;font-size:14px;"><strong>মন্তব্য:</strong> {{ $document->remarks }}</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">স্ট্যাটাস আপডেট</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.documents.status', $document) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="status" class="form-control" required>
                        @foreach(\App\Models\Ngo\MemberDocument::STATUS_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ $document->status === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">যাচাই তারিখ</label>
                    <input type="date" name="verified_date" class="form-control" value="{{ $document->verified_date?->format('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">কুরিয়ার রেফারেন্স</label>
                    <input type="text" name="courier_ref" class="form-control" value="{{ $document->courier_ref }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ $document->remarks }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-sync"></i> আপডেট করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

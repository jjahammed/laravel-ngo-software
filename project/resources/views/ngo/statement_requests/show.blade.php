@extends('ngo.layouts.app')
@section('page-title', 'স্টেটমেন্ট বিস্তারিত')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">স্টেটমেন্ট অনুরোধ — {{ $statementRequest->statement_number }}</div>
        <div class="page-subtitle">{{ $statementRequest->member->name ?? '' }} | {{ \App\Models\Ngo\StatementRequest::TYPE_LABELS[$statementRequest->statement_type] ?? $statementRequest->statement_type }}</div>
    </div>
    <a href="{{ route('ngo.statement_requests.index') }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> তালিকা</a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">অনুরোধের বিবরণ</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                @php $fields = [
                    'সদস্য' => ($statementRequest->member->account_number ?? '') . ' — ' . ($statementRequest->member->name ?? '—'),
                    'শাখা' => $statementRequest->branch->name ?? '—',
                    'ধরন' => \App\Models\Ngo\StatementRequest::TYPE_LABELS[$statementRequest->statement_type] ?? $statementRequest->statement_type,
                    'সময়কাল' => ($statementRequest->from_date?->format('d/m/Y') ?? '—') . ' — ' . ($statementRequest->to_date?->format('d/m/Y') ?? '—'),
                    'খরচ' => $statementRequest->cost ? '৳' . number_format($statementRequest->cost, 2) : null,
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
            @php $stColors = ['request'=>'info','received'=>'warning','approved'=>'success','rejected'=>'danger','cancelled'=>'secondary','complete'=>'success']; @endphp
            <div style="margin-top:16px;">
                <span class="badge badge-{{ $stColors[$statementRequest->status] ?? 'secondary' }}">{{ \App\Models\Ngo\StatementRequest::STATUS_LABELS[$statementRequest->status] ?? $statementRequest->status }}</span>
            </div>
            @if($statementRequest->remarks)
            <div style="margin-top:12px;font-size:14px;"><strong>মন্তব্য:</strong> {{ $statementRequest->remarks }}</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">স্ট্যাটাস আপডেট</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.statement_requests.status', $statementRequest) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">স্ট্যাটাস</label>
                    <select name="status" class="form-control" required>
                        @foreach(\App\Models\Ngo\StatementRequest::STATUS_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ $statementRequest->status === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ $statementRequest->remarks }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-sync"></i> আপডেট করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

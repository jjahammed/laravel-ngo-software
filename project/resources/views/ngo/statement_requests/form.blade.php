@extends('ngo.layouts.app')
@section('page-title', 'নতুন স্টেটমেন্ট অনুরোধ')
@section('content')
<div class="page-header">
    <div><div class="page-title">স্টেটমেন্ট অনুরোধ জমা দিন</div></div>
    <a href="{{ route('ngo.statement_requests.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ route('ngo.statement_requests.store') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header"><span class="card-title">অনুরোধের তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্য <span style="color:red">*</span></label>
                    <select name="member_id" class="form-control @error('member_id') is-invalid @enderror" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id', $statementRequest->member_id) == $m->id ? 'selected' : '' }}>{{ $m->account_number }} — {{ $m->name }} ({{ $m->branch->name ?? '' }})</option>
                        @endforeach
                    </select>
                    @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">স্টেটমেন্ট ধরন <span style="color:red">*</span></label>
                    <select name="statement_type" class="form-control" required>
                        @foreach(\App\Models\Ngo\StatementRequest::TYPE_LABELS as $k => $l)
                        <option value="{{ $k }}" {{ old('statement_type', $statementRequest->statement_type ?? 'savings') === $k ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">শুরুর তারিখ</label>
                    <input type="date" name="from_date" class="form-control" value="{{ old('from_date', $statementRequest->from_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">শেষ তারিখ</label>
                    <input type="date" name="to_date" class="form-control" value="{{ old('to_date', $statementRequest->to_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">খরচ (৳)</label>
                    <input type="number" step="0.01" name="cost" class="form-control" value="{{ old('cost', $statementRequest->cost) }}">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $statementRequest->remarks) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> অনুরোধ জমা দিন</button>
        </div>
    </div>
</form>
@endsection

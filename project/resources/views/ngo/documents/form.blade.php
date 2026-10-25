@extends('ngo.layouts.app')
@section('page-title', 'নতুন ডকুমেন্ট')
@section('content')
<div class="page-header">
    <div><div class="page-title">সদস্য ডকুমেন্ট নিবন্ধন</div></div>
    <a href="{{ route('ngo.documents.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ route('ngo.documents.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header"><span class="card-title">ডকুমেন্টের তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্য <span style="color:red">*</span></label>
                    <select name="member_id" class="form-control @error('member_id') is-invalid @enderror" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id', $document->member_id) == $m->id ? 'selected' : '' }}>{{ $m->account_number }} — {{ $m->name }}</option>
                        @endforeach
                    </select>
                    @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শাখা</label>
                    <select name="branch_id" class="form-control">
                        <option value="">-- স্বয়ংক্রিয় --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id', $document->branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ডকুমেন্ট ধরন <span style="color:red">*</span></label>
                    <input type="text" name="document_type" class="form-control @error('document_type') is-invalid @enderror" value="{{ old('document_type', $document->document_type) }}" placeholder="NID, Passbook, Photo..." required>
                    @error('document_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ফাইল আপলোড</label>
                    <input type="file" name="file_path" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                </div>
                <div class="form-group">
                    <label class="form-label">কুরিয়ার রেফারেন্স</label>
                    <input type="text" name="courier_ref" class="form-control" value="{{ old('courier_ref', $document->courier_ref) }}">
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $document->remarks) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> নিবন্ধন করুন</button>
        </div>
    </div>
</form>
@endsection

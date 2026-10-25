@extends('ngo.layouts.app')
@section('page-title', 'নতুন কালেকশন শীট')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">নতুন কালেকশন শীট তৈরি</div>
        <div class="page-subtitle">সেন্টার ও তারিখ নির্বাচন করে শীট তৈরি করুন</div>
    </div>
    <a href="{{ route('ngo.collection.sheets') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">শীট তথ্য</span></div>
    <div class="card-body">
        <form action="{{ route('ngo.collection.sheet.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">কালেকশন সেন্টার <span style="color:red">*</span></label>
                    <select name="center_id" class="form-control @error('center_id') is-invalid @enderror" required>
                        <option value="">-- সেন্টার নির্বাচন --</option>
                        @foreach($centers as $c)
                        <option value="{{ $c->id }}" {{ old('center_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->branch->name ?? '' }})
                        </option>
                        @endforeach
                    </select>
                    @error('center_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">কালেকশন তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="collection_date" class="form-control @error('collection_date') is-invalid @enderror"
                        value="{{ old('collection_date', date('Y-m-d')) }}" required>
                    @error('collection_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-arrow-right"></i> এন্ট্রি পৃষ্ঠায় যান</button>
        </form>
    </div>
</div>
@endsection

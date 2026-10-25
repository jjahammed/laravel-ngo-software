@extends('ngo.layouts.app')
@section('page-title', 'নতুন ক্যাশ ক্লোজ')
@section('content')
<div class="page-header">
    <div><div class="page-title">দৈনিক ক্যাশ ক্লোজিং রেকর্ড</div></div>
    <a href="{{ route('ngo.cash_close.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরে যান</a>
</div>

<form action="{{ route('ngo.cash_close.store') }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-header"><span class="card-title">ক্যাশ ক্লোজ তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">শাখা <span style="color:red">*</span></label>
                    <select name="branch_id" class="form-control @error('branch_id') is-invalid @enderror" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id', $cashClose->branch_id) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ক্লোজিং তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="closing_date" class="form-control @error('closing_date') is-invalid @enderror" value="{{ old('closing_date', $cashClose->closing_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" required>
                    @error('closing_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ক্লোজিং সময়</label>
                    <input type="time" name="closing_time" class="form-control" value="{{ old('closing_time', now()->format('H:i')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ওপেনিং ক্যাশ ব্যালেন্স <span style="color:red">*</span></label>
                    <input type="number" step="0.01" name="opening_cash_balance" class="form-control @error('opening_cash_balance') is-invalid @enderror" value="{{ old('opening_cash_balance', $cashClose->opening_cash_balance ?? 0) }}" required>
                    @error('opening_cash_balance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">মোট ক্যাশ প্রাপ্তি</label>
                    <input type="number" step="0.01" name="total_cash_received" class="form-control" value="{{ old('total_cash_received', $cashClose->total_cash_received ?? 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোট ক্যাশ প্রদান</label>
                    <input type="number" step="0.01" name="total_cash_payment" class="form-control" value="{{ old('total_cash_payment', $cashClose->total_cash_payment ?? 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোট কালেকশন</label>
                    <input type="number" step="0.01" name="total_cash_collection" class="form-control" value="{{ old('total_cash_collection', $cashClose->total_cash_collection ?? 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোট জমা</label>
                    <input type="number" step="0.01" name="total_cash_deposit" class="form-control" value="{{ old('total_cash_deposit', $cashClose->total_cash_deposit ?? 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোট উত্তোলন</label>
                    <input type="number" step="0.01" name="total_cash_withdrawal" class="form-control" value="{{ old('total_cash_withdrawal', $cashClose->total_cash_withdrawal ?? 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোট ব্যয়</label>
                    <input type="number" step="0.01" name="total_expenses" class="form-control" value="{{ old('total_expenses', $cashClose->total_expenses ?? 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মোট আয়</label>
                    <input type="number" step="0.01" name="total_income" class="form-control" value="{{ old('total_income', $cashClose->total_income ?? 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">ফিজিক্যাল ক্যাশ গণনা <span style="color:red">*</span></label>
                    <input type="number" step="0.01" name="physical_cash_count" class="form-control @error('physical_cash_count') is-invalid @enderror" value="{{ old('physical_cash_count', $cashClose->physical_cash_count) }}" required>
                    @error('physical_cash_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">পার্থক্যের কারণ</label>
                    <textarea name="difference_reason" class="form-control" rows="2">{{ old('difference_reason', $cashClose->difference_reason) }}</textarea>
                </div>
                <div class="form-group" style="grid-column:1/-1;">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $cashClose->remarks) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> ক্যাশ ক্লোজ সংরক্ষণ</button>
        </div>
    </div>
</form>
@endsection

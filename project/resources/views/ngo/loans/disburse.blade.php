@extends('ngo.layouts.app')
@section('page-title', 'ঋণ বিতরণ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ঋণ বিতরণ — {{ $application->application_number }}</div>
        <div class="page-subtitle">
            সদস্য: {{ $application->member->name ?? '' }} |
            পরিমাণ: ৳{{ number_format($application->requested_amount) }} |
            মেয়াদ: {{ $application->duration_months }} মাস
        </div>
    </div>
    <a href="{{ route('ngo.loans.application.show', $application) }}" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">আবেদন সারসংক্ষেপ</span></div>
        <div class="card-body">
            @php $fields = [
                'স্কিম' => $application->scheme->name ?? '—',
                'সুদের হার' => ($application->scheme->interest_rate ?? 0) . '%',
                'সুদের পদ্ধতি' => ($application->scheme->interest_method ?? 'flat') === 'flat' ? 'সমহার' : 'হ্রাসমান',
                'মূলধন' => '৳' . number_format($application->requested_amount),
                'মেয়াদ' => $application->duration_months . ' মাস',
            ]; @endphp
            @foreach($fields as $label => $value)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
                <span style="color:var(--text-light);font-size:13px;">{{ $label }}</span>
                <span style="font-weight:600;font-size:13px;">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">বিতরণ ফর্ম</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.loans.disburse', $application) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">বিতরণের তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="disbursement_date" class="form-control @error('disbursement_date') is-invalid @enderror"
                        value="{{ old('disbursement_date', date('Y-m-d')) }}" required>
                    @error('disbursement_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">প্রথম কিস্তির তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="first_installment_date" class="form-control @error('first_installment_date') is-invalid @enderror"
                        value="{{ old('first_installment_date') }}" required>
                    @error('first_installment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">বিতরণ পদ্ধতি <span style="color:red">*</span></label>
                    <select name="disbursement_method" class="form-control" required>
                        <option value="cash" {{ old('disbursement_method') === 'cash' ? 'selected' : '' }}>নগদ</option>
                        <option value="bank" {{ old('disbursement_method') === 'bank' ? 'selected' : '' }}>ব্যাংক</option>
                        <option value="mobile_banking" {{ old('disbursement_method') === 'mobile_banking' ? 'selected' : '' }}>মোবাইল ব্যাংকিং</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">ব্যাংক একাউন্ট নং</label>
                    <input type="text" name="bank_account_no" class="form-control" value="{{ old('bank_account_no') }}" placeholder="ব্যাংক বিতরণের ক্ষেত্রে">
                </div>
                <div class="form-group">
                    <label class="form-label">প্রসেসিং ফি (৳)</label>
                    <input type="number" name="processing_fee" class="form-control" min="0" step="0.01" value="{{ old('processing_fee', 0) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">মন্তব্য</label>
                    <textarea name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%"><i class="fa fa-money-bill"></i> ঋণ বিতরণ নিশ্চিত করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

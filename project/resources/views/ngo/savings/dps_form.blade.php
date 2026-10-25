@extends('ngo.layouts.app')
@section('page-title', 'নতুন DPS খোলা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">নতুন DPS (Deposit Pension Scheme) খোলা</div>
        <div class="page-subtitle">সদস্যের জন্য নতুন DPS হিসাব তৈরি করুন</div>
    </div>
    <a href="{{ route('ngo.savings.dps.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<form action="{{ route('ngo.savings.dps.open') }}" method="POST">
    @csrf
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title"><i class="fa fa-piggy-bank"></i> DPS হিসাব তথ্য</span></div>
        <div class="card-body">
            <div class="alert alert-info" style="margin-bottom:16px;">
                <i class="fa fa-info-circle"></i> DPS একাউন্ট নম্বর স্বয়ংক্রিয়ভাবে তৈরি হবে।
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">সদস্য নির্বাচন <span style="color:red">*</span></label>
                    <select name="member_id" class="form-control @error('member_id') is-invalid @enderror" required>
                        <option value="">-- সদস্য নির্বাচন করুন --</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id') == $m->id ? 'selected' : '' }}>
                            {{ $m->account_number }} — {{ $m->name }} ({{ $m->branch->name ?? '' }})
                        </option>
                        @endforeach
                    </select>
                    @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">DPS স্কিম <span style="color:red">*</span></label>
                    <select name="scheme_id" id="scheme_id" class="form-control @error('scheme_id') is-invalid @enderror" required>
                        <option value="">-- স্কিম নির্বাচন --</option>
                        @foreach($schemes as $sc)
                        <option value="{{ $sc->id }}" data-rate="{{ $sc->interest_rate }}" data-duration="{{ $sc->duration_months ?? 12 }}"
                            {{ old('scheme_id') == $sc->id ? 'selected' : '' }}>
                            {{ $sc->name }} ({{ $sc->interest_rate }}%)
                        </option>
                        @endforeach
                    </select>
                    @error('scheme_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">কিস্তির পরিমাণ (৳) <span style="color:red">*</span></label>
                    <input type="number" name="installment_amount" class="form-control @error('installment_amount') is-invalid @enderror"
                        value="{{ old('installment_amount') }}" min="1" step="0.01" required>
                    @error('installment_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">কিস্তির ফ্রিকোয়েন্সি <span style="color:red">*</span></label>
                    <select name="installment_frequency" class="form-control" required>
                        @foreach(\App\Models\Ngo\DpsAccount::FREQ_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ old('installment_frequency', 'monthly') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">মেয়াদ (মাস) <span style="color:red">*</span></label>
                    <input type="number" name="duration_months" id="duration_months" class="form-control @error('duration_months') is-invalid @enderror"
                        value="{{ old('duration_months', 12) }}" min="1" required>
                    @error('duration_months')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শুরুর তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                        value="{{ old('start_date', date('Y-m-d')) }}" required>
                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> DPS খুলুন</button>
            <a href="{{ route('ngo.savings.dps.index') }}" class="btn btn-outline" style="margin-left:8px">বাতিল</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('scheme_id').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (opt && opt.dataset.duration) {
        document.getElementById('duration_months').value = opt.dataset.duration;
    }
});
</script>
@endpush

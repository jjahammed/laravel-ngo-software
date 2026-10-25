@extends('ngo.layouts.app')
@section('page-title', $account->exists ? 'FDR সম্পাদনা' : 'নতুন FDR খোলা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $account->exists ? 'FDR সম্পাদনা' : 'নতুন FDR (Fixed Deposit Receipt)' }}</div>
        @if($account->exists)
        <div class="page-subtitle">FDR নং: {{ $account->account_number }} | প্ল্যান: {{ $account->plan_code }}</div>
        @endif
    </div>
    <a href="{{ route('ngo.savings.fdr.index') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<form action="{{ $account->exists ? route('ngo.savings.fdr.update', $account) : route('ngo.savings.fdr.open') }}"
      method="POST" enctype="multipart/form-data" id="fdrForm">
    @csrf
    @if($account->exists) @method('PUT') @endif

    {{-- ACCOUNT INFO --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title"><i class="fa fa-file-invoice"></i> FDR হিসাব তথ্য</span></div>
        <div class="card-body">
            @if($account->exists)
            <div class="form-grid" style="margin-bottom:16px;">
                <div class="form-group">
                    <label class="form-label">FDR Account Number</label>
                    <input type="text" class="form-control" value="{{ $account->account_number }}" readonly>
                    <div class="form-text">সিস্টেম জেনারেটেড</div>
                </div>
                <div class="form-group">
                    <label class="form-label">FDR Plan Code</label>
                    <input type="text" class="form-control" value="{{ $account->plan_code }}" readonly>
                    <div class="form-text">সিস্টেম জেনারেটেড</div>
                </div>
            </div>
            @else
            <div class="alert alert-info" style="margin-bottom:16px;">
                <i class="fa fa-info-circle"></i> FDR Account Number ও Plan Code স্বয়ংক্রিয়ভাবে তৈরি হবে।
            </div>
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">FDR Name (সদস্য নির্বাচন) <span style="color:red">*</span></label>
                    <select name="member_id" id="member_id" class="form-control @error('member_id') is-invalid @enderror" required>
                        <option value="">-- সদস্য নির্বাচন করুন --</option>
                        @foreach($members as $m)
                        <option value="{{ $m->id }}" {{ old('member_id', $account->member_id) == $m->id ? 'selected' : '' }}>
                            {{ $m->account_number }} — {{ $m->name }} ({{ $m->branch->name ?? '' }})
                        </option>
                        @endforeach
                    </select>
                    @error('member_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Account Type <span style="color:red">*</span></label>
                    <select name="account_type" class="form-control" required>
                        <option value="individual" {{ old('account_type', $account->account_type) === 'individual' ? 'selected' : '' }}>Individual (ব্যক্তিগত)</option>
                        <option value="joint" {{ old('account_type', $account->account_type) === 'joint' ? 'selected' : '' }}>Joint (যৌথ)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">FDR Scheme (ঐচ্ছিক)</label>
                    <select name="scheme_id" id="scheme_id" class="form-control">
                        <option value="">-- স্কিম নির্বাচন --</option>
                        @foreach($schemes as $sc)
                        <option value="{{ $sc->id }}" data-rate="{{ $sc->interest_rate }}"
                            {{ old('scheme_id', $account->scheme_id) == $sc->id ? 'selected' : '' }}>
                            {{ $sc->name }} ({{ $sc->interest_rate }}%)
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">FDR Status <span style="color:red">*</span></label>
                    <select name="status" class="form-control" required>
                        @foreach(\App\Models\Ngo\FdrAccount::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $account->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- DEPOSIT DETAILS --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title"><i class="fa fa-coins"></i> জমা বিবরণ</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Deposit Amount (৳) <span style="color:red">*</span></label>
                    <input type="number" name="principal_amount" id="principal_amount" class="form-control @error('principal_amount') is-invalid @enderror"
                        value="{{ old('principal_amount', $account->principal_amount) }}" min="1" step="0.01" required>
                    @error('principal_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Opening Balance (৳)</label>
                    <input type="number" name="opening_balance" id="opening_balance" class="form-control"
                        value="{{ old('opening_balance', $account->opening_balance ?: $account->principal_amount) }}" min="0" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Deposit Tenure <span style="color:red">*</span></label>
                    <select name="deposit_tenure" id="deposit_tenure" class="form-control" required>
                        @foreach(\App\Models\Ngo\FdrAccount::TENURE_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ old('deposit_tenure', $account->deposit_tenure ?? '1_year') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" id="customTenureWrap" style="{{ old('deposit_tenure', $account->deposit_tenure) === 'custom' ? '' : 'display:none' }}">
                    <label class="form-label">Custom Duration (মাস)</label>
                    <input type="number" name="custom_duration_months" id="custom_duration_months" class="form-control"
                        value="{{ old('custom_duration_months', $account->custom_duration_months) }}" min="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Interest Rate (%)</label>
                    <input type="number" name="interest_rate" id="interest_rate" class="form-control"
                        value="{{ old('interest_rate', $account->interest_rate) }}" min="0" max="100" step="0.01">
                </div>
                <div class="form-group">
                    <label class="form-label">Deposit Date <span style="color:red">*</span></label>
                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror"
                        value="{{ old('start_date', $account->start_date?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
                    @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Maturity Date (অটো ক্যালকুলেটেড)</label>
                    <input type="date" name="maturity_date" id="maturity_date" class="form-control"
                        value="{{ old('maturity_date', $account->maturity_date?->format('Y-m-d')) }}">
                    <div class="form-text">স্বয়ংক্রিয় হিসাব হবে, প্রয়োজনে ম্যানুয়াল পরিবর্তন করুন</div>
                </div>
                <div class="form-group">
                    <label class="form-label">Maturity Amount (৳)</label>
                    <input type="number" name="total_maturity" id="total_maturity" class="form-control"
                        value="{{ old('total_maturity', $account->total_maturity) }}" min="0" step="0.01">
                    <div class="form-text">খালি রাখলে স্বয়ংক্রিয় হিসাব হবে</div>
                </div>
            </div>
        </div>
    </div>

    {{-- RENEWAL & PAYMENT --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title"><i class="fa fa-sync"></i> নবায়ন ও পেমেন্ট</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Auto Renewal</label>
                    <select name="auto_renewal" class="form-control">
                        <option value="0" {{ !old('auto_renewal', $account->auto_renewal) ? 'selected' : '' }}>No (না)</option>
                        <option value="1" {{ old('auto_renewal', $account->auto_renewal) ? 'selected' : '' }}>Yes (হ্যাঁ)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Renewal Option <span style="color:red">*</span></label>
                    <select name="renewal_option" class="form-control" required>
                        <option value="principal" {{ old('renewal_option', $account->renewal_option ?? 'principal') === 'principal' ? 'selected' : '' }}>Principal (মূলধন)</option>
                        <option value="principal_interest" {{ old('renewal_option', $account->renewal_option) === 'principal_interest' ? 'selected' : '' }}>Principal + Interest (মূলধন + সুদ)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Payment Method <span style="color:red">*</span></label>
                    <select name="payment_method" class="form-control" required>
                        <option value="cash" {{ old('payment_method', $account->payment_method ?? 'cash') === 'cash' ? 'selected' : '' }}>Cash (নগদ)</option>
                        <option value="bank_transfer" {{ old('payment_method', $account->payment_method) === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer (ব্যাংক ট্রান্সফার)</option>
                        <option value="mobile_banking" {{ old('payment_method', $account->payment_method) === 'mobile_banking' ? 'selected' : '' }}>Mobile Banking (মোবাইল ব্যাংকিং)</option>
                        <option value="cheque" {{ old('payment_method', $account->payment_method) === 'cheque' ? 'selected' : '' }}>Cheque (চেক)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- NOMINEE --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title"><i class="fa fa-user-friends"></i> নমিনি তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nominee Name</label>
                    <input type="text" name="nominee_name" class="form-control" value="{{ old('nominee_name', $account->nominee_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nominee Relationship</label>
                    <input type="text" name="nominee_relation" class="form-control" value="{{ old('nominee_relation', $account->nominee_relation) }}" placeholder="যেমন: স্বামী, পুত্র, ভাই">
                </div>
                <div class="form-group">
                    <label class="form-label">Nominee Date of Birth</label>
                    <input type="date" name="nominee_dob" class="form-control" value="{{ old('nominee_dob', $account->nominee_dob?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nominee ID Type</label>
                    <select name="nominee_id_type" class="form-control">
                        <option value="">-- নির্বাচন --</option>
                        <option value="nid" {{ old('nominee_id_type', $account->nominee_id_type) === 'nid' ? 'selected' : '' }}>NID</option>
                        <option value="birth_certificate" {{ old('nominee_id_type', $account->nominee_id_type) === 'birth_certificate' ? 'selected' : '' }}>Birth Certificate</option>
                        <option value="passport" {{ old('nominee_id_type', $account->nominee_id_type) === 'passport' ? 'selected' : '' }}>Passport</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Nominee ID Number</label>
                    <input type="text" name="nominee_id_number" class="form-control" value="{{ old('nominee_id_number', $account->nominee_id_number) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nominee Mobile Number</label>
                    <input type="text" name="nominee_phone" class="form-control" value="{{ old('nominee_phone', $account->nominee_phone) }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Nominee Address</label>
                <textarea name="nominee_address" class="form-control" rows="2">{{ old('nominee_address', $account->nominee_address) }}</textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nominee Photo (Upload)</label>
                    @if($account->nominee_photo)
                    <img src="{{ asset('storage/'.$account->nominee_photo) }}" style="height:70px;border-radius:6px;margin-bottom:8px;display:block">
                    @endif
                    <input type="file" name="nominee_photo" class="form-control" accept="image/*">
                </div>
                <div class="form-group">
                    <label class="form-label">Nominee NID (Upload)</label>
                    @if($account->nominee_nid_photo)
                    <img src="{{ asset('storage/'.$account->nominee_nid_photo) }}" style="height:70px;border-radius:6px;margin-bottom:8px;display:block">
                    @endif
                    <input type="file" name="nominee_nid_photo" class="form-control" accept="image/*">
                </div>
            </div>
        </div>
    </div>

    {{-- CLOSING (edit only) --}}
    @if($account->exists)
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title"><i class="fa fa-times-circle"></i> বন্ধকরণ তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Closing Date</label>
                    <input type="date" name="close_date" class="form-control" value="{{ old('close_date', $account->close_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Closing Reason</label>
                    <input type="text" name="closing_reason" class="form-control" value="{{ old('closing_reason', $account->closing_reason) }}" placeholder="বন্ধের কারণ">
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <div class="form-group">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="3">{{ old('remarks', $account->remarks) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ $account->exists ? 'আপডেট করুন' : 'FDR খুলুন' }}</button>
            <a href="{{ route('ngo.savings.fdr.index') }}" class="btn btn-outline" style="margin-left:8px">বাতিল</a>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const tenureMonths = {!! json_encode(\App\Models\Ngo\FdrAccount::TENURE_MONTHS) !!};

function getDurationMonths() {
    const tenure = document.getElementById('deposit_tenure').value;
    if (tenure === 'custom') {
        return parseInt(document.getElementById('custom_duration_months').value) || 0;
    }
    return tenureMonths[tenure] || 12;
}

function addMonths(dateStr, months) {
    if (!dateStr || !months) return '';
    const d = new Date(dateStr);
    d.setMonth(d.getMonth() + months);
    return d.toISOString().split('T')[0];
}

function calcMaturity() {
    const deposit = parseFloat(document.getElementById('principal_amount').value) || 0;
    const rate = parseFloat(document.getElementById('interest_rate').value) || 0;
    const months = getDurationMonths();
    const startDate = document.getElementById('start_date').value;

    if (startDate && months > 0) {
        document.getElementById('maturity_date').value = addMonths(startDate, months);
    }

    if (deposit > 0 && rate > 0 && months > 0) {
        const interest = deposit * (rate / 100) * (months / 12);
        const maturityField = document.getElementById('total_maturity');
        if (!maturityField.dataset.manual) {
            maturityField.value = (deposit + interest).toFixed(2);
        }
    }

    const opening = document.getElementById('opening_balance');
    if (!opening.value && deposit > 0) opening.value = deposit;
}

document.getElementById('deposit_tenure').addEventListener('change', function() {
    document.getElementById('customTenureWrap').style.display = this.value === 'custom' ? '' : 'none';
    calcMaturity();
});

['principal_amount', 'interest_rate', 'start_date', 'custom_duration_months'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', calcMaturity);
    if (el) el.addEventListener('change', calcMaturity);
});

document.getElementById('total_maturity').addEventListener('input', function() {
    this.dataset.manual = this.value ? '1' : '';
});

document.getElementById('scheme_id').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (opt && opt.dataset.rate) {
        document.getElementById('interest_rate').value = opt.dataset.rate;
        calcMaturity();
    }
});

calcMaturity();
</script>
@endpush

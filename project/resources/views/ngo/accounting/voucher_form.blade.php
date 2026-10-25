@extends('ngo.layouts.app')
@section('page-title', 'নতুন ভাউচার')
@section('content')
<div class="page-header">
    <div><div class="page-title">নতুন ভাউচার তৈরি (ডাবল এন্ট্রি)</div></div>
    <a href="{{ route('ngo.accounting.vouchers') }}" class="btn btn-outline"><i class="fa fa-arrow-left"></i> ফিরুন</a>
</div>

<form action="{{ route('ngo.accounting.voucher.store') }}" method="POST" id="voucherForm">
    @csrf
    <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><span class="card-title">ভাউচার তথ্য</span></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">ভাউচার ধরন <span style="color:red">*</span></label>
                    <select name="type" class="form-control" required>
                        @foreach(['debit'=>'ডেবিট','credit'=>'ক্রেডিট','journal'=>'জার্নাল','contra'=>'কন্ট্রা'] as $v => $l)
                        <option value="{{ $v }}" {{ old('type', 'journal') === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="voucher_date" class="form-control" value="{{ old('voucher_date', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">শাখা</label>
                    <select name="branch_id" class="form-control">
                        <option value="">-- সব শাখা --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}" {{ old('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">বিবরণ (Narration)</label>
                <textarea name="narration" class="form-control" rows="2">{{ old('narration') }}</textarea>
            </div>
        </div>
    </div>

    <div class="card" style="margin-bottom:20px;">
        <div class="card-header">
            <span class="card-title">ভাউচার আইটেম</span>
            <button type="button" class="btn btn-outline btn-sm" onclick="addRow()"><i class="fa fa-plus"></i> সারি যোগ</button>
        </div>
        <div class="card-body" style="padding:0;">
            @error('items')<div style="padding:12px 20px;color:var(--danger)">{{ $message }}</div>@enderror
            <div class="table-wrap">
                <table class="ngo-table" id="itemsTable">
                    <thead>
                        <tr>
                            <th>অ্যাকাউন্ট হেড</th>
                            <th>ডেবিট (৳)</th>
                            <th>ক্রেডিট (৳)</th>
                            <th>বিবরণ</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody">
                    @php $oldItems = old('items', [['account_head_id'=>'','debit'=>'','credit'=>'','narration'=>''],['account_head_id'=>'','debit'=>'','credit'=>'','narration'=>'']]); @endphp
                    @foreach($oldItems as $i => $item)
                    <tr class="item-row">
                        <td>
                            <select name="items[{{ $i }}][account_head_id]" class="form-control" required>
                                <option value="">-- হেড নির্বাচন --</option>
                                @foreach($heads as $h)
                                <option value="{{ $h->id }}" {{ ($item['account_head_id'] ?? '') == $h->id ? 'selected' : '' }}>{{ $h->code }} — {{ $h->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" name="items[{{ $i }}][debit]" class="form-control debit-input" min="0" step="0.01" value="{{ $item['debit'] ?? '' }}" oninput="calcTotals()"></td>
                        <td><input type="number" name="items[{{ $i }}][credit]" class="form-control credit-input" min="0" step="0.01" value="{{ $item['credit'] ?? '' }}" oninput="calcTotals()"></td>
                        <td><input type="text" name="items[{{ $i }}][narration]" class="form-control" value="{{ $item['narration'] ?? '' }}"></td>
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa fa-trash"></i></button></td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:var(--bg);font-weight:700;">
                            <td style="text-align:right">মোট</td>
                            <td id="totalDebit">৳0.00</td>
                            <td id="totalCredit">৳0.00</td>
                            <td colspan="2" id="balanceStatus" style="color:var(--text-light)">—</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> ভাউচার সংরক্ষণ করুন</button>
        </div>
    </div>
</form>

<template id="rowTemplate">
<tr class="item-row">
    <td>
        <select name="items[__INDEX__][account_head_id]" class="form-control" required>
            <option value="">-- হেড নির্বাচন --</option>
            @foreach($heads as $h)
            <option value="{{ $h->id }}">{{ $h->code }} — {{ $h->name }}</option>
            @endforeach
        </select>
    </td>
    <td><input type="number" name="items[__INDEX__][debit]" class="form-control debit-input" min="0" step="0.01" oninput="calcTotals()"></td>
    <td><input type="number" name="items[__INDEX__][credit]" class="form-control credit-input" min="0" step="0.01" oninput="calcTotals()"></td>
    <td><input type="text" name="items[__INDEX__][narration]" class="form-control"></td>
    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa fa-trash"></i></button></td>
</tr>
</template>
@endsection

@push('scripts')
<script>
let rowIndex = {{ count(old('items', [1,2])) }};

function addRow() {
    const tpl = document.getElementById('rowTemplate').innerHTML.replace(/__INDEX__/g, rowIndex++);
    document.getElementById('itemsBody').insertAdjacentHTML('beforeend', tpl);
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length > 2) { btn.closest('tr').remove(); calcTotals(); }
}

function calcTotals() {
    let debit = 0, credit = 0;
    document.querySelectorAll('.debit-input').forEach(el => debit += parseFloat(el.value) || 0);
    document.querySelectorAll('.credit-input').forEach(el => credit += parseFloat(el.value) || 0);
    document.getElementById('totalDebit').textContent = '৳' + debit.toFixed(2);
    document.getElementById('totalCredit').textContent = '৳' + credit.toFixed(2);
    const status = document.getElementById('balanceStatus');
    if (Math.abs(debit - credit) < 0.01 && debit > 0) {
        status.textContent = '✓ ভারসাম্যপূর্ণ'; status.style.color = 'var(--secondary)';
    } else {
        status.textContent = '✗ অসামঞ্জস্য: ৳' + Math.abs(debit - credit).toFixed(2); status.style.color = 'var(--danger)';
    }
}
calcTotals();
</script>
@endpush

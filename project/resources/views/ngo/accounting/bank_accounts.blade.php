@extends('ngo.layouts.app')
@section('page-title', 'ব্যাংক একাউন্ট')
@section('content')
<div class="page-header">
    <div><div class="page-title">ব্যাংক একাউন্ট তালিকা</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">একাউন্ট তালিকা</span></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead>
                        <tr>
                            <th>ব্যাংক</th>
                            <th>একাউন্ট নং</th>
                            <th>ধরন</th>
                            <th>ব্যালেন্স</th>
                            <th>স্ট্যাটাস</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($accounts as $acc)
                    <tr>
                        <td>
                            <strong>{{ $acc->bank_name }}</strong><br>
                            <small style="color:var(--text-light)">{{ $acc->branch_name ?? '' }}</small>
                        </td>
                        <td><code>{{ $acc->account_number }}</code><br><small>{{ $acc->account_name }}</small></td>
                        <td>{{ $acc->account_type }}</td>
                        <td><strong>৳{{ number_format($acc->current_balance, 2) }}</strong></td>
                        <td><span class="badge badge-{{ ($acc->status ?? 'active') === 'active' ? 'success' : 'secondary' }}">{{ $acc->status ?? 'active' }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--text-light)">কোনো ব্যাংক একাউন্ট নেই</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">নতুন ব্যাংক একাউন্ট যোগ করুন</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.accounting.bank_account.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">শাখা</label>
                        <select name="branch_id" class="form-control">
                            <option value="">-- নির্বাচন --</option>
                            @foreach($branches as $br)
                            <option value="{{ $br->id }}">{{ $br->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ব্যাংকের নাম <span style="color:red">*</span></label>
                        <input type="text" name="bank_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">ব্রাঞ্চ নাম</label>
                        <input type="text" name="branch_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">একাউন্ট নং <span style="color:red">*</span></label>
                        <input type="text" name="account_number" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">একাউন্টের নাম <span style="color:red">*</span></label>
                        <input type="text" name="account_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">একাউন্ট ধরন <span style="color:red">*</span></label>
                        <select name="account_type" class="form-control" required>
                            <option value="current">কারেন্ট</option>
                            <option value="savings">সঞ্চয়</option>
                            <option value="stdr">STDR</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">প্রারম্ভিক ব্যালেন্স (৳)</label>
                        <input type="number" name="opening_balance" class="form-control" min="0" step="0.01" value="0">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> একাউন্ট যোগ করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

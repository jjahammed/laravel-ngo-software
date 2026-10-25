@extends('ngo.layouts.app')
@section('page-title', 'কালেকশন রিপোর্ট')
@section('content')
<div class="page-header">
    <div><div class="page-title">কালেকশন রিপোর্ট</div></div>
</div>
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;"><label class="form-label">শুরুর তারিখ</label><input type="date" name="from" class="form-control" value="{{ $from }}"></div>
            <div class="form-group" style="margin:0;min-width:140px;"><label class="form-label">শেষ তারিখ</label><input type="date" name="to" class="form-control" value="{{ $to }}"></div>
            <div class="form-group" style="margin:0;min-width:140px;"><label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control"><option value="">সব শাখা</option>
                @foreach($branches as $br)<option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>@endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
            <button type="button" onclick="window.print()" class="btn btn-outline" style="margin:0"><i class="fa fa-print"></i> প্রিন্ট</button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">ঋণ কালেকশন</span><strong style="color:var(--primary)">৳{{ number_format($loanCollection->sum('total')) }}</strong></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead><tr><th>তারিখ</th><th>সংখ্যা</th><th>পরিমাণ</th></tr></thead>
                    <tbody>
                    @forelse($loanCollection as $row)
                    <tr><td>{{ $row->date }}</td><td>{{ $row->count }}</td><td>৳{{ number_format($row->total) }}</td></tr>
                    @empty <tr><td colspan="3" style="text-align:center;padding:20px;color:var(--text-light)">কোনো ডেটা নেই</td></tr>
                    @endforelse
                    </tbody>
                    <tfoot><tr><td colspan="2"><strong>মোট</strong></td><td><strong>৳{{ number_format($loanCollection->sum('total')) }}</strong></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">সঞ্চয় কালেকশন</span><strong style="color:var(--secondary)">৳{{ number_format($savingsCollection->sum('total')) }}</strong></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead><tr><th>তারিখ</th><th>সংখ্যা</th><th>পরিমাণ</th></tr></thead>
                    <tbody>
                    @forelse($savingsCollection as $row)
                    <tr><td>{{ $row->date }}</td><td>{{ $row->count }}</td><td>৳{{ number_format($row->total) }}</td></tr>
                    @empty <tr><td colspan="3" style="text-align:center;padding:20px;color:var(--text-light)">কোনো ডেটা নেই</td></tr>
                    @endforelse
                    </tbody>
                    <tfoot><tr><td colspan="2"><strong>মোট</strong></td><td><strong>৳{{ number_format($savingsCollection->sum('total')) }}</strong></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

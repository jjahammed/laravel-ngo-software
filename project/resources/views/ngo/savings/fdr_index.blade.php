@extends('ngo.layouts.app')
@section('page-title', 'এফডিআর (FDR) তালিকা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">এফডিআর (Fixed Deposit Receipt)</div>
        <div class="page-subtitle">মোট {{ $accounts->total() }} টি FDR হিসাব</div>
    </div>
    <a href="{{ route('ngo.savings.fdr.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন FDR খুলুন</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">অনুসন্ধান</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="FDR নং / প্ল্যান কোড / সদস্য নাম">
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\FdrAccount::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.savings.fdr.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>FDR নং</th>
                        <th>প্ল্যান কোড</th>
                        <th>সদস্য</th>
                        <th>ধরন</th>
                        <th>জমার পরিমাণ</th>
                        <th>মেয়াদ</th>
                        <th>পরিপক্কতার তারিখ</th>
                        <th>ম্যাচুরিটি</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($accounts as $acc)
                <tr>
                    <td><strong>{{ $acc->account_number }}</strong></td>
                    <td><code>{{ $acc->plan_code }}</code></td>
                    <td>
                        {{ $acc->member->name ?? '—' }}<br>
                        <small style="color:var(--text-light)">{{ $acc->member->account_number ?? '' }}</small>
                    </td>
                    <td>{{ $acc->account_type === 'joint' ? 'যৌথ' : 'ব্যক্তিগত' }}</td>
                    <td><strong>৳{{ number_format($acc->principal_amount, 2) }}</strong></td>
                    <td>{{ $acc->tenure_label }}</td>
                    <td>{{ $acc->maturity_date?->format('d/m/Y') }}</td>
                    <td>৳{{ number_format($acc->total_maturity, 2) }}</td>
                    <td>
                        @php $statusColors = ['pending'=>'warning','received'=>'info','active'=>'success','matured'=>'purple','closed'=>'secondary','encashed'=>'danger','renewed'=>'info']; @endphp
                        <span class="badge badge-{{ $statusColors[$acc->status] ?? 'secondary' }}">{{ $acc->status_label }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.savings.fdr.show', $acc) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                        <a href="{{ route('ngo.savings.fdr.edit', $acc) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align:center;padding:40px;color:var(--text-light)">কোনো FDR হিসাব নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($accounts->hasPages())
    <div class="card-footer">{{ $accounts->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

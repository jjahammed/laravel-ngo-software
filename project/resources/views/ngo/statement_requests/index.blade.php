@extends('ngo.layouts.app')
@section('page-title', 'স্টেটমেন্ট অনুরোধ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">স্টেটমেন্ট অনুরোধ</div>
        <div class="page-subtitle">মোট {{ $requests->total() }} টি অনুরোধ</div>
    </div>
    <a href="{{ route('ngo.statement_requests.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন অনুরোধ</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">অনুসন্ধান</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="স্টেটমেন্ট নং / সদস্য">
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
            <div class="form-group" style="margin:0;min-width:130px;">
                <label class="form-label">ধরন</label>
                <select name="statement_type" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\StatementRequest::TYPE_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('statement_type') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\StatementRequest::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.statement_requests.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>স্টেটমেন্ট নং</th>
                        <th>সদস্য</th>
                        <th>ধরন</th>
                        <th>শাখা</th>
                        <th>সময়কাল</th>
                        <th>খরচ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($requests as $req)
                <tr>
                    <td><code>{{ $req->statement_number }}</code></td>
                    <td>
                        <strong>{{ $req->member->name ?? '—' }}</strong><br>
                        <small style="color:var(--text-light)">{{ $req->member->account_number ?? '' }}</small>
                    </td>
                    <td>{{ \App\Models\Ngo\StatementRequest::TYPE_LABELS[$req->statement_type] ?? $req->statement_type }}</td>
                    <td>{{ $req->branch->name ?? '—' }}</td>
                    <td>
                        @if($req->from_date || $req->to_date)
                        {{ $req->from_date?->format('d/m/Y') ?? '—' }} — {{ $req->to_date?->format('d/m/Y') ?? '—' }}
                        @else — @endif
                    </td>
                    <td>{{ $req->cost ? '৳' . number_format($req->cost, 2) : '—' }}</td>
                    <td>
                        @php $stColors = ['request'=>'info','received'=>'warning','approved'=>'success','rejected'=>'danger','cancelled'=>'secondary','complete'=>'success']; @endphp
                        <span class="badge badge-{{ $stColors[$req->status] ?? 'secondary' }}">{{ \App\Models\Ngo\StatementRequest::STATUS_LABELS[$req->status] ?? $req->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.statement_requests.show', $req) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-light)">কোনো অনুরোধ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
    <div class="card-footer">{{ $requests->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

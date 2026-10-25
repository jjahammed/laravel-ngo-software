@extends('ngo.layouts.app')
@section('page-title', 'ডকুমেন্ট ব্যবস্থাপনা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">সদস্য ডকুমেন্ট</div>
        <div class="page-subtitle">মোট {{ $documents->total() }} টি ডকুমেন্ট</div>
    </div>
    <a href="{{ route('ngo.documents.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন ডকুমেন্ট</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">অনুসন্ধান</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="ডকুমেন্ট নং / সদস্য">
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
                <input type="text" name="document_type" class="form-control" value="{{ request('document_type') }}" placeholder="NID, Passbook...">
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\MemberDocument::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.documents.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>ডকুমেন্ট নং</th>
                        <th>সদস্য</th>
                        <th>ধরন</th>
                        <th>শাখা</th>
                        <th>তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($documents as $doc)
                <tr>
                    <td><code>{{ $doc->document_number }}</code></td>
                    <td>
                        <strong>{{ $doc->member->name ?? '—' }}</strong><br>
                        <small style="color:var(--text-light)">{{ $doc->member->account_number ?? '' }}</small>
                    </td>
                    <td>{{ $doc->document_type }}</td>
                    <td>{{ $doc->branch->name ?? '—' }}</td>
                    <td>{{ $doc->created_at?->format('d/m/Y') }}</td>
                    <td>
                        @php $stColors = ['pending'=>'warning','verified'=>'success','rejected'=>'danger','archived'=>'secondary','returned'=>'info','transferred'=>'purple']; @endphp
                        <span class="badge badge-{{ $stColors[$doc->status] ?? 'secondary' }}">{{ \App\Models\Ngo\MemberDocument::STATUS_LABELS[$doc->status] ?? $doc->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.documents.show', $doc) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">কোনো ডকুমেন্ট নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($documents->hasPages())
    <div class="card-footer">{{ $documents->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

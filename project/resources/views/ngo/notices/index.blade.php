@extends('ngo.layouts.app')
@section('page-title', 'অভ্যন্তরীণ নোটিশ')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">অভ্যন্তরীণ নোটিশ</div>
        <div class="page-subtitle">মোট {{ $notices->total() }} টি নোটিশ</div>
    </div>
    <a href="{{ route('ngo.notices.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন নোটিশ</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">অনুসন্ধান</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="নোটিশ নং / শিরোনাম">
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
                <select name="notice_type" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\InternalNotice::TYPE_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('notice_type') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="notice_status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\InternalNotice::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('notice_status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.notices.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>নোটিশ নং</th>
                        <th>শিরোনাম</th>
                        <th>ধরন</th>
                        <th>শাখা</th>
                        <th>তারিখ</th>
                        <th>কার্যকর</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($notices as $notice)
                <tr>
                    <td><code>{{ $notice->notice_number }}</code></td>
                    <td><strong>{{ Str::limit($notice->title, 45) }}</strong></td>
                    <td>{{ \App\Models\Ngo\InternalNotice::TYPE_LABELS[$notice->notice_type] ?? $notice->notice_type }}</td>
                    <td>{{ $notice->branch->name ?? 'সকল' }}</td>
                    <td>{{ $notice->notice_date?->format('d/m/Y') }}</td>
                    <td>{{ $notice->effective_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        @php $stColors = ['draft'=>'secondary','published'=>'success','expired'=>'warning','cancelled'=>'danger']; @endphp
                        <span class="badge badge-{{ $stColors[$notice->notice_status] ?? 'secondary' }}">{{ \App\Models\Ngo\InternalNotice::STATUS_LABELS[$notice->notice_status] ?? $notice->notice_status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.notices.show', $notice) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                        <a href="{{ route('ngo.notices.edit', $notice) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-light)">কোনো নোটিশ নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($notices->hasPages())
    <div class="card-footer">{{ $notices->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'সদস্য তালিকা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">সদস্য ব্যবস্থাপনা</div>
        <div class="page-subtitle">মোট {{ $members->total() }} জন সদস্য</div>
    </div>
    <a href="{{ route('ngo.members.create') }}" class="btn btn-primary"><i class="fa fa-user-plus"></i> নতুন সদস্য ভর্তি</a>
</div>

{{-- SEARCH --}}
<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">নাম / একাউন্ট / ফোন / NID</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="খুঁজুন...">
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
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-control">
                    <option value="">সব</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>সক্রিয়</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>স্থগিত</option>
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">KYC</label>
                <select name="kyc_status" class="form-control">
                    <option value="">সব</option>
                    <option value="pending" {{ request('kyc_status') === 'pending' ? 'selected' : '' }}>অপেক্ষমান</option>
                    <option value="verified" {{ request('kyc_status') === 'verified' ? 'selected' : '' }}>যাচাইকৃত</option>
                    <option value="rejected" {{ request('kyc_status') === 'rejected' ? 'selected' : '' }}>প্রত্যাখ্যাত</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.members.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>একাউন্ট নং</th>
                        <th>ছবি</th>
                        <th>নাম</th>
                        <th>ফোন</th>
                        <th>শাখা</th>
                        <th>ভর্তির তারিখ</th>
                        <th>KYC</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($members as $m)
                <tr>
                    <td><a href="{{ route('ngo.members.show', $m) }}" style="font-weight:700;color:var(--primary)">{{ $m->account_number }}</a></td>
                    <td>
                        @if($m->photo)
                            <img src="{{ asset('storage/' . $m->photo) }}" style="width:36px;height:36px;border-radius:50%;object-fit:cover">
                        @else
                            <div style="width:36px;height:36px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;">{{ substr($m->name, 0, 1) }}</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $m->name }}</strong><br>
                        <small style="color:var(--text-light)">{{ $m->father_name ? 'পিতা: ' . $m->father_name : '' }}</small>
                    </td>
                    <td>{{ $m->phone }}</td>
                    <td>{{ $m->branch->name ?? '—' }}</td>
                    <td>{{ $m->join_date?->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $m->kyc_status === 'verified' ? 'success' : ($m->kyc_status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ $m->kyc_status === 'verified' ? 'যাচাই' : ($m->kyc_status === 'rejected' ? 'প্রত্যাখ্যাত' : 'অপেক্ষমান') }}
                        </span>
                    </td>
                    <td><span class="badge badge-{{ $m->status === 'active' ? 'success' : ($m->status === 'suspended' ? 'warning' : 'danger') }}">
                        {{ $m->status === 'active' ? 'সক্রিয়' : ($m->status === 'suspended' ? 'স্থগিত' : 'নিষ্ক্রিয়') }}
                    </span></td>
                    <td>
                        <a href="{{ route('ngo.members.show', $m) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                        <a href="{{ route('ngo.members.edit', $m) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                        @if($m->kyc_status === 'pending')
                        <form action="{{ route('ngo.members.kyc.verify', $m) }}" method="POST" style="display:inline">
                            @csrf
                            <button class="btn btn-success btn-sm" title="KYC যাচাই করুন"><i class="fa fa-check"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--text-light)"><i class="fa fa-users" style="font-size:40px;opacity:.3"></i><br>কোনো সদস্য পাওয়া যায়নি</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($members->hasPages())
    <div class="card-footer">{{ $members->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

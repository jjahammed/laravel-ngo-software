@extends('ngo.layouts.app')
@section('page-title', 'কালেকশন সেন্টার')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">কালেকশন সেন্টার তালিকা</div>
        <div class="page-subtitle">মোট {{ $centers->total() }} টি সেন্টার</div>
    </div>
    <a href="{{ route('ngo.collection.center.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন সেন্টার</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;min-width:140px;">
                <label class="form-label">শাখা</label>
                <select name="branch_id" class="form-control">
                    <option value="">সব শাখা</option>
                    @foreach($branches as $br)
                    <option value="{{ $br->id }}" {{ request('branch_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">ফিল্টার</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>কোড</th>
                        <th>নাম</th>
                        <th>শাখা</th>
                        <th>কালেকশন দিন</th>
                        <th>সময়</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @php $dayLabels = ['saturday'=>'শনিবার','sunday'=>'রবিবার','monday'=>'সোমবার','tuesday'=>'মঙ্গলবার','wednesday'=>'বুধবার','thursday'=>'বৃহস্পতিবার','friday'=>'শুক্রবার']; @endphp
                @forelse($centers as $center)
                <tr>
                    <td><code>{{ $center->code }}</code></td>
                    <td><strong>{{ $center->name }}</strong></td>
                    <td>{{ $center->branch->name ?? '—' }}</td>
                    <td>{{ $dayLabels[$center->collection_day] ?? ($center->collection_day ?? '—') }}</td>
                    <td>{{ $center->collection_time ? substr($center->collection_time, 0, 5) : '—' }}</td>
                    <td><span class="badge badge-{{ $center->status === 'active' ? 'success' : 'secondary' }}">{{ $center->status === 'active' ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span></td>
                    <td>
                        <a href="{{ route('ngo.collection.center.edit', $center) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i> সম্পাদনা</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">কোনো সেন্টার নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($centers->hasPages())
    <div class="card-footer">{{ $centers->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

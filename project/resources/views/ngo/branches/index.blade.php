@extends('ngo.layouts.app')
@section('page-title', 'শাখা ব্যবস্থাপনা')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">শাখা ব্যবস্থাপনা</div>
        <div class="page-subtitle">সকল শাখার তালিকা ও ব্যবস্থাপনা</div>
    </div>
    <a href="{{ route('ngo.branches.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন শাখা</a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>শাখার নাম</th>
                        <th>কোড</th>
                        <th>ফোন</th>
                        <th>ম্যানেজার</th>
                        <th>সদস্য</th>
                        <th>কেন্দ্র</th>
                        <th>সর্বোচ্চ ঋণ সীমা</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($branches as $branch)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $branch->name }}</strong><br><small style="color:var(--text-light)">{{ $branch->address }}</small></td>
                    <td><code>{{ $branch->code }}</code></td>
                    <td>{{ $branch->phone ?? '—' }}</td>
                    <td>{{ $branch->manager_name ?? '—' }}</td>
                    <td>{{ $branch->members_count ?? 0 }}</td>
                    <td>{{ $branch->centers_count ?? 0 }}</td>
                    <td>৳{{ number_format($branch->max_loan_limit) }}</td>
                    <td><span class="badge badge-{{ $branch->status === 'active' ? 'success' : 'danger' }}">{{ $branch->status === 'active' ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span></td>
                    <td>
                        <a href="{{ route('ngo.branches.edit', $branch) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                        <form action="{{ route('ngo.branches.destroy', $branch) }}" method="POST" style="display:inline" onsubmit="return confirm('মুছে ফেলবেন?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10" style="text-align:center;padding:30px;color:var(--text-light)">কোনো শাখা পাওয়া যায়নি</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($branches->hasPages())
    <div class="card-footer">{{ $branches->links() }}</div>
    @endif
</div>
@endsection

@extends('ngo.layouts.app')
@section('page-title', 'স্কিম ও পণ্য সেটআপ')
@section('content')
<div class="page-header">
    <div><div class="page-title">স্কিম/পণ্য সেটআপ</div><div class="page-subtitle">ঋণ, DPS, FDR এবং সঞ্চয়ের হার নির্ধারণ</div></div>
    <a href="{{ route('ngo.settings.scheme.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন স্কিম</a>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr><th>ধরন</th><th>নাম</th><th>কোড</th><th>সুদের হার</th><th>পদ্ধতি</th><th>মেয়াদ</th><th>সর্বোচ্চ পরিমাণ</th><th>স্ট্যাটাস</th><th>অ্যাকশন</th></tr>
                </thead>
                <tbody>
                @forelse($schemes as $sc)
                <tr>
                    <td>
                        @php $typeLabels = ['loan'=>'ঋণ','dps'=>'DPS','fdr'=>'FDR','savings'=>'সঞ্চয়']; @endphp
                        <span class="badge badge-{{ ['loan'=>'danger','dps'=>'info','fdr'=>'purple','savings'=>'success'][$sc->type] ?? 'secondary' }}">{{ $typeLabels[$sc->type] ?? $sc->type }}</span>
                    </td>
                    <td><strong>{{ $sc->name }}</strong></td>
                    <td><code>{{ $sc->code }}</code></td>
                    <td>{{ $sc->interest_rate }}%</td>
                    <td>{{ $sc->interest_method === 'flat' ? 'সমহার' : 'হ্রাসমান' }}</td>
                    <td>{{ $sc->duration_months ? $sc->duration_months . ' মাস' : 'যেকোনো' }}</td>
                    <td>৳{{ number_format($sc->max_amount) }}</td>
                    <td><span class="badge badge-{{ $sc->status === 'active' ? 'success' : 'secondary' }}">{{ $sc->status === 'active' ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span></td>
                    <td><a href="{{ route('ngo.settings.scheme.edit', $sc) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;padding:30px;color:var(--text-light)">কোনো স্কিম পাওয়া যায়নি</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

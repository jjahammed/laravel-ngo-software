@extends('ngo.layouts.app')
@section('page-title', 'ফান্ড ট্রান্সফার')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">ফান্ড ট্রান্সফার তালিকা</div>
        <div class="page-subtitle">শাখার মধ্যে তহবিল স্থানান্তর</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">ট্রান্সফার ইতিহাস</span></div>
        <div class="card-body" style="padding:0;">
            <div class="table-wrap">
                <table class="ngo-table">
                    <thead>
                        <tr>
                            <th>রেফারেন্স</th>
                            <th>থেকে</th>
                            <th>প্রতি</th>
                            <th>পরিমাণ</th>
                            <th>তারিখ</th>
                            <th>স্ট্যাটাস</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($transfers as $t)
                    <tr>
                        <td><code>{{ $t->reference_number }}</code></td>
                        <td>{{ $t->fromBranch->name ?? '—' }}</td>
                        <td>{{ $t->toBranch->name ?? '—' }}</td>
                        <td><strong>৳{{ number_format($t->amount, 2) }}</strong></td>
                        <td>{{ $t->transfer_date?->format('d/m/Y') }}</td>
                        <td><span class="badge badge-success">{{ $t->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-light)">কোনো ট্রান্সফার নেই</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($transfers->hasPages())
        <div class="card-footer">{{ $transfers->links() }}</div>
        @endif
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">নতুন ফান্ড ট্রান্সফার</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.accounting.fund_transfer.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">উৎস শাখা <span style="color:red">*</span></label>
                    <select name="from_branch_id" class="form-control" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">গন্তব্য শাখা <span style="color:red">*</span></label>
                    <select name="to_branch_id" class="form-control" required>
                        <option value="">-- নির্বাচন --</option>
                        @foreach($branches as $br)
                        <option value="{{ $br->id }}">{{ $br->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">পরিমাণ (৳) <span style="color:red">*</span></label>
                    <input type="number" name="amount" class="form-control" min="1" step="0.01" required>
                </div>
                <div class="form-group">
                    <label class="form-label">ট্রান্সফার তারিখ <span style="color:red">*</span></label>
                    <input type="date" name="transfer_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">উদ্দেশ্য</label>
                    <textarea name="purpose" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-exchange-alt"></i> ট্রান্সফার রেকর্ড করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

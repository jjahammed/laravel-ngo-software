@extends('customer.layouts.app')

@section('title', 'স্টেটমেন্ট অনুরোধ')
@section('page-title', 'স্টেটমেন্ট অনুরোধ')

@section('content')
<div class="page-header">
    <div class="page-title">স্টেটমেন্ট অনুরোধ</div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-plus-circle"></i> নতুন অনুরোধ</div></div>
    <div class="card-body">
        <form action="{{ route('customer.statements.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">স্টেটমেন্টের ধরন <span style="color:var(--danger)">*</span></label>
                    <select name="statement_type" class="form-control @error('statement_type') is-invalid @enderror" required>
                        <option value="">— নির্বাচন করুন —</option>
                        @foreach(\App\Models\Ngo\StatementRequest::TYPE_LABELS as $key => $label)
                            <option value="{{ $key }}" {{ old('statement_type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('statement_type')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">শুরুর তারিখ</label>
                    <input type="date" name="from_date" class="form-control" value="{{ old('from_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">শেষ তারিখ</label>
                    <input type="date" name="to_date" class="form-control" value="{{ old('to_date') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">মন্তব্য</label>
                <textarea name="remarks" class="form-control" placeholder="অতিরিক্ত তথ্য (ঐচ্ছিক)">{{ old('remarks') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> অনুরোধ জমা দিন</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-list"></i> আমার অনুরোধসমূহ</div></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>নম্বর</th>
                    <th>ধরন</th>
                    <th>সময়কাল</th>
                    <th>অনুরোধের তারিখ</th>
                    <th>অবস্থা</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $r)
                <tr>
                    <td><strong>{{ $r->statement_number }}</strong></td>
                    <td>{{ \App\Models\Ngo\StatementRequest::TYPE_LABELS[$r->statement_type] ?? $r->statement_type }}</td>
                    <td>
                        @if($r->from_date || $r->to_date)
                            {{ optional($r->from_date)->format('d M, Y') ?? '...' }} — {{ optional($r->to_date)->format('d M, Y') ?? '...' }}
                        @else — @endif
                    </td>
                    <td>{{ $r->created_at ? $r->created_at->format('d M, Y') : '—' }}</td>
                    <td>
                        @php
                            $st = $r->status;
                            $cls = in_array($st, ['approved','complete','received']) ? 'success' : (in_array($st, ['rejected','cancelled']) ? 'danger' : 'warning');
                        @endphp
                        <span class="badge badge-{{ $cls }}">{{ \App\Models\Ngo\StatementRequest::STATUS_LABELS[$st] ?? $st }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:var(--text-light);padding:24px">কোনো অনুরোধ নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div class="card-footer">{{ $requests->links() }}</div>
    @endif
</div>
@endsection

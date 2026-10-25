@extends('customer.layouts.app')

@section('title', 'অভিযোগ')
@section('page-title', 'অভিযোগ')

@section('content')
<div class="page-header">
    <div class="page-title">অভিযোগ ও সহায়তা</div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-plus-circle"></i> নতুন অভিযোগ</div></div>
    <div class="card-body">
        <form action="{{ route('customer.complaints.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">বিষয় <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required>
                    @error('subject')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">ক্যাটাগরি</label>
                    <input type="text" name="complaint_category" class="form-control" value="{{ old('complaint_category') }}" placeholder="যেমন: সঞ্চয়, ঋণ, সেবা">
                </div>
                <div class="form-group">
                    <label class="form-label">অগ্রাধিকার <span style="color:var(--danger)">*</span></label>
                    <select name="priority" class="form-control @error('priority') is-invalid @enderror" required>
                        @foreach(\App\Models\Ngo\SupportTicket::PRIORITY_LABELS as $key => $label)
                            <option value="{{ $key }}" {{ old('priority', 'medium') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('priority')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">বিবরণ <span style="color:var(--danger)">*</span></label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" required placeholder="আপনার অভিযোগ বিস্তারিত লিখুন">{{ old('description') }}</textarea>
                @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-paper-plane"></i> অভিযোগ জমা দিন</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><div class="card-title"><i class="fa fa-list"></i> আমার অভিযোগসমূহ</div></div>
    <div class="table-wrap">
        <table class="ngo-table">
            <thead>
                <tr>
                    <th>টিকিট নম্বর</th>
                    <th>বিষয়</th>
                    <th>অগ্রাধিকার</th>
                    <th>তারিখ</th>
                    <th>অবস্থা</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $t)
                <tr>
                    <td><strong>{{ $t->ticket_number }}</strong></td>
                    <td>{{ $t->subject }}</td>
                    <td>
                        @php $pcls = $t->priority === 'emergency' ? 'danger' : ($t->priority === 'high' ? 'warning' : 'secondary'); @endphp
                        <span class="badge badge-{{ $pcls }}">{{ \App\Models\Ngo\SupportTicket::PRIORITY_LABELS[$t->priority] ?? $t->priority }}</span>
                    </td>
                    <td>{{ optional($t->complaint_date)->format('d M, Y') ?? optional($t->created_at)->format('d M, Y') }}</td>
                    <td>
                        @php $scls = in_array($t->ticket_status, ['resolved','closed']) ? 'success' : ($t->ticket_status === 'rejected' ? 'danger' : 'warning'); @endphp
                        <span class="badge badge-{{ $scls }}">{{ \App\Models\Ngo\SupportTicket::STATUS_LABELS[$t->ticket_status] ?? $t->ticket_status }}</span>
                    </td>
                    <td><a href="{{ route('customer.complaints.show', $t->id) }}" class="btn btn-outline btn-sm">বিস্তারিত</a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:var(--text-light);padding:24px">কোনো অভিযোগ নেই</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tickets->hasPages())
    <div class="card-footer">{{ $tickets->links() }}</div>
    @endif
</div>
@endsection

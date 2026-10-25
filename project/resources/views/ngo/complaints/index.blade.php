@extends('ngo.layouts.app')
@section('page-title', 'অভিযোগ/সাপোর্ট')
@section('content')
<div class="page-header">
    <div>
        <div class="page-title">অভিযোগ ও সাপোর্ট টিকেট</div>
        <div class="page-subtitle">মোট {{ $tickets->total() }} টি টিকেট</div>
    </div>
    <a href="{{ route('ngo.complaints.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> নতুন অভিযোগ</a>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:14px 20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div class="form-group" style="margin:0;flex:1;min-width:180px;">
                <label class="form-label">অনুসন্ধান</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="টিকেট নং / নাম / মোবাইল">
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
                <label class="form-label">স্ট্যাটাস</label>
                <select name="ticket_status" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\SupportTicket::STATUS_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('ticket_status') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="margin:0;min-width:120px;">
                <label class="form-label">অগ্রাধিকার</label>
                <select name="priority" class="form-control">
                    <option value="">সব</option>
                    @foreach(\App\Models\Ngo\SupportTicket::PRIORITY_LABELS as $k => $l)
                    <option value="{{ $k }}" {{ request('priority') === $k ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="margin:0">খুঁজুন</button>
            <a href="{{ route('ngo.complaints.index') }}" class="btn btn-outline" style="margin:0">রিসেট</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body" style="padding:0;">
        <div class="table-wrap">
            <table class="ngo-table">
                <thead>
                    <tr>
                        <th>টিকেট নং</th>
                        <th>গ্রাহক</th>
                        <th>বিষয়</th>
                        <th>শাখা</th>
                        <th>অগ্রাধিকার</th>
                        <th>তারিখ</th>
                        <th>স্ট্যাটাস</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($tickets as $ticket)
                <tr>
                    <td><code>{{ $ticket->ticket_number }}</code></td>
                    <td>
                        <strong>{{ $ticket->customer_name }}</strong><br>
                        <small style="color:var(--text-light)">{{ $ticket->mobile_number }}</small>
                    </td>
                    <td>{{ Str::limit($ticket->subject, 40) }}</td>
                    <td>{{ $ticket->branch->name ?? '—' }}</td>
                    <td>
                        @php $priColors = ['low'=>'secondary','medium'=>'info','high'=>'warning','emergency'=>'danger']; @endphp
                        <span class="badge badge-{{ $priColors[$ticket->priority] ?? 'secondary' }}">{{ \App\Models\Ngo\SupportTicket::PRIORITY_LABELS[$ticket->priority] ?? $ticket->priority }}</span>
                    </td>
                    <td>{{ $ticket->complaint_date?->format('d/m/Y') }}</td>
                    <td>
                        @php $stColors = ['open'=>'info','pending'=>'warning','under_investigation'=>'purple','in_progress'=>'info','resolved'=>'success','closed'=>'secondary','rejected'=>'danger']; @endphp
                        <span class="badge badge-{{ $stColors[$ticket->ticket_status] ?? 'secondary' }}">{{ \App\Models\Ngo\SupportTicket::STATUS_LABELS[$ticket->ticket_status] ?? $ticket->ticket_status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('ngo.complaints.show', $ticket) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                        <a href="{{ route('ngo.complaints.edit', $ticket) }}" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--text-light)">কোনো টিকেট নেই</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($tickets->hasPages())
    <div class="card-footer">{{ $tickets->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

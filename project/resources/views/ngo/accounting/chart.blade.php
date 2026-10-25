@extends('ngo.layouts.app')
@section('page-title', 'চার্ট অফ অ্যাকাউন্টস')
@section('content')
<div class="page-header">
    <div><div class="page-title">চার্ট অফ অ্যাকাউন্টস (Chart of Accounts)</div></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">অ্যাকাউন্ট ট্রি</span></div>
        <div class="card-body">
            @php
            $typeLabels = ['asset'=>'সম্পদ','liability'=>'দায়','income'=>'আয়','expense'=>'ব্যয়','equity'=>'মূলধন'];
            @endphp
            @forelse($heads as $head)
            <div style="margin-bottom:16px;">
                <div style="font-weight:700;color:var(--primary);margin-bottom:6px;">
                    <i class="fa fa-folder"></i> {{ $typeLabels[$head->type] ?? $head->type }} — {{ $head->code }} {{ $head->name }}
                </div>
                @foreach($head->children as $child)
                <div style="padding:6px 0 6px 20px;border-left:2px solid var(--border);margin-left:8px;font-size:13px;">
                    <code>{{ $child->code }}</code> {{ $child->name }}
                    @if($child->children->count())
                    @foreach($child->children as $sub)
                    <div style="padding:4px 0 4px 16px;color:var(--text-light);font-size:12px;">
                        <code>{{ $sub->code }}</code> {{ $sub->name }}
                    </div>
                    @endforeach
                    @endif
                </div>
                @endforeach
            </div>
            @empty
            <p style="text-align:center;padding:30px;color:var(--text-light)">কোনো অ্যাকাউন্ট হেড নেই</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">নতুন অ্যাকাউন্ট হেড যোগ করুন</span></div>
        <div class="card-body">
            <form action="{{ route('ngo.accounting.chart.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">অ্যাকাউন্ট ধরন <span style="color:red">*</span></label>
                    <select name="type" class="form-control" required>
                        @foreach($typeLabels as $v => $l)
                        <option value="{{ $v }}" {{ old('type') === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">প্যারেন্ট হেড (ঐচ্ছিক)</label>
                    <select name="parent_id" class="form-control">
                        <option value="">-- মূল হেড --</option>
                        @foreach($heads as $head)
                        <option value="{{ $head->id }}" {{ old('parent_id') == $head->id ? 'selected' : '' }}>{{ $head->code }} — {{ $head->name }}</option>
                        @foreach($head->children as $child)
                        <option value="{{ $child->id }}" {{ old('parent_id') == $child->id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $child->code }} — {{ $child->name }}</option>
                        @endforeach
                        @endforeach
                    </select>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">কোড <span style="color:red">*</span></label>
                        <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">নাম <span style="color:red">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> হেড যোগ করুন</button>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.load')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@endsection

@section('content')
<div class="adm-form">
    @include('includes.admin.form-both')

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <p class="adm-form__hint">এডমিন: <strong>{{ $data->name }}</strong> — তথ্য পরিবর্তন করুন। পাসওয়ার্ড খালি রাখলে আগেরটাই থাকবে।</p>

    <form id="geniusformdata" action="{{ route('admin.administator.update', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="adm-form__grid">
            <div class="adm-form__field">
                <label>নাম *</label>
                <input type="text" class="input-field" name="name" placeholder="এডমিনের নাম" required value="{{ $data->name }}">
            </div>

            <div class="adm-form__field">
                <label>ইমেইল *</label>
                <input type="email" class="input-field" name="email" placeholder="example@mail.com" required value="{{ $data->email }}">
            </div>

            <div class="adm-form__field">
                <label>ফোন *</label>
                <input type="text" class="input-field" name="phone" placeholder="01XXXXXXXXX" required value="{{ $data->phone }}">
            </div>

            <div class="adm-form__field adm-form__field--full adm-form__field--select">
                <label>রোল (অধিকার) *</label>
                <select name="role_id" class="input-field adm-select" required>
                    @foreach ($roles as $item)
                        <option {{ (int) $item->id === (int) $data->role_id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                <small>বর্তমান রোল: {{ optional($data->role)->name ?: '—' }}</small>
            </div>

            <div class="adm-form__field adm-form__field--full">
                <label>নতুন পাসওয়ার্ড</label>
                <input type="password" class="input-field" name="password" placeholder="শুধু পরিবর্তন করতে চাইলে লিখুন" value="">
                <small>খালি রাখলে পুরনো পাসওয়ার্ডই থাকবে</small>
            </div>
        </div>

        <div class="adm-form__actions">
            <button class="adm-form__submit adm-form__submit--edit addProductSubmit-btn" type="submit">আপডেট করুন</button>
        </div>
    </form>
</div>
@endsection

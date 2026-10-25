@extends('layouts.load')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@endsection

@section('content')
<div class="adm-form">
    @include('includes.admin.form-both')

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <form id="geniusformdata" action="{{ route('admin.administator.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="adm-form__grid">
            <div class="adm-form__field">
                <label>নাম *</label>
                <input type="text" class="input-field" name="name" placeholder="এডমিনের নাম লিখুন" required value="">
            </div>

            <div class="adm-form__field">
                <label>ইমেইল *</label>
                <input type="email" class="input-field" name="email" placeholder="example@mail.com" required value="">
            </div>

            <div class="adm-form__field">
                <label>ফোন *</label>
                <input type="text" class="input-field" name="phone" placeholder="01XXXXXXXXX" required value="">
            </div>

            <div class="adm-form__field adm-form__field--full adm-form__field--select">
                <label>রোল (অধিকার) *</label>
                <select name="role_id" class="input-field adm-select" required>
                    <option value="" disabled selected>— রোল নির্বাচন করুন —</option>
                    @foreach ($roles as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
                <small>এডমিন কোন অধিকার পাবে তা এখান থেকে বেছে নিন</small>
            </div>

            <div class="adm-form__field adm-form__field--full">
                <label>পাসওয়ার্ড *</label>
                <input type="password" class="input-field" name="password" placeholder="নতুন পাসওয়ার্ড" required value="">
                <small>কমপক্ষে ৬ অক্ষরের হতে হবে</small>
            </div>
        </div>

        <div class="adm-form__actions">
            <button class="adm-form__submit addProductSubmit-btn" type="submit">এডমিন তৈরি করুন</button>
        </div>
    </form>
</div>
@endsection

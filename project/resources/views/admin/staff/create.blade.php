@extends('layouts.load')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@endsection

@section('content')
<div class="adm-form">
    @include('includes.admin.form-both')

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <form id="geniusformdata" action="{{ route('admin.staff.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="adm-form__photo adm-form__field--full">
            <label>প্রোফাইল ছবি</label>
            <div class="img-upload">
                <div id="image-preview" class="img-preview" style="background: url({{ asset('assets/images/noimage.png') }});">
                    <label for="image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i> ছবি আপলোড</label>
                    <input type="file" name="photo" class="img-upload" id="image-upload" accept="image/*">
                </div>
            </div>
            <small>JPG, PNG বা GIF — সর্বোচ্চ ২MB</small>
        </div>

        <div class="adm-form__grid">
            <div class="adm-form__field">
                <label>নাম *</label>
                <input type="text" class="input-field" name="name" placeholder="ইউজারের নাম লিখুন" required value="">
            </div>

            <div class="adm-form__field">
                <label>ইমেইল *</label>
                <input type="email" class="input-field" name="email" placeholder="example@mail.com" required value="">
            </div>

            <div class="adm-form__field">
                <label>ফোন *</label>
                <input type="text" class="input-field" name="phone" placeholder="01XXXXXXXXX" required value="">
            </div>

            <div class="adm-form__field">
                <label>পদবি *</label>
                <input type="text" class="input-field" name="designation" placeholder="যেমন: রিপোর্টার, সম্পাদক" required value="">
            </div>

            <div class="adm-form__field adm-form__field--full">
                <label>পাসওয়ার্ড *</label>
                <input type="password" class="input-field" name="password" placeholder="নতুন পাসওয়ার্ড" required value="">
                <small>কমপক্ষে ৬ অক্ষরের হতে হবে</small>
            </div>
        </div>

        <div class="adm-form__actions">
            <button class="adm-form__submit addProductSubmit-btn" type="submit">ইউজার তৈরি করুন</button>
        </div>
    </form>
</div>
@endsection

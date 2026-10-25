@extends('layouts.load')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@endsection

@section('content')
<div class="adm-form">
    @include('includes.admin.form-both')

    <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

    <p class="adm-form__hint">ইউজার: <strong>{{ $data->name }}</strong> — তথ্য পরিবর্তন করুন। ছবি বদলাতে চাইলে নতুন আপলোড করুন।</p>

    <form id="geniusformdata" action="{{ route('admin.staff.update', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="adm-form__photo adm-form__field--full">
            <label>প্রোফাইল ছবি</label>
            <div class="img-upload">
                <div id="image-preview" class="img-preview" style="background: url({{ $data->photo ? asset('assets/images/admin/'.$data->photo) : asset('assets/images/noimage.png') }});">
                    <label for="image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i> ছবি পরিবর্তন</label>
                    <input type="file" name="photo" class="img-upload" id="image-upload" accept="image/*">
                </div>
            </div>
            <small>নতুন ছবি আপলোড না করলে আগের ছবিই থাকবে</small>
        </div>

        <div class="adm-form__grid">
            <div class="adm-form__field">
                <label>নাম *</label>
                <input type="text" class="input-field" name="name" placeholder="ইউজারের নাম" required value="{{ $data->name }}">
            </div>

            <div class="adm-form__field">
                <label>ইমেইল *</label>
                <input type="email" class="input-field" name="email" placeholder="example@mail.com" required value="{{ $data->email }}">
            </div>

            <div class="adm-form__field">
                <label>ফোন *</label>
                <input type="text" class="input-field" name="phone" placeholder="01XXXXXXXXX" required value="{{ $data->phone }}">
            </div>

            <div class="adm-form__field">
                <label>পদবি *</label>
                <input type="text" class="input-field" name="designation" placeholder="যেমন: রিপোর্টার, সম্পাদক" required value="{{ $data->designation }}">
            </div>
        </div>

        <div class="adm-form__actions">
            <button class="adm-form__submit adm-form__submit--edit addProductSubmit-btn" type="submit">আপডেট করুন</button>
        </div>
    </form>
</div>
@endsection

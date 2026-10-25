@extends('layouts.admin')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@include('admin.role.partials.role-pro-styles')
@endsection

@section('content')
<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">রোল সম্পাদনা</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.role.index') }}">রোল তালিকা</a></li>
                    <li>সম্পাদনা</li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="adm-hero">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-edit"></i></div>
            <div class="adm-hero__text">
                <h1>রোল সম্পাদনা: {{ $data->name }}</h1>
                <p>রোলের নাম ও অধিকার পরিবর্তন করুন। সংরক্ষণ করলে এই রোলযুক্ত এডমিনদের অ্যাক্সেস আপডেট হবে।</p>
            </div>
        </div>
        <a href="{{ route('admin.role.index') }}" class="adm-add-btn" style="background:linear-gradient(135deg,#475569,#334155);">
            <i class="fas fa-arrow-left"></i> তালিকায় ফিরুন
        </a>
    </div>

    <div class="adm-panel role-form-panel">
        <div class="role-form-panel__head">
            <h3><i class="fas fa-shield-alt"></i> রোল তথ্য ও অধিকার</h3>
        </div>
        <div class="role-form-panel__body">
            <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->admin_loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

            <p class="adm-form__hint">বর্তমান রোল: <strong>{{ $data->name }}</strong></p>

            <form id="geniusform" action="{{ route('admin.role.update', $data->id) }}" method="POST">
                @csrf

                <div class="adm-form__field adm-form__field--full">
                    <label>রোলের নাম *</label>
                    <input type="text" class="input-field" name="name" placeholder="রোলের নাম" required value="{{ $data->name }}">
                </div>

                <div class="adm-form__field adm-form__field--full" style="margin-top:20px;">
                    <label>অধিকার (Permissions) *</label>
                    <small style="margin-bottom:10px;">প্রয়োজন অনুযায়ী মডিউল চালু/বন্ধ করুন</small>
                    @include('admin.role.partials.permissions', ['values' => $values])
                </div>

                <div class="adm-form__actions">
                    <button class="adm-form__submit adm-form__submit--edit addProductSubmit-btn" type="submit">আপডেট করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

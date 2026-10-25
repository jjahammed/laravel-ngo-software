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
                <h4 class="heading">নতুন রোল যোগ করুন</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.role.index') }}">রোল তালিকা</a></li>
                    <li>নতুন রোল</li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="adm-hero">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-plus-circle"></i></div>
            <div class="adm-hero__text">
                <h1>নতুন রোল তৈরি করুন</h1>
                <p>রোলের নাম দিন এবং কোন কোন মডিউলে অ্যাক্সেস দিতে চান তা নির্বাচন করুন।</p>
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

            <form id="geniusform" action="{{ route('admin.role.store') }}" method="POST">
                @csrf

                <div class="adm-form__field adm-form__field--full">
                    <label>রোলের নাম *</label>
                    <input type="text" class="input-field" name="name" placeholder="যেমন: সম্পাদক, রিপোর্টার" required value="">
                    <small>এডমিন তৈরির সময় এই নাম দেখাবে</small>
                </div>

                <div class="adm-form__field adm-form__field--full" style="margin-top:20px;">
                    <label>অধিকার (Permissions) *</label>
                    <small style="margin-bottom:10px;">যে মডিউলে প্রবেশ দিতে চান সেগুলো চালু করুন</small>
                    @include('admin.role.partials.permissions')
                </div>

                <div class="adm-form__actions">
                    <button class="adm-form__submit addProductSubmit-btn" type="submit">রোল তৈরি করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

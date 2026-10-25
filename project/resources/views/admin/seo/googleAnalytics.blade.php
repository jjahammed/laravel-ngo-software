@extends('layouts.admin')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@include('admin.seo.partials.seo-pro-styles')
@endsection

@section('content')
<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">Google Analytics</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="javascript:;">SEO টুলস</a></li>
                    <li><a href="{{ route('seo.google.analytics') }}">Google Analytics</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')
    @include('includes.admin.flash-message')

    <div class="adm-hero">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fab fa-google"></i></div>
            <div class="adm-hero__text">
                <h1>Google Analytics সেটআপ</h1>
                <p>Google Analytics থেকে পাওয়া ট্র্যাকিং কোড (script tag) এখানে 붙ান। সেভ করলে সাইটের সব পেইজে ভিজিটর ট্র্যাক হবে।</p>
            </div>
        </div>
    </div>

    <div class="adm-panel seo-form-panel">
        <div class="seo-form-panel__head">
            <h3><i class="fas fa-chart-line"></i> Analytics ট্র্যাকিং কোড</h3>
        </div>
        <div class="seo-form-panel__body">
            <div class="gocover" style=""></div>

            <form id="geniusform" action="{{ route('seo.update') }}" method="POST">
                @csrf

                <div class="adm-form__field adm-form__field--full">
                    <label>Google Analytics কোড *</label>
                    <textarea name="google_analytics" class="input-field seo-textarea" placeholder="<!-- Google tag (gtag.js) --> ...">{{ $data->google_analytics }}</textarea>
                    <small>Google Analytics 4 (GA4) বা Universal Analytics-এর সম্পূর্ণ script কোড এখানে পেস্ট করুন।</small>
                </div>

                <div class="adm-form__hint" style="margin-top:18px;">
                    <strong>নির্দেশনা:</strong>
                    <ul class="seo-note-list mb-0 mt-2">
                        <li>Google Analytics → Admin → Data Streams → Web → Tagging instructions থেকে কোড কপি করুন</li>
                        <li>শুধু <code>&lt;script&gt;</code> অংশটি পেস্ট করুন — পুরো HTML পেইজ নয়</li>
                        <li>সেভের পর সাইটের ফ্রন্টএন্ডে কোড স্বয়ংক্রিয়ভাবে লোড হবে</li>
                    </ul>
                </div>

                <div class="adm-form__actions">
                    <button class="adm-form__submit addProductSubmit-btn" type="submit">সংরক্ষণ করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

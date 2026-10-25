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
                <h4 class="heading">মেটা ট্যাগ</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="javascript:;">SEO টুলস</a></li>
                    <li><a href="{{ route('seo.meta.keywords') }}">মেটা ট্যাগ</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')
    @include('includes.admin.flash-message')

    <div class="adm-hero">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-tags"></i></div>
            <div class="adm-hero__text">
                <h1>মেটা ট্যাগ সেটিংস</h1>
                <p>সাইটের হোমপেইজ Google ও সোশ্যাল মিডিয়ায় কীভাবে দেখাবে তা নিয়ন্ত্রণ করে Meta Description ও Meta Keywords। সঠিকভাবে লিখলে সার্চ র‍্যাঙ্কিং ভালো হয়।</p>
            </div>
        </div>
    </div>

    <div class="adm-panel seo-form-panel">
        <div class="seo-form-panel__head">
            <h3><i class="fas fa-search"></i> SEO মেটা তথ্য</h3>
        </div>
        <div class="seo-form-panel__body">
            <div class="gocover" style=""></div>

            <form id="geniusform" action="{{ route('seo.update') }}" method="POST">
                @csrf

                <div class="adm-form__field adm-form__field--full">
                    <label>Meta Description *</label>
                    <textarea name="meta_description" class="input-field seo-textarea" rows="5" placeholder="সাইটের সংক্ষিপ্ত বর্ণনা (১৫০–১৬০ অক্ষর ভালো)">{{ $data->meta_description }}</textarea>
                    <small>Google সার্চ রেজাল্টে সাইটের নিচে যে বর্ণনা দেখায় — সংক্ষিপ্ত, আকর্ষণীয় ও বাংলায় লিখুন।</small>
                </div>

                <div class="adm-form__field adm-form__field--full" style="margin-top:20px;">
                    <label>Meta Keywords *</label>
                    <textarea name="meta_keys" class="input-field seo-textarea" rows="5" placeholder="keyword1, keyword2, keyword3">{{ $data->meta_keys }}</textarea>
                    <small>কমা (,) দিয়ে আলাদা করুন। যেমন: বাংলা নিউজ, দৈনিক সংবাদ, সর্বশেষ খবর</small>
                </div>

                <div class="adm-form__hint" style="margin-top:18px;">
                    <strong>টিপ:</strong>
                    <ul class="seo-note-list mb-0 mt-2">
                        <li>Meta Description ১৫০–১৬০ অক্ষরের মধ্যে রাখলে Google-এ ভালো দেখায়</li>
                        <li>Keywords ৫–১০টি relevant শব্দ/বাক্যাংশ হলেই যথেষ্ট</li>
                        <li>প্রতিটি পোস্টের নিজস্ব meta থাকতে পারে — এটি সাইটের গ্লোবাল/default সেটিং</li>
                    </ul>
                </div>

                <div class="adm-form__actions">
                    <button class="adm-form__submit adm-form__submit--edit addProductSubmit-btn" type="submit">আপডেট করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

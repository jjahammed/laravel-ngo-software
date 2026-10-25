@extends('layouts.admin')

@section('styles')
@include('admin.administrator.partials.adm-pro-styles')
@include('admin.generalsettings.partials.sitemap-pro-styles')
@endsection

@section('content')
@php
    $sitemapItems = [
        [
            'icon' => 'fas fa-sitemap',
            'title' => 'সব সাইটম্যাপ',
            'desc' => 'মূল sitemap index — Google Search Console-এ এটি সাবমিট করুন',
            'url' => route('sitemap.index'),
        ],
        [
            'icon' => 'fas fa-newspaper',
            'title' => 'পোস্ট সাইটম্যাপ',
            'desc' => 'সব প্রকাশিত নিউজ/আর্টিকেল',
            'url' => route('sitemap.posts'),
        ],
        [
            'icon' => 'fas fa-folder',
            'title' => 'ক্যাটাগরি সাইটম্যাপ',
            'desc' => 'প্রধান ক্যাটাগরি পেইজ',
            'url' => route('sitemap.categories'),
        ],
        [
            'icon' => 'fas fa-folder-open',
            'title' => 'সাব-ক্যাটাগরি সাইটম্যাপ',
            'desc' => 'উপ-ক্যাটাগরি পেইজ',
            'url' => route('sitemap.subcategories'),
        ],
    ];
@endphp

<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">সাইটম্যাপ</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.sitemap.all') }}">সাইটম্যাপ</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-error')
    @include('includes.admin.form-success')

    <div class="adm-hero">
        <div class="adm-hero__left">
            <div class="adm-hero__icon"><i class="fas fa-sitemap"></i></div>
            <div class="adm-hero__text">
                <h1>সাইটম্যাপ ম্যানেজ করুন</h1>
                <p>Google ও অন্যান্য সার্চ ইঞ্জিন আপনার সাইটের পেইজ খুঁজে পেতে সাইটম্যাপ ব্যবহার করে। নিচ থেকে XML লিংক দেখুন বা নতুন ট্যাবে খুলুন।</p>
            </div>
        </div>
        <a href="{{ route('sitemap.index') }}" target="_blank" class="adm-add-btn">
            <i class="fas fa-external-link-alt"></i> মূল সাইটম্যাপ দেখুন
        </a>
    </div>

    <div class="adm-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title">
                <i class="fas fa-list"></i>
                সাইটম্যাপ তালিকা
            </h3>
        </div>
        <div class="adm-panel__body">
            <div class="table-responsiv px-3 pb-3">
                <table id="sitemap-table" class="table table-hover w-100" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ধরন</th>
                            <th>XML লিংক</th>
                            <th>কাজ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sitemapItems as $item)
                            <tr>
                                <td>
                                    <div class="sitemap-title">
                                        <i class="{{ $item['icon'] }}"></i>
                                        <div>
                                            <div>{{ $item['title'] }}</div>
                                            <small class="text-muted">{{ $item['desc'] }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ $item['url'] }}" target="_blank" class="sitemap-url">{{ url($item['url']) }}</a>
                                </td>
                                <td>
                                    <div class="action-list">
                                        <a href="{{ $item['url'] }}" target="_blank" class="sitemap-view">
                                            <i class="fas fa-eye"></i> দেখুন
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-3 pb-3">
                <p class="adm-form__hint mb-0">
                    <strong>টিপ:</strong> Google Search Console-এ <code>{{ url(route('sitemap.index')) }}</code> লিংকটি সাবমিট করুন। সাইটম্যাপ স্বয়ংক্রিয়ভাবে আপডেট হয় যখন নতুন পোস্ট বা ক্যাটাগরি যোগ হয়।
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

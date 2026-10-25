@extends('layouts.admin')

@section('styles')
@include('admin.generalsettings.partials.gs-pro-styles')
@include('admin.subscriber.partials.newsletter-pro-styles')
@endsection

@section('content')
@php
    $subscriberCount = $subscriberCount ?? \App\Models\Subscriber::count();
    $smtpOn = isset($gs) && (int) $gs->is_smtp === 1;
@endphp

<div class="content-area gs-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">ইমেইল পাঠান</h4>
                <ul class="links">
                    <li><a href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a></li>
                    <li><a href="{{ route('admin.subscriber.index') }}">নিউজলেটার</a></li>
                    <li><a href="{{ route('admin.subscriber.email') }}">ইমেইল পাঠান</a></li>
                </ul>
            </div>
        </div>
    </div>

    @include('includes.admin.form-both')

    <div class="gs-hero gs-hero--newsletter">
        <div class="gs-hero__left">
            <div class="gs-hero__icon"><i class="fas fa-paper-plane"></i></div>
            <div class="gs-hero__text">
                <h1>সাবস্ক্রাইবারদের ইমেইল পাঠান</h1>
                <p>নিউজলেটারে সাবস্ক্রাইব করা সব ইমেইলে একসাথে মেসেজ পাঠান। বিষয় ও বডি লিখে পাঠান বাটনে ক্লিক করুন।</p>
            </div>
        </div>
        <div class="gs-hero__stats">
            <div class="gs-stat">
                <span>মোট সাবস্ক্রাইবার</span>
                <strong>{{ $subscriberCount }} জন</strong>
            </div>
            <div class="gs-stat">
                <span>SMTP</span>
                <strong>{{ $smtpOn ? 'চালু' : 'বন্ধ' }}</strong>
            </div>
        </div>
    </div>

    <div class="gocover" style=""></div>

    <div class="gs-wrap">
        <form id="geniusform" action="{{ route('admin.subscriber.sendemail') }}" method="POST">
            @csrf

            <div class="gs-card">
                <div class="gs-card__head">
                    <div class="gs-card__title-wrap">
                        <div class="gs-card__icon gs-card__icon--newsletter"><i class="fas fa-envelope-open-text"></i></div>
                        <div>
                            <h3 class="gs-card__title">গ্রুপ ইমেইল কম্পোজ</h3>
                            <p class="gs-card__desc">এই মেইল {{ $subscriberCount }} জন সাবস্ক্রাইবারের কাছে যাবে</p>
                        </div>
                    </div>
                </div>

                <div class="gs-card__body">
                    @if (!$smtpOn)
                        <div class="nl-tip nl-tip--warn">
                            <strong>SMTP বন্ধ আছে:</strong> ইমেইল পাঠাতে আগে
                            <a href="{{ route('admin.email.config') }}">SMTP সেটিংস</a>
                            থেকে SMTP চালু করুন।
                        </div>
                    @endif

                    @if ($subscriberCount < 1)
                        <div class="nl-tip nl-tip--warn">
                            <strong>কোনো সাবস্ক্রাইবার নেই।</strong> ইমেইল পাঠানোর আগে কমপক্ষে একজন সাবস্ক্রাইবার থাকতে হবে।
                        </div>
                    @endif

                    <div class="gs-field">
                        <label>ইমেইল বিষয় (Subject) *</label>
                        <input type="text" name="subject" placeholder="যেমন: আজকের শীর্ষ সংবাদ" required value="">
                        <small>প্রাপকের ইনবক্সে যে শিরোনাম দেখাবে</small>
                    </div>

                    <div class="gs-field">
                        <label>ইমেইল বডি (Body) *</label>
                        <div class="nl-editor-wrap">
                            <textarea class="nic-edit" name="body" placeholder="ইমেইলের মূল লেখা এখানে লিখুন..."></textarea>
                        </div>
                        <small>HTML ফরম্যাটিং ব্যবহার করতে পারেন — এডিটর টুলবার থেকে</small>
                    </div>

                    <div class="nl-tip nl-tip--info">
                        <strong>নোট:</strong> একবার পাঠালে সব সাবস্ক্রাইবারের কাছে মেইল যাবে। পাঠানোর আগে বিষয় ও বডি ভালোভাবে চেক করুন।
                    </div>
                </div>
            </div>

            <div class="gs-foot">
                <button type="submit" class="gs-save gs-save--newsletter addProductSubmit-btn" {{ $subscriberCount < 1 ? 'disabled' : '' }}>
                    <i class="fas fa-paper-plane"></i> {{ $subscriberCount }} জনকে ইমেইল পাঠান
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

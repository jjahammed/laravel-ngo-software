@extends('layouts.front')

@section('meta')
    <title>{{ __('প্রতিনিধির তালিকা') }}</title>
    <meta property="og:title" content="{{ __('প্রতিনিধির তালিকা') }}" />
@endsection

@section('contents')

@include('frontend.partials.reporters-page-styles')

@php
    $totalReporters = $reporters->count();
@endphp

<section class="reporters-page">
    <div class="container reporters-page__inner">
        <div class="reporters-page__hero">
            <div class="reporters-page__hero-top">
                <div class="reporters-page__hero-brand">
                    <span class="reporters-page__hero-icon"><i class="las la-user-edit"></i></span>
                    <div>
                        <h1 class="reporters-page__hero-title">{{ __('প্রতিনিধির তালিকা') }}</h1>
                        <p class="reporters-page__hero-sub">আমাদের সংবাদ পরিবারের প্রতিনিধি ও সাংবাদিকদের পরিচিতি</p>
                    </div>
                </div>
                <a href="{{ route('frontend.index') }}" class="reporters-page__home-btn">
                    <i class="las la-home"></i> {{ __('প্রচ্ছদ') }}
                </a>
            </div>
            <span class="reporters-page__stat">
                <i class="las la-users"></i>
                মোট প্রতিনিধি: <strong>{{ bn_num($totalReporters) }}</strong>
            </span>
        </div>

        @if ($reporters->isNotEmpty())
            <div class="reporters-grid">
                @foreach ($reporters as $reporter)
                    @php
                        $photo = !empty($reporter->photo)
                            ? asset('assets/images/admin/'.$reporter->photo)
                            : asset('assets/images/noimage.png');
                        $postCount = $reporter->posts_count ?? 0;
                    @endphp
                    <article class="reporter-card">
                        <div class="reporter-card__photo-wrap">
                            @if ($postCount > 0)
                                <span class="reporter-card__badge">
                                    <i class="las la-newspaper"></i> {{ bn_num($postCount) }}
                                </span>
                            @endif
                            <div class="reporter-card__photo">
                                <img src="{{ $photo }}" alt="{{ $reporter->name }}" loading="lazy">
                            </div>
                        </div>
                        <div class="reporter-card__body">
                            <h2 class="reporter-card__name">{{ $reporter->name }}</h2>
                            @if (!empty($reporter->designation))
                                <span class="reporter-card__designation">{{ $reporter->designation }}</span>
                            @endif
                            <div class="reporter-card__meta">
                                @if (!empty($reporter->phone))
                                    <a href="tel:{{ preg_replace('/\s+/', '', $reporter->phone) }}" class="reporter-card__meta-item">
                                        <i class="las la-phone"></i>
                                        <span>{{ bn_num($reporter->phone) }}</span>
                                    </a>
                                @endif
                                @if ($postCount > 0)
                                    <span class="reporter-card__posts">
                                        <i class="las la-file-alt"></i>
                                        প্রকাশিত সংবাদ: {{ bn_num($postCount) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="reporters-page-empty">
                <i class="las la-user-slash"></i>
                <h3>কোনো প্রতিনিধি পাওয়া যায়নি</h3>
                <p>বর্তমানে তালিকায় কোনো প্রতিনিধি যুক্ত নেই।</p>
            </div>
        @endif
    </div>
</section>
@endsection

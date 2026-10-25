@extends('layouts.user')

@section('styles')
@include('admin.post.partials.post-format-pro-styles')
@endsection

@section('content')
@php
    $types = [
        ['url' => route('user.audio.create'), 'icon' => 'fas fa-volume-up', 'title' => __('Audio'), 'desc' => __('Upload audios')],
        ['url' => route('user.video.create'), 'icon' => 'fas fa-film', 'title' => __('Video'), 'desc' => __('Upload or embed videos')],
        ['url' => route('user.shortlist.create'), 'icon' => 'fas fa-list-ul', 'title' => __('Sorted List'), 'desc' => __('A list based article')],
        ['url' => route('user.tquiz.create'), 'icon' => 'fas fa-list-ol', 'title' => __('Trivia Quiz'), 'desc' => __('Quizzes with right and wrong answers')],
        ['url' => route('user.pquiz.create'), 'icon' => 'fas fa-user-check', 'title' => __('Personality Quiz'), 'desc' => __('Quizzes with custom results')],
    ];
@endphp

<div class="content-area adm-pro">
    <div class="mr-breadcrumb">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="heading">{{ __('Add Post') }}</h4>
                <ul class="links">
                    <li><a href="{{ route('user.dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li>{{ __('Add Post') }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="adm-panel pt-panel">
        <div class="adm-panel__head">
            <h3 class="adm-panel__title">
                <i class="fas fa-plus"></i>
                {{ __('Select post type') }}
            </h3>
            <a href="{{ route('user.post.index') }}" class="adm-add-btn" style="padding:9px 16px;font-size:0.84rem;background:#fff;color:#334155 !important;border:1px solid #e2e8f0;box-shadow:none;">
                <i class="fas fa-list"></i> {{ __('All Posts') }}
            </a>
        </div>
        <div class="adm-panel__body" style="padding:0;">
            <div class="pt-grid">
                @foreach ($types as $type)
                    <a href="{{ $type['url'] }}" class="pt-tile">
                        <div class="pt-tile__top">
                            <div class="pt-tile__icon"><i class="{{ $type['icon'] }}"></i></div>
                            <i class="fas fa-chevron-right pt-tile__arrow"></i>
                        </div>
                        <h4 class="pt-tile__title">{{ $type['title'] }}</h4>
                        <p class="pt-tile__desc">{{ $type['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

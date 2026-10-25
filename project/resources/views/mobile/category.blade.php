@extends('layouts.mobile')

@section('title', $data->title)

@section('meta')
<meta property="og:title" content="{{ $data->title }}" />
<meta property="og:image" content="{{ asset('assets/images/'.$gs->og_baner) }}" />
@endsection

@section('contents')
@php
  $lazyPlaceholder = asset('assets/images/logo/'.$gs->lazy_baner);
  $activeCategorySlug = $data->slug;
  $firstPost = $posts->first();
@endphp

<div class="mv-page">
  <ol class="mv-breadcrumb">
    <li><a href="{{ front_route('frontend.index') }}"><i class="fa fa-home"></i> {{ __('প্রচ্ছদ') }}</a></li>
    <li>{{ $data->title }}</li>
  </ol>

  @if($firstPost)
  <a href="{{ post_details_url($firstPost) }}" class="mv-hero d-block text-decoration-none mb-3">
    <img src="{{ $lazyPlaceholder }}" data-src="{{ post_image_url($firstPost) }}" class="lazyload" alt="{{ strip_tags($firstPost->title) }}">
    <div class="mv-hero-body">
      <span class="mv-hero-tag">{{ $data->title }}</span>
      <h1 class="mv-hero-title">{{ strip_tags($firstPost->title) }}</h1>
    </div>
  </a>
  @endif

  @include('mobile.partials.site-ad', ['slot' => 'header1_728', 'style' => 'margin:12px 0'])

  @if($posts->count() > ($firstPost ? 1 : 0))
  <ul class="mv-list">
    @foreach($posts->skip($firstPost ? 1 : 0) as $post)
      @include('mobile.partials.category-list-item', ['post' => $post])
    @endforeach
  </ul>
  @elseif(!$firstPost)
    <div class="mv-empty">{{ __('এই ক্যাটাগরিতে কোনো খবর পাওয়া যায়নি।') }}</div>
  @endif

  @include('mobile.partials.site-ad', ['slot' => 'header2_728', 'style' => 'margin:12px 0'])

  @if($posts->hasPages())
  <div class="mv-pagination">
    {{ $posts->onEachSide(1)->links('pagination::bootstrap-4') }}
  </div>
  @endif
</div>
@endsection

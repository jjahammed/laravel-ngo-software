@extends('layouts.mobile')

@section('title', ($subcategory ?? '') . ' - ' . ($parent->title ?? ''))

@section('contents')
@php
  $lazyPlaceholder = asset('assets/images/logo/'.$gs->lazy_baner);
  $firstPost = $datas->first();
@endphp

<div class="mv-page">
  <ol class="mv-breadcrumb">
    <li><a href="{{ front_route('frontend.index') }}">{{ __('প্রচ্ছদ') }}</a></li>
    @if(!empty($parent))
      <li><a href="{{ front_route('frontend.category', $parent->slug) }}">{{ $parent->title }}</a></li>
    @endif
    <li>{{ $subcategory ?? '' }}</li>
  </ol>

  @if($firstPost)
  <a href="{{ post_details_url($firstPost) }}" class="mv-hero d-block text-decoration-none mb-3">
    <img src="{{ $lazyPlaceholder }}" data-src="{{ post_image_url($firstPost) }}" class="lazyload" alt="">
    <div class="mv-hero-body">
      <h1 class="mv-hero-title">{{ $subcategory ?? strip_tags($firstPost->title) }}</h1>
    </div>
  </a>
  @endif

  @include('mobile.partials.site-ad', ['slot' => 'header1_728', 'style' => 'margin:12px 0'])

  @if($datas->count())
  <ul class="mv-list">
    @foreach($datas->skip($firstPost ? 1 : 0) as $post)
      @include('mobile.partials.category-list-item', ['post' => $post])
    @endforeach
  </ul>
  @endif

  @if($datas->hasPages())
  <div class="mv-pagination">{{ $datas->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
  @endif
</div>
@endsection

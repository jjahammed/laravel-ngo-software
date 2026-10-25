@extends('layouts.mobile')

@section('title', $page->title ?? '')

@section('meta')
@if(!empty($page->title))
<meta property="og:title" content="{{ $page->title }}">
@endif
@endsection

@section('contents')
@php
  $languageId = Session::has('language')
    ? Session::get('language')
    : DB::table('languages')->where('is_default', '=', 1)->value('id');

  $pageContent = DB::table('pages')
    ->where('slug', $page->slug ?? '')
    ->where('language_id', $languageId)
    ->first();
@endphp

<div class="mv-page">
  <ol class="mv-breadcrumb">
    <li><a href="{{ front_route('frontend.index') }}"><i class="fa fa-home"></i> {{ __('প্রচ্ছদ') }}</a></li>
    <li>{{ $pageContent->title ?? ($page->title ?? '') }}</li>
  </ol>

  @if($pageContent)
    <section class="mv-static-hero">
      <div class="mv-static-hero__icon"><i class="fa fa-file-text-o"></i></div>
      <div>
        <h1 class="mv-static-hero__title">{{ $pageContent->title }}</h1>
        <p class="mv-static-hero__sub">{{ __('নীতিমালা ও তথ্য') }}</p>
      </div>
    </section>

    <article class="mv-static-card">
      <div class="mv-static-content">
        {!! $pageContent->description !!}
      </div>
    </article>
  @else
    <div class="mv-empty">
      <i class="fa fa-exclamation-circle"></i>
      <h3>{{ __('কোনো তথ্য পাওয়া যায়নি') }}</h3>
      <p>{{ __('No content available for this language') }}</p>
    </div>
  @endif
</div>
@endsection

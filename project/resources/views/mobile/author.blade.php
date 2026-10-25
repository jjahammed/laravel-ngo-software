@extends('layouts.mobile')

@section('title', $admin->name)

@section('contents')
@php $lazyPlaceholder = asset('assets/images/logo/'.$gs->lazy_baner); @endphp
<div class="container custom-container lead-news-container">
  <div class="row custom-row">
    <div class="col-12 custom-padding">
      <ol class="breadcrumb breadcrumb-mobile">
        <li><a href="{{ front_route('frontend.index') }}"><i class="fa fa-home"></i></a></li>
        <li class="active">{{ $admin->name }}</li>
      </ol>
      <div class="category-lead-news-heading mb-3">
        <h1>{{ $admin->name }} — {{ __('সকল সংবাদ') }}</h1>
      </div>
      @if($posts->count())
      <ul class="catagory-ul content_list">
        @foreach($posts as $post)
          @include('mobile.partials.category-list-item', ['post' => $post])
        @endforeach
      </ul>
      @if($posts->hasPages())
      <div class="all-new-btn text-center">{{ $posts->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
      @endif
      @else
      <p class="text-center py-4">{{ __('কোনো খবর পাওয়া যায়নি।') }}</p>
      @endif
    </div>
  </div>
</div>
@endsection

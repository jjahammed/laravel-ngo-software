@extends('layouts.mobile')

@section('title', __('ভিডিও'))

@section('contents')
<div class="container custom-container lead-news-container">
  <div class="row custom-row">
    <div class="col-12 custom-padding">
      <div class="sports-heading-style">
        <h2><span>{{ __('ভিডিও') }}</span></h2>
      </div>
      @if($videos->count())
      <ul class="catagory-ul content_list">
        @foreach($videos as $post)
          @include('mobile.partials.category-list-item', ['post' => $post])
        @endforeach
      </ul>
      @if($videos->hasPages())
      <div class="all-new-btn text-center">{{ $videos->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
      @endif
      @else
      <p class="text-center py-4">{{ __('কোনো ভিডিও নেই।') }}</p>
      @endif
    </div>
  </div>
</div>
@endsection

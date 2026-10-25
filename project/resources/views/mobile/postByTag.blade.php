@extends('layouts.mobile')

@section('title', $tag)

@section('contents')
<div class="container custom-container lead-news-container">
  <div class="row custom-row">
    <div class="col-12 custom-padding">
      <ol class="breadcrumb breadcrumb-mobile">
        <li><a href="{{ front_route('frontend.index') }}"><i class="fa fa-home"></i></a></li>
        <li class="active">{{ __('ট্যাগ') }}: {{ $tag }}</li>
      </ol>
      @if($datas->count())
      <ul class="catagory-ul content_list">
        @foreach($datas as $post)
          @include('mobile.partials.category-list-item', ['post' => $post])
        @endforeach
      </ul>
      @if($datas->hasPages())
      <div class="all-new-btn text-center">{{ $datas->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
      @endif
      @else
      <p class="text-center py-4">{{ __('কোনো খবর পাওয়া যায়নি।') }}</p>
      @endif
    </div>
  </div>
</div>
@endsection

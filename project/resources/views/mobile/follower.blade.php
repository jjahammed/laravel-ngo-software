@extends('layouts.mobile')

@section('title', ($admin->name ?? null) ?: __('ফলোয়ার'))

@section('contents')
<div class="container custom-container lead-news-container">
  <div class="row custom-row">
    <div class="col-12 custom-padding">
      <ol class="breadcrumb breadcrumb-mobile">
        <li><a href="{{ front_route('frontend.index') }}"><i class="fa fa-home"></i></a></li>
        <li class="active">{{ $admin->name ?? __('ফলোয়ার') }}</li>
      </ol>
      @isset($admin)
      <div class="category-lead-news-heading mb-3">
        <h1>{{ $admin->name }}</h1>
      </div>
      @if(($all_posts ?? collect())->count())
      <ul class="catagory-ul content_list">
        @foreach($all_posts as $post)
          @include('mobile.partials.category-list-item', ['post' => $post])
        @endforeach
      </ul>
      @else
      <p class="text-center py-4">{{ __('কোনো খবর পাওয়া যায়নি।') }}</p>
      @endif
      @else
      <div class="mobile-details">
        <h1>{{ __('ফলোয়ার') }}</h1>
        <p>{{ __('এই পেজটি শীঘ্রই আপডেট করা হবে।') }}</p>
      </div>
      @endisset
    </div>
  </div>
</div>
@endsection

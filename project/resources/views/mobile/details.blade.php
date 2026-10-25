@extends('layouts.mobile')

@section('title', $data->title)

@section('meta')
@php
  $ogImage = \App\Services\SocialShareImageService::ensure($data);
  $ogDescription = \Illuminate\Support\Str::limit(trim(strip_tags($data->short_description)), 200);
@endphp
<meta name="Description" content="{{ $ogDescription }}">
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $data->title }}" />
<meta property="og:description" content="{{ $ogDescription }}" />
<meta property="og:image" content="{{ $ogImage }}" />
@endsection

@section('contents')
@php
  $lazyPlaceholder = asset('assets/images/logo/'.$gs->lazy_baner);
  $activeCategorySlug = $data->category->slug ?? null;
@endphp

<div class="mv-page">
  <ol class="mv-breadcrumb">
    <li><a href="{{ front_route('frontend.index') }}"><i class="fa fa-home"></i> {{ __('প্রচ্ছদ') }}</a></li>
    @if(!empty($data->category))
      <li><a href="{{ front_route('frontend.category', $data->category->slug) }}">{{ $data->category->title }}</a></li>
    @endif
  </ol>

  @include('mobile.partials.site-ad', ['slot' => 'header2_728', 'style' => 'margin-bottom:12px'])

  <article class="mv-article">
    <h1>{{ $data->title }}</h1>
    <div class="mv-article-meta">
      <i class="fa fa-pencil"></i>
      @if ($data->admin_id == 0 && $data->user_id != 0)
        {{ $data->user->name ?? __('অনলাইন ডেস্ক') }}
      @elseif(!empty($data->admin))
        {{ $data->admin->name }}
      @else
        {{ __('অনলাইন ডেস্ক') }}
      @endif
      &nbsp;·&nbsp;
      <i class="fa fa-clock-o"></i> {{ $data->createdAt() }}
    </div>

    @if($data->image_big || $data->rss_image)
      <img class="featured lazyload" src="{{ $lazyPlaceholder }}" data-src="{{ post_image_url($data) }}" alt="{{ $data->title }}">
      @if($data->images_caption)
        <p class="image-caption">{{ $data->images_caption }}</p>
      @endif
    @endif

    @include('mobile.partials.site-ad', ['slot' => 'header3_728', 'style' => 'margin:12px 0'])

    <div class="mv-article-content">
      @if (in_array($data->post_type, ['article', 'rss']))
        {!! $data->description !!}
      @endif

      @if ($data->post_type == 'video')
        @if ($data->embed_video)
          <div class="ratio ratio-16x9 mb-3">
            <iframe src="https://www.youtube.com/embed/{!! $data->embed_video !!}" allowfullscreen></iframe>
          </div>
          {!! $data->description !!}
        @elseif($data->video)
          <video controls class="w-100 mb-3" style="border-radius:8px;">
            <source src="{{ asset('assets/videos/'.$data->video) }}" type="video/mp4">
          </video>
        @endif
      @endif

      @if ($data->post_type == 'audio')
        <audio controls class="w-100 mb-3">
          <source src="{{ asset('assets/audios/'.$data->audio) }}" type="audio/mp3">
        </audio>
        {!! $data->description !!}
      @endif
    </div>

    <div class="mt-3">
      <div class="fb-share-button" data-href="{{ url()->current() }}" data-layout="button_count" data-size="large"></div>
    </div>
  </article>

  @include('mobile.partials.site-ad', ['slot' => 'homepageads1_970', 'style' => 'margin:16px 0'])
</div>
@endsection

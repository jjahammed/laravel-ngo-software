@php
  $lazyPlaceholder = asset('assets/images/logo/'.$gs->lazy_baner);
@endphp
<li>
  <a href="{{ post_details_url($post) }}" class="mv-card-item">
    <div class="mv-card-thumb">
      <img class="lazyload" src="{{ $lazyPlaceholder }}" data-src="{{ post_image_url($post) }}" alt="{{ strip_tags($post->title) }}">
    </div>
    <div class="mv-card-body">
      @if(!empty($post->category?->title))
        <div class="mv-card-meta">{{ $post->category->title }}</div>
      @endif
      <h2 class="mv-card-title">{{ strip_tags($post->title) }}</h2>
    </div>
  </a>
</li>

@if(!empty($block['category']))
@php
  $cat = $block['category'];
  $big = ($block['big'] ?? collect())->first();
  $smalls = $block['small'] ?? collect();
  $lazyPlaceholder = asset('assets/images/logo/'.$gs->lazy_baner);
@endphp
<section class="mv-section">
  <div class="mv-section-head">
    <h2>{{ $cat->title }}</h2>
    <a href="{{ front_route('frontend.category', $cat->slug) }}">{{ __('আরও') }}</a>
  </div>

  @if($big)
  <a href="{{ post_details_url($big) }}" class="mv-section-hero d-block text-decoration-none">
    <img src="{{ $lazyPlaceholder }}" data-src="{{ post_image_url($big) }}" class="lazyload" alt="{{ strip_tags($big->title) }}">
    <h3>{{ strip_tags($big->title) }}</h3>
  </a>
  @endif

  @if($smalls->count())
  <div class="mv-grid">
    @foreach($smalls->take(4) as $post)
    <a href="{{ post_details_url($post) }}" class="mv-grid-card">
      <img src="{{ $lazyPlaceholder }}" data-src="{{ post_image_url($post) }}" class="lazyload" alt="{{ strip_tags($post->title) }}">
      <h3>{{ Str::limit(strip_tags($post->title), 65) }}</h3>
    </a>
    @endforeach
  </div>
  @endif
</section>
@endif

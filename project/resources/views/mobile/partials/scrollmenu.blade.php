@php
  $activeSlug = $activeCategorySlug ?? request()->route('category');
@endphp
<nav class="mv-cat-nav" aria-label="Categories">
  <div class="mv-cat-nav-inner">
    <a href="{{ front_route('frontend.index') }}"
       class="mv-cat-pill {{ request()->routeIs('mobile.frontend.index', 'frontend.index') ? 'is-active' : '' }}">
      {{ __('প্রচ্ছদ') }}
    </a>
    @foreach(($categories ?? collect())->take(14) as $category)
      @if(is_mobile_home_category($category))
        @continue
      @endif
      <a href="{{ front_route('frontend.category', $category->slug) }}"
         class="mv-cat-pill {{ $activeSlug === $category->slug ? 'is-active' : '' }}">
        {{ $category->title }}
      </a>
    @endforeach
  </div>
</nav>

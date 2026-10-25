<nav id="menu">
  <ul>
    <li><a href="{{ front_route('frontend.index') }}">{{ __('প্রচ্ছদ') }}</a></li>
    @foreach(($categories ?? collect()) as $category)
      @if(is_mobile_home_category($category))
        @continue
      @endif
      @if(method_exists($category, 'child') && $category->child->count())
        <li>
          <span>{{ $category->title }}</span>
          <ul>
            <li><a href="{{ front_route('frontend.category', $category->slug) }}">{{ $category->title }}</a></li>
            @foreach($category->child as $child)
              <li><a href="{{ front_route('frontend.postBySubcategory.details', [$category->slug, $child->slug]) }}">{{ $child->title }}</a></li>
            @endforeach
          </ul>
        </li>
      @else
        <li><a href="{{ front_route('frontend.category', $category->slug) }}">{{ $category->title }}</a></li>
      @endif
    @endforeach
    @include('layouts.partials.lang-switcher-mmenu')
    @foreach(($footer_menus ?? collect()) as $menu)
      <li><a href="{{ front_route('dynamic.page', $menu->slug) }}">{{ $menu->title }}</a></li>
    @endforeach
  </ul>
</nav>

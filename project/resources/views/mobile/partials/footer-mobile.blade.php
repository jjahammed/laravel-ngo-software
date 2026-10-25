<footer class="mv-footer">
  @if(($social_links ?? collect())->count())
  <div class="mv-footer-social">
    @foreach($social_links->sortBy('id') as $social_link)
      <a href="{{ $social_link->link }}" target="_blank" rel="noopener" title="{{ $social_link->name }}">
        <i class="{{ \App\Models\SocialLink::resolveMobileIcon($social_link->icon, $social_link->name) }}"></i>
      </a>
    @endforeach
  </div>
  @endif
  <h4>{{ __('সম্পাদক ও প্রকাশক') }}: {{ $gs->editor_publisher ?: $gs->title }}</h4>
  @if(!empty($gs->executive_editor))
    <p>{{ __('নির্বাহী সম্পাদক') }}: {{ $gs->executive_editor }}</p>
  @endif
  @if(!empty($gs->contact_address))
    <p><i class="fa fa-map-marker"></i> {{ $gs->contact_address }}</p>
  @endif
  @if(!empty($gs->contact_phone))
    <p><i class="fa fa-phone"></i> {{ $gs->contact_phone }}</p>
  @endif
  @if(!empty($gs->email))
    <p><i class="fa fa-envelope"></i> {{ $gs->email }}</p>
  @endif
  <p>{{ __('সকল কিছুর স্বত্বাধিকার') }} © {{ $gs->title }} {{ date('Y') }}</p>
  <p>সকল কারিগরি সহযোগিতায়ঃ<a href="https://www.creativedesign.com.bd/" target="_blank" rel="noopener">ক্রিয়েটিভ ডিজাইন</a></p>
</footer>

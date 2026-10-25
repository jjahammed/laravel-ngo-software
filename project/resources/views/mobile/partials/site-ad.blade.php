@php
  $slotKey = $slot ?? 'header1_728';
  $adHtml = site_ad_html($gs, $slotKey);
  $horizontalSlots = [
    'horizontal_adds1', 'header_top_1220', 'header1_728', 'header2_728',
    'header3_728', 'header4_728', 'homepageads1_970', 'homepageads2_970',
    'homepageads3_970', 'homepageads4_970',
  ];
  $isHorizontal = in_array($slotKey, $horizontalSlots, true);
@endphp
@if($adHtml !== '')
<div class="mv-ad-wrap {{ $wrapperClass ?? '' }}">
  <div class="mobile-banner ad-center {{ $isHorizontal ? 'mobile-horizontal-ad' : '' }}" @if(!empty($style)) style="{{ $style }}" @endif>
    {!! $adHtml !!}
  </div>
</div>
@endif

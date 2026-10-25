@php
  $stickyAd = site_ad_html($gs, 'header1_728');
  if ($stickyAd === '') {
    $stickyAd = site_ad_html($gs, 'horizontal_adds1');
  }
@endphp
@if($stickyAd !== '')
<div id="footer_sticky">
  <div class="footer_sticky-close">
    <i class="fa fa-times" aria-hidden="true"></i>
  </div>
  <div class="footer_sticky-wrapper ad-center mobile-horizontal-ad">
    {!! $stickyAd !!}
  </div>
</div>
@push('scripts')
<script>
$(function () {
  $('body').addClass('has-footer-sticky-ad');
  $('.footer_sticky-close i').on('click', function () {
    $('#footer_sticky').fadeOut();
    $('body').removeClass('has-footer-sticky-ad');
  });
});
</script>
@endpush
@endif

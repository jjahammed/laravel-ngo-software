@php
  $tc = theme_site_colors($gs ?? null);
  $rawCss = !empty($raw);
@endphp
@if(!$rawCss)
<style id="site-dynamic-theme">
@endif
:root {
  --site-theme-color: {{ $tc['theme'] }};
  --site-theme-light: {{ $tc['theme_light'] }};
  --site-footer-color: {{ $tc['footer'] }};
  --site-copyright-color: {{ $tc['copyright'] }};
  --site-ticker-color: {{ $tc['ticker'] }};
  --site-video-section-color: {{ $tc['video_section'] }};
  --site-map-color: {{ $tc['map'] }};
  --site-menu-home-color: {{ $tc['menu_home'] }};
  --site-mobile-menu-bg-color: {{ $tc['mobile_menu_bg'] }};
}

/* ===== Shared (desktop + mobile) ===== */
.scrollup,
.more-news,
.more-news.btn,
.more-photo,
.btn-vote,
.btn-voted,
.top-search .input-group-addon .fa,
.top-search .m-search .input-group-addon,
.top-search .m-search span.input-group-addon,
.nav-pills .nav-link.active,
.nav-pills .show > .nav-link,
.mobile-details .more-news {
  background-color: var(--site-theme-color) !important;
  border-color: var(--site-theme-color) !important;
}

.scrollup:hover,
.more-news:hover,
.more-news.btn:hover,
.trending-list li a:hover {
  color: var(--site-theme-color) !important;
}

.top-nav-sports .dropdown-item:focus,
.top-nav-sports .dropdown-item:hover,
.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active,
.stellarnav li a:hover {
  color: var(--site-theme-color) !important;
}

.category-lead-news-heading,
.lead-news-second-heading,
.breadcrumb-mobile li.active,
.navbar-light .navbar-nav .nav-link.active,
.top-nav-main,
.mm-navbar,
.mm-listview > li.mm-selected > a:not(.mm-next),
.mm-listview > li.mm-selected > span {
  border-color: var(--site-theme-color) !important;
}

.lead-other-news li a:hover h2,
.lead-news-second a:hover h3,
.lead-news a:hover h1,
.catagory-news-right h2:hover,
.related-news-left h2:hover {
  color: var(--site-theme-light) !important;
}

.nav-pills .nav-link.active,
.side-tab-main .nav-link.active,
.new-style-tab .nav-link.active {
  background: var(--site-theme-color) !important;
  border-top-color: var(--site-footer-color) !important;
}

.site-footer,
.site-footer__main {
  background: var(--site-footer-color) !important;
}

.site-footer__bottom {
  background: var(--site-copyright-color) !important;
}

.footer-mobile .copy-right {
  background: var(--site-copyright-color) !important;
  margin-top: 12px;
  padding: 14px 12px;
}

.footer-mobile {
  background: var(--site-footer-color) !important;
}

/* Desktop menu */
.top-nav-main,
.navbar-dark,
.navbar,
.mainmenu-area,
.menu-area,
#cssmenu > ul > li:hover > a,
#cssmenu ul ul li:hover > a,
#cssmenu ul ul li.active > a {
  background-color: var(--site-theme-color) !important;
}

#cssmenu > ul > li.has-sub > a:after,
#cssmenu > ul > li.has-sub > a:before,
.top-nav-sports .dropdown-heading {
  background: var(--site-footer-color) !important;
}

/* Mobile header / side menu */
.header-wrapper,
.mm-menu,
.mm-navbar,
.mm-btn:after,
.mm-btn:before,
.mm-listview a.mm-next:after {
  background-color: var(--site-theme-color) !important;
}

/* Mobile horizontal category menu bar */
.scrollmenu {
  background-color: var(--site-mobile-menu-bg-color) !important;
}
.scrollmenu ol li a.active-category {
  color: var(--site-menu-home-color) !important;
  border-bottom-color: var(--site-menu-home-color) !important;
}

/* Category blocks & buttons */
.all-new-btn .btn,
.btn-more-details,
.pagination-list li a:hover,
.pagination-list li.active span,
.pitw-pagination .page-numbers.current,
.pitw-pagination .page-numbers:hover {
  background: var(--site-theme-color) !important;
  border-color: var(--site-theme-color) !important;
  color: #fff !important;
}

/* Inline blade partial overrides */
.author-page-heading,
.static-page-heading,
.details-page-breadcrumb li.active a {
  border-left-color: var(--site-theme-color) !important;
}

.author-card:hover,
.reporter-card__name {
  color: var(--site-theme-color) !important;
}

/* Poll / forms accent */
.poll-widget .card-header,
.home-poll-widget .poll-heading,
.vote-btn {
  background: var(--site-theme-color) !important;
  border-color: var(--site-theme-color) !important;
}

/* ===== Breaking / Latest news ticker ===== */
.marquee-block h2,
.marquee-block-breaking h2 {
  background: var(--site-ticker-color) !important;
}
.marquee-block h2:after,
.marquee-block-breaking h2:after {
  border-left-color: var(--site-ticker-color) !important;
}
.marquee {
  border-color: var(--site-ticker-color) !important;
}
.marquee li a:hover {
  color: var(--site-ticker-color) !important;
}
.breaking-news h2 {
  background: var(--site-ticker-color) !important;
}
.breaking-news h2:after {
  border-left-color: var(--site-ticker-color) !important;
}

/* ===== Index video gallery section ===== */
.video-section-wrapper {
  background: var(--site-video-section-color) !important;
}
.nav-video-tab-option .nav-tabs a {
  background-color: var(--site-video-section-color) !important;
}
.nav-video-tab-option .nav-tabs a.active {
  color: var(--site-video-section-color) !important;
  background: #fff !important;
}
#featured-videos-section .owl-nav .owl-prev i,
#featured-videos-section .owl-nav .owl-next i {
  color: var(--site-video-section-color) !important;
}
#featured-videos-section .owl-nav .owl-prev:hover,
#featured-videos-section .owl-nav .owl-next:hover {
  background: var(--site-video-section-color) !important;
  border-color: var(--site-video-section-color) !important;
}
#featured-videos-section .owl-nav .owl-prev:hover i,
#featured-videos-section .owl-nav .owl-next:hover i {
  color: #fff !important;
}
.owl-carousel .item a:hover .single-videos .images i {
  color: var(--site-video-section-color) !important;
}
/* Inner-page video gallery heading */
.title-bg:before,
.title-bg:after {
  background: var(--site-video-section-color) !important;
}

/* ===== Category section heading (sports-heading-style) ===== */
.sports-heading-style:before {
  border-top-color: var(--site-video-section-color) !important;
}
.sports-heading-style h2 {
  background-color: var(--site-video-section-color) !important;
  border-color: var(--site-video-section-color) !important;
}
.sports-heading-style span,
.sports-heading-style span a,
.sports-heading-style h2 a {
  color: #fff !important;
}

/* ===== Sidebar Bangladesh map ===== */
.map-heading h2 {
  background: var(--site-map-color) !important;
}
.btn-date-picker {
  background: var(--site-map-color) !important;
}
.btn-date-picker:hover {
  color: var(--site-map-color) !important;
}
.bangladesh-map svg polygon,
.bangladesh-map svg path[fill="#0E660C"] {
  fill: var(--site-map-color) !important;
}

/* ===== Header category menu (প্রচ্ছদ / home + hover) ===== */
.top-nav-sports .navbar-nav .nav-item .nav-link span:before {
  background-color: var(--site-menu-home-color) !important;
}
.top-nav-sports .navbar-nav .nav-item .nav-link span:after {
  background-color: #ff0000 !important;
}
.top-nav-sports .navbar-nav .nav-item .nav-link:hover {
  color: #fff !important;
}
.top-nav-sports .navbar-nav .nav-link span.active:before {
  transform: scaleX(1) !important;
  background-color: var(--site-menu-home-color) !important;
}
.top-nav-sports .navbar-nav .nav-link span.active:after {
  transform: scaleX(1) !important;
  background-color: #ff0000 !important;
}
.top-nav-sports .navbar-nav .nav-link span.active {
  color: #fff !important;
}
.top-nav-sports .navbar-nav .nav-item.active .nav-link span:before {
  transform: scaleX(1) !important;
  background-color: var(--site-menu-home-color) !important;
}
.top-nav-sports .navbar-nav .nav-item.active .nav-link span:after {
  transform: scaleX(1) !important;
  background-color: #ff0000 !important;
}
.top-nav-sports .navbar-nav .nav-item .nav-link:hover span:after {
  transform: scaleX(1) !important;
  background-color: #ff0000 !important;
}
.dropdown-menu .container {
  border-bottom-color: var(--site-theme-color) !important;
}

/* ===== Language switcher dropdown ===== */
.menu-lang-switcher__menu {
  border-bottom-color: var(--site-menu-home-color) !important;
}
.menu-lang-switcher.is-open .menu-lang-switcher__toggle,
.menu-lang-switcher:hover .menu-lang-switcher__toggle {
  background-color: var(--site-menu-home-color) !important;
  color: #fff !important;
}
.menu-lang-switcher__menu a:hover,
.menu-lang-switcher__menu a:focus,
.menu-lang-switcher__menu a.active-lang {
  background-color: var(--site-menu-home-color) !important;
  color: #fff !important;
}

/* ===== Photo gallery heading ===== */
.photo-gallery-heading {
  border-bottom-color: var(--site-theme-color) !important;
}
.photo-gallery-heading h2 {
  border-bottom-color: var(--site-theme-color) !important;
}
.photo-gallery-heading h2 a {
  color: #101010 !important;
}
.photo-gallery-heading h2 a i {
  color: #000 !important;
}
.photo-gallery-ul li a .fa,
.photo-gallery-category li a .fa {
  color: #000 !important;
}

/* ===== Mobile — readable black text ===== */
.breadcrumb-mobile > li > a,
.breadcrumb-mobile li.active,
.breadcrumb-mobile li.active a,
.mobile-details h1,
.mobile-details .details-time,
.mobile-details .details-time i,
.mobile-details .mobile-sub-head,
.mobile-details .content-sub-head,
.related-news-title h2,
.catagory-news-right h2,
.catagory-news-right h2:hover,
.related-news-left h2,
.related-news-left h2:hover,
.archive-heading h3,
.static-page-heading h1,
.author-page-heading h1 {
  color: #000 !important;
}

.details-reporter-link,
.details-content .new-small,
.details-content .new-small a.details-reporter-link {
  color: #000 !important;
}

@media print {
  .scrollup, #footer_sticky { display: none !important; }
}
@if(!$rawCss)
</style>
@endif

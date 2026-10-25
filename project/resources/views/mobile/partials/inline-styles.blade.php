@php
  $tc = theme_site_colors($gs ?? null);
@endphp
<style>
:root {
  --mv-theme: {{ $tc['theme'] }};
  --mv-theme-light: {{ $tc['theme_light'] }};
  --mv-text: #1a1a2e;
  --mv-muted: #64748b;
  --mv-border: #e8ecf1;
  --mv-bg: #f4f6f9;
  --mv-card: #ffffff;
  --mv-radius: 12px;
  --mv-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
  --mv-header-h: 56px;
}

body.mv-app {
  background: var(--mv-bg);
  color: var(--mv-text);
  font-family: 'Roboto', 'Segoe UI', sans-serif;
  padding-bottom: 16px;
  overflow-x: hidden;
}

.mv-shell {
  position: relative;
  z-index: 1;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.mv-top {
  position: sticky;
  top: 0;
  z-index: 1000;
  background: var(--mv-card);
  box-shadow: var(--mv-shadow);
}

/* ===== Header ===== */
.mv-header {
  position: relative;
  z-index: 1;
  background: var(--mv-card);
}
.mv-header-bar {
  display: flex;
  align-items: center;
  gap: 10px;
  height: var(--mv-header-h);
  padding: 0 14px;
}
.mv-menu-btn {
  width: 40px;
  height: 40px;
  border: none;
  background: var(--mv-bg);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--mv-text);
  font-size: 18px;
  text-decoration: none;
}
.mv-logo {
  flex: 1;
  min-width: 0;
  text-align: center;
}
.mv-logo img {
  max-height: 38px;
  width: auto;
  max-width: 160px;
  object-fit: contain;
}
.mv-search-btn {
  width: 40px;
  height: 40px;
  border: none;
  background: var(--mv-theme);
  color: #fff;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  cursor: pointer;
}
.mv-search-panel {
  display: none;
  padding: 0 14px 12px;
}
.mv-search-panel.is-open { display: block; }
.mv-search-form {
  display: flex;
  gap: 8px;
}
.mv-search-form input {
  flex: 1;
  border: 1px solid var(--mv-border);
  border-radius: 10px;
  padding: 10px 14px;
  font-size: 15px;
  outline: none;
}
.mv-search-form input:focus {
  border-color: var(--mv-theme);
}
.mv-search-form button {
  background: var(--mv-theme);
  color: #fff;
  border: none;
  border-radius: 10px;
  padding: 0 16px;
  font-weight: 600;
}

/* ===== Category nav ===== */
.mv-cat-nav {
  position: relative;
  z-index: 1;
  background: var(--mv-theme);
  border-bottom: none;
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
}
.mv-cat-nav::-webkit-scrollbar { display: none; }
.mv-cat-nav-inner {
  display: flex;
  gap: 8px;
  padding: 10px 14px;
  white-space: nowrap;
}
.mv-cat-pill {
  display: inline-block;
  padding: 7px 14px;
  border-radius: 999px;
  font-size: 13px;
  font-weight: 600;
  color: #fff;
  background: rgba(255, 255, 255, 0.12);
  text-decoration: none;
  transition: .2s;
}
.mv-cat-pill.is-active,
.mv-cat-pill:hover {
  background: rgba(255, 255, 255, 0.28);
  color: #fff;
}

/* ===== Page shell ===== */
.mv-page {
  padding: 14px;
  position: relative;
  z-index: 1;
  flex: 1;
}
.mv-date-bar {
  text-align: center;
  font-size: 12px;
  color: var(--mv-muted);
  padding: 8px 0 4px;
}
.mv-date-bar i { margin: 0 4px; color: var(--mv-theme); }

/* ===== Hero ===== */
.mv-hero {
  position: relative;
  border-radius: var(--mv-radius);
  overflow: hidden;
  margin-bottom: 14px;
  box-shadow: var(--mv-shadow);
  background: #000;
}
.mv-hero img {
  width: 100%;
  aspect-ratio: 16/10;
  object-fit: cover;
  display: block;
}
.mv-hero-body {
  position: absolute;
  left: 0; right: 0; bottom: 0;
  padding: 16px;
  background: linear-gradient(transparent, rgba(0,0,0,.85));
}
.mv-hero-tag {
  display: inline-block;
  background: var(--mv-theme);
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  padding: 3px 10px;
  border-radius: 4px;
  margin-bottom: 8px;
  text-transform: uppercase;
}
.mv-hero-title {
  color: #fff;
  font-size: 18px;
  font-weight: 700;
  line-height: 1.35;
  margin: 0;
}

/* ===== News list ===== */
.mv-list { list-style: none; margin: 0; padding: 0; }
.mv-card-item {
  display: flex;
  gap: 12px;
  background: var(--mv-card);
  border-radius: var(--mv-radius);
  padding: 10px;
  margin-bottom: 10px;
  box-shadow: var(--mv-shadow);
  text-decoration: none;
  color: inherit;
}
.mv-card-item:active { opacity: .92; }
.mv-card-thumb {
  width: 96px;
  height: 72px;
  flex-shrink: 0;
  border-radius: 8px;
  overflow: hidden;
  background: var(--mv-bg);
}
.mv-card-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.mv-card-body { flex: 1; min-width: 0; }
.mv-card-meta {
  font-size: 11px;
  color: var(--mv-muted);
  margin-bottom: 4px;
}
.mv-card-title {
  font-size: 14px;
  font-weight: 600;
  line-height: 1.4;
  margin: 0;
  color: var(--mv-text);
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* ===== Grid cards ===== */
.mv-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
  margin-bottom: 14px;
}
.mv-grid-card {
  background: var(--mv-card);
  border-radius: var(--mv-radius);
  overflow: hidden;
  box-shadow: var(--mv-shadow);
  text-decoration: none;
  color: inherit;
}
.mv-grid-card img {
  width: 100%;
  aspect-ratio: 4/3;
  object-fit: cover;
}
.mv-grid-card h3 {
  font-size: 13px;
  font-weight: 600;
  line-height: 1.35;
  margin: 0;
  padding: 10px;
  color: var(--mv-text);
}

/* ===== Section ===== */
.mv-section { margin-bottom: 20px; }
.mv-section-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
  padding-left: 10px;
  border-left: 4px solid var(--mv-theme);
}
.mv-section-head h2 {
  font-size: 17px;
  font-weight: 700;
  margin: 0;
  color: var(--mv-text);
}
.mv-section-head a {
  font-size: 13px;
  color: var(--mv-theme);
  font-weight: 600;
  text-decoration: none;
}
.mv-section-hero {
  border-radius: var(--mv-radius);
  overflow: hidden;
  margin-bottom: 10px;
  box-shadow: var(--mv-shadow);
}
.mv-section-hero img {
  width: 100%;
  aspect-ratio: 16/9;
  object-fit: cover;
}
.mv-section-hero h3 {
  background: var(--mv-card);
  padding: 12px;
  font-size: 15px;
  font-weight: 700;
  margin: 0;
  line-height: 1.4;
}

/* ===== Article ===== */
.mv-breadcrumb {
  display: flex;
  align-items: center;
  gap: 6px;
  list-style: none;
  margin: 0 0 12px;
  padding: 0;
  font-size: 12px;
  flex-wrap: wrap;
}
.mv-breadcrumb a { color: var(--mv-theme); text-decoration: none; }
.mv-breadcrumb li + li::before { content: '/'; color: var(--mv-muted); margin-right: 6px; }
.mv-article {
  background: var(--mv-card);
  border-radius: var(--mv-radius);
  padding: 16px;
  box-shadow: var(--mv-shadow);
}
.mv-article h1 {
  font-size: 22px;
  font-weight: 800;
  line-height: 1.35;
  margin: 0 0 10px;
  color: var(--mv-text);
}
.mv-article-meta {
  font-size: 12px;
  color: var(--mv-muted);
  margin-bottom: 14px;
  padding-bottom: 14px;
  border-bottom: 1px solid var(--mv-border);
}
.mv-article-meta i { color: var(--mv-theme); margin: 0 4px; }
.mv-article img.featured {
  width: 100%;
  border-radius: 8px;
  margin-bottom: 14px;
}
.mv-article .image-caption {
  font-size: 12px;
  color: var(--mv-muted);
  text-align: center;
  margin: -8px 0 14px;
}
.mv-article-content {
  font-size: 16px;
  line-height: 1.75;
  color: #334155;
}
.mv-article-content img { max-width: 100%; height: auto; border-radius: 8px; }

/* ===== Footer ===== */
.mv-footer {
  position: relative;
  z-index: 1;
  margin-top: auto;
  background: {{ $tc['footer'] }};
  color: #fff;
  padding: 24px 16px;
}
.mv-footer-social {
  display: flex;
  justify-content: center;
  gap: 12px;
  margin-bottom: 16px;
}
.mv-footer-social a {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(255,255,255,.15);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff !important;
  font-size: 18px;
  text-decoration: none;
}
.mv-footer-social a i {
  color: #fff;
  line-height: 1;
}
.mv-footer p i {
  color: #fff;
  margin-right: 4px;
}
.mv-footer p {
  font-size: 13px;
  line-height: 1.6;
  margin: 0 0 6px;
  opacity: .9;
  text-align: center;
}
.mv-footer h4 {
  font-size: 14px;
  font-weight: 700;
  text-align: center;
  margin: 0 0 10px;
}
.mv-footer a { color: #fff; }

/* ===== Ads & misc ===== */
.mobile-banner img, .mobile-banner iframe, .mobile-banner ins { max-width: 100%; height: auto; }
.mobile-horizontal-ad img { width: 100%; max-height: 90px; object-fit: contain; }
.ad-center { text-align: center; margin: 12px 0; }
#footer_sticky { position: fixed; width: 100%; bottom: 0; z-index: 999; text-align: center; }
.footer_sticky-wrapper { padding: 5px 8px; background: #f1f1f1; }
body.has-footer-sticky-ad { padding-bottom: 62px; }
.scrollup {
  position: fixed;
  bottom: 70px;
  right: 16px;
  width: 44px;
  height: 44px;
  background: var(--mv-theme);
  color: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 998;
  box-shadow: var(--mv-shadow);
  text-decoration: none;
}
.mv-empty {
  text-align: center;
  padding: 32px 16px;
  color: var(--mv-muted);
  background: var(--mv-card);
  border-radius: var(--mv-radius);
}
.mv-pagination { margin-top: 16px; }
.mv-pagination .pagination { justify-content: center; }

/* ===== Location news ===== */
.mv-loc-hero {
  display: flex;
  gap: 14px;
  align-items: center;
  background: linear-gradient(135deg, var(--mv-theme) 0%, var(--mv-theme-light) 100%);
  color: #fff;
  border-radius: var(--mv-radius);
  padding: 18px 16px;
  margin-bottom: 14px;
  box-shadow: var(--mv-shadow);
}
.mv-loc-hero__icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: rgba(255,255,255,.18);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  flex-shrink: 0;
}
.mv-loc-hero__title {
  font-size: 20px;
  font-weight: 700;
  margin: 0 0 4px;
}
.mv-loc-hero__sub {
  margin: 0;
  font-size: 13px;
  opacity: .92;
  line-height: 1.4;
}
.mv-loc-filter {
  background: var(--mv-card);
  border-radius: var(--mv-radius);
  padding: 14px;
  margin-bottom: 12px;
  box-shadow: var(--mv-shadow);
}
.mv-loc-filter__grid {
  display: grid;
  gap: 10px;
  margin-bottom: 12px;
}
.mv-loc-field span {
  display: block;
  font-size: 12px;
  font-weight: 600;
  color: var(--mv-muted);
  margin-bottom: 6px;
}
.mv-loc-field select {
  width: 100%;
  border: 1px solid var(--mv-border);
  border-radius: 10px;
  padding: 10px 12px;
  font-size: 14px;
  background: #fff;
  color: var(--mv-text);
}
.mv-loc-field select:focus {
  outline: none;
  border-color: var(--mv-theme);
}
.mv-loc-submit {
  width: 100%;
  border: none;
  border-radius: 10px;
  background: var(--mv-theme);
  color: #fff;
  font-size: 15px;
  font-weight: 600;
  padding: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  cursor: pointer;
}
.mv-loc-active {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  background: var(--mv-card);
  border-left: 4px solid var(--mv-theme);
  border-radius: 8px;
  padding: 10px 12px;
  margin-bottom: 14px;
  font-size: 13px;
  color: var(--mv-text);
}
.mv-loc-active i { color: var(--mv-theme); }
.mv-loc-active em {
  margin-left: auto;
  font-style: normal;
  color: var(--mv-muted);
  font-size: 12px;
}
.mv-loc-reset {
  display: inline-block;
  margin-top: 10px;
  color: var(--mv-theme);
  font-weight: 600;
  text-decoration: none;
}
.mv-empty i {
  font-size: 32px;
  color: var(--mv-muted);
  margin-bottom: 8px;
  display: block;
}
.mv-empty h3 {
  margin: 0 0 6px;
  font-size: 17px;
  font-weight: 700;
  color: var(--mv-text);
}
.mv-empty p {
  margin: 0;
  font-size: 14px;
}

/* ===== Reporters ===== */
.mv-rep-hero {
  display: flex;
  gap: 14px;
  align-items: center;
  background: linear-gradient(135deg, var(--mv-theme) 0%, var(--mv-theme-light) 100%);
  color: #fff;
  border-radius: var(--mv-radius);
  padding: 18px 16px;
  margin-bottom: 12px;
  box-shadow: var(--mv-shadow);
}
.mv-rep-hero__icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: rgba(255,255,255,.18);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  flex-shrink: 0;
}
.mv-rep-hero__title {
  font-size: 20px;
  font-weight: 700;
  margin: 0 0 4px;
  line-height: 1.3;
}
.mv-rep-hero__sub {
  margin: 0;
  font-size: 13px;
  opacity: .92;
  line-height: 1.45;
}
.mv-rep-stat {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 14px;
  padding: 8px 14px;
  border-radius: 999px;
  background: var(--mv-card);
  border: 1px solid var(--mv-border);
  box-shadow: var(--mv-shadow);
  font-size: 13px;
  font-weight: 600;
  color: var(--mv-muted);
}
.mv-rep-stat i { color: var(--mv-theme); }
.mv-rep-stat strong {
  color: var(--mv-text);
  font-weight: 800;
}
.mv-rep-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 12px;
}
.mv-rep-card {
  background: var(--mv-card);
  border-radius: var(--mv-radius);
  overflow: hidden;
  box-shadow: var(--mv-shadow);
  border: 1px solid var(--mv-border);
}
.mv-rep-card__top {
  position: relative;
  padding: 20px 16px 0;
  text-align: center;
  background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
}
.mv-rep-card__photo {
  width: 96px;
  height: 96px;
  margin: 0 auto;
  border-radius: 50%;
  overflow: hidden;
  border: 3px solid #fff;
  box-shadow: 0 0 0 2px var(--mv-theme), 0 6px 16px rgba(15, 23, 42, 0.12);
}
.mv-rep-card__photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.mv-rep-card__badge {
  position: absolute;
  top: 12px;
  right: 12px;
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 4px 10px;
  border-radius: 999px;
  background: #bd0202;
  color: #fff;
  font-size: 11px;
  font-weight: 700;
}
.mv-rep-card__body {
  padding: 14px 16px 16px;
  text-align: center;
}
.mv-rep-card__name {
  margin: 0 0 8px;
  font-size: 17px;
  font-weight: 800;
  line-height: 1.35;
  color: var(--mv-text);
}
.mv-rep-card__role {
  display: inline-block;
  margin-bottom: 12px;
  padding: 5px 12px;
  border-radius: 999px;
  background: #e8f1f7;
  color: var(--mv-theme);
  font-size: 12px;
  font-weight: 700;
  line-height: 1.3;
}
.mv-rep-card__meta {
  display: flex;
  flex-direction: column;
  gap: 8px;
  padding-top: 12px;
  border-top: 1px dashed var(--mv-border);
}
.mv-rep-card__phone {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  font-size: 13px;
  font-weight: 600;
  color: var(--mv-muted);
  text-decoration: none;
}
.mv-rep-card__phone i { color: var(--mv-theme); }
.mv-rep-card__posts {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 6px 12px;
  border-radius: 8px;
  background: var(--mv-bg);
  border: 1px solid var(--mv-border);
  font-size: 12px;
  font-weight: 700;
  color: #475569;
}
.mv-rep-card__posts i { color: #bd0202; }

/* ===== Static pages (terms, privacy, etc.) ===== */
.mv-static-hero {
  display: flex;
  gap: 14px;
  align-items: center;
  background: linear-gradient(135deg, var(--mv-theme) 0%, var(--mv-theme-light) 100%);
  color: #fff;
  border-radius: var(--mv-radius);
  padding: 18px 16px;
  margin-bottom: 14px;
  box-shadow: var(--mv-shadow);
}
.mv-static-hero__icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: rgba(255,255,255,.18);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  flex-shrink: 0;
}
.mv-static-hero__title {
  font-size: 20px;
  font-weight: 700;
  margin: 0 0 4px;
  line-height: 1.35;
}
.mv-static-hero__sub {
  margin: 0;
  font-size: 13px;
  opacity: .9;
}
.mv-static-card {
  background: var(--mv-card);
  border-radius: var(--mv-radius);
  padding: 18px 16px;
  box-shadow: var(--mv-shadow);
  border: 1px solid var(--mv-border);
}
.mv-static-content {
  font-size: 15px;
  line-height: 1.8;
  color: #334155;
  word-wrap: break-word;
}
.mv-static-content > *:first-child { margin-top: 0; }
.mv-static-content > *:last-child { margin-bottom: 0; }
.mv-static-content p {
  margin: 0 0 14px;
}
.mv-static-content h1,
.mv-static-content h2,
.mv-static-content h3,
.mv-static-content h4 {
  color: var(--mv-text);
  font-weight: 800;
  line-height: 1.35;
  margin: 22px 0 10px;
}
.mv-static-content h1 { font-size: 22px; }
.mv-static-content h2 { font-size: 19px; }
.mv-static-content h3 { font-size: 17px; }
.mv-static-content h4 { font-size: 15px; }
.mv-static-content ul,
.mv-static-content ol {
  margin: 0 0 14px;
  padding-left: 22px;
}
.mv-static-content li {
  margin-bottom: 8px;
}
.mv-static-content a {
  color: var(--mv-theme);
  font-weight: 600;
  text-decoration: underline;
  text-underline-offset: 2px;
}
.mv-static-content img {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
  margin: 10px 0;
}
.mv-static-content table {
  width: 100%;
  border-collapse: collapse;
  margin: 14px 0;
  font-size: 14px;
  display: block;
  overflow-x: auto;
}
.mv-static-content th,
.mv-static-content td {
  border: 1px solid var(--mv-border);
  padding: 8px 10px;
  text-align: left;
}
.mv-static-content th {
  background: var(--mv-bg);
  font-weight: 700;
}
.mv-static-content blockquote {
  margin: 14px 0;
  padding: 12px 14px;
  border-left: 4px solid var(--mv-theme);
  background: var(--mv-bg);
  border-radius: 0 8px 8px 0;
  color: var(--mv-muted);
}

/* Side menu (mmenu) */
.mm-menu,
.mm-navbar,
.mm-listview > li > a,
.mm-listview > li > span,
.mm-navbar .mm-title,
.mm-navbar__title,
.mm-menu .mm-navbar a,
.mm-menu .mm-navbar > * {
  color: #fff !important;
}
.mm-menu i.fa,
.mm-listview i.fa,
.mm-menu i.las,
.mm-listview i.las {
  color: #fff !important;
  margin-right: 8px;
  min-width: 16px;
  text-align: center;
}
.menu-lang-switcher--mmenu > span .las.la-language {
  font-size: 18px;
}
.mm-menu .mm-btn::before,
.mm-menu .mm-btn::after,
.mm-menu .mm-next::after,
.mm-menu .mm-prev::before {
  border-color: #fff !important;
}
.mm-menu .mm-close::before,
.mm-menu .mm-close::after {
  border-color: #fff !important;
}
.mm-listview > li:not(.mm-divider):after {
  border-color: rgba(255, 255, 255, 0.12);
}
.mm-counter {
  color: rgba(255, 255, 255, 0.85) !important;
}

/* Web push bell on mobile */
.wp-fab {
  z-index: 1001;
}
body.has-footer-sticky-ad .wp-fab {
  bottom: 72px;
}

/* Side menu (mmenu) — hide source nav until plugin transforms it */
nav#menu:not(.mm-menu) {
  display: none !important;
}

/* Hide old theme clutter */
.scrollmenu, .header-wrapper .header, .top-date { display: none !important; }

/* Ads */
.mv-ad-wrap { width: 100%; max-width: 100%; }
</style>

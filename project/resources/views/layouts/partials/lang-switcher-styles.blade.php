<style>
.menu-lang-switcher {
  position: relative !important;
}
.menu-lang-switcher__toggle {
  cursor: pointer;
  text-decoration: none !important;
  white-space: nowrap;
}
.menu-lang-switcher__toggle span:before,
.menu-lang-switcher__toggle span:after {
  display: none !important;
}
.menu-lang-switcher > .nav-link:after {
  display: none !important;
}
.menu-lang-switcher__menu {
  position: absolute;
  top: 100%;
  right: 0;
  left: auto;
  min-width: 150px;
  margin: 0;
  padding: 0;
  list-style: none;
  background: #fff;
  border: 1px solid #d9d9d9;
  border-bottom: 2px solid var(--site-menu-home-color, #009135);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16);
  opacity: 0;
  visibility: hidden;
  transform: translateY(8px);
  transition: opacity .2s ease, transform .2s ease, visibility .2s;
  z-index: 10001;
}
.menu-lang-switcher.is-open .menu-lang-switcher__toggle,
.menu-lang-switcher:hover .menu-lang-switcher__toggle {
  background: var(--site-menu-home-color, #009135);
  color: #fff !important;
}
.menu-lang-switcher.is-open .menu-lang-switcher__menu,
.menu-lang-switcher:hover .menu-lang-switcher__menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}
.menu-lang-switcher__menu li {
  border-bottom: 1px solid #ececec;
}
.menu-lang-switcher__menu li:last-child {
  border-bottom: 0;
}
.menu-lang-switcher__menu a,
.menu-lang-switcher__menu a:hover,
.menu-lang-switcher__menu a:focus,
.menu-lang-switcher__menu a.active-lang {
  display: block;
  padding: 10px 14px;
  color: #111 !important;
  font-size: 15px;
  font-weight: 600;
  text-decoration: none !important;
  background: #fff;
  transition: background .2s ease, color .2s ease;
}
.menu-lang-switcher__menu a:hover,
.menu-lang-switcher__menu a:focus,
.menu-lang-switcher__menu a.active-lang {
  background: var(--site-menu-home-color, #009135);
  color: #fff !important;
}
.menu-lang-switcher__menu a.active-lang {
  font-weight: 700;
}
.menu-lang-switcher img,
.menu-lang-switcher .goog-te-gadget,
.menu-lang-switcher .goog-te-gadget-icon,
.menu-lang-switcher iframe {
  display: none !important;
}
@media (max-width: 991.98px) {
  .menu-lang-switcher:hover .menu-lang-switcher__menu {
    opacity: 0;
    visibility: hidden;
    transform: translateY(8px);
  }
  .menu-lang-switcher__menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    left: auto;
    width: auto;
    min-width: 140px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.16);
    border: 1px solid #d9d9d9;
    margin-top: 0;
    transform: translateY(8px);
    display: block;
  }
  .menu-lang-switcher.is-open .menu-lang-switcher__menu {
    display: block;
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }
}
.menu-lang-switcher--mmenu > span .fa-language,
.menu-lang-switcher--mmenu > span .las.la-language {
  margin-right: 8px;
  color: #fff;
}
.mm-menu .menu-lang-switcher--mmenu > span {
  color: #fff !important;
}
.menu-lang-switcher--mmenu > span {
  display: block;
  padding: 12px 20px;
  color: #fff;
  font-size: 17px;
  font-weight: 600;
  cursor: pointer;
}
.menu-lang-switcher--mmenu > ul {
  position: static;
  opacity: 1;
  visibility: visible;
  transform: none;
  box-shadow: none;
  border: 0;
  display: block;
  min-width: 0;
  background: #f7f7f7;
  margin: 0;
  padding: 0;
  list-style: none;
}
.menu-lang-switcher--mmenu > ul > li > a {
  display: block;
  padding: 12px 20px 12px 36px;
  color: #111 !important;
  font-size: 16px;
  font-weight: 600;
  text-decoration: none !important;
  background: transparent;
  border-bottom: 1px solid #ececec;
}
.menu-lang-switcher--mmenu > ul > li:last-child > a {
  border-bottom: 0;
}
.menu-lang-switcher--mmenu > ul > li > a:hover,
.menu-lang-switcher--mmenu > ul > li > a:focus,
.menu-lang-switcher--mmenu > ul > li > a.active-lang {
  background: var(--site-menu-home-color, #009135) !important;
  color: #fff !important;
}
.mm-menu .menu-lang-switcher--mmenu > ul > li > a.active-lang {
  font-weight: 700;
}
iframe.goog-te-banner-frame,
iframe[name="goog-te-banner-frame"],
.goog-te-banner-frame,
.goog-te-balloon-frame,
#goog-gt-tt,
.goog-te-gadget-icon,
.goog-logo-link,
img.goog-te-gadget-icon,
body > .skiptranslate.goog-te-gadget,
.goog-te-gadget-simple,
.skiptranslate > iframe,
body > .skiptranslate > iframe {
  display: none !important;
  visibility: hidden !important;
  height: 0 !important;
  width: 0 !important;
  max-height: 0 !important;
  overflow: hidden !important;
  opacity: 0 !important;
  pointer-events: none !important;
  border: none !important;
  margin: 0 !important;
  padding: 0 !important;
}
body > .skiptranslate:not(#google_translate_element):not(.google-translate-hidden) {
  position: absolute !important;
  left: -9999px !important;
  top: -9999px !important;
  height: 0 !important;
  overflow: hidden !important;
  opacity: 0 !important;
  pointer-events: none !important;
}
html.translated-ltr body,
html.translated-rtl body,
body {
  top: 0 !important;
  margin-top: 0 !important;
  position: static !important;
}
#google_translate_element,
.google-translate-hidden {
  position: fixed !important;
  left: -9999px !important;
  top: -9999px !important;
  width: 0 !important;
  height: 0 !important;
  overflow: hidden !important;
  opacity: 0 !important;
  pointer-events: none !important;
  z-index: -1 !important;
}
</style>

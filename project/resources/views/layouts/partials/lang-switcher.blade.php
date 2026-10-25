<li class="{{ $wrapperClass ?? 'nav-item notranslate menu-lang-switcher' }}">
  <a class="{{ $toggleClass ?? 'nav-link menu-lang-switcher__toggle' }}" href="javascript:void(0)" role="button" aria-haspopup="true" aria-expanded="false">
    <i class="fa fa-language"></i> <span class="lang-menu-label">ভাষা</span>
  </a>
  <ul class="menu-lang-switcher__menu">
    <li><a href="javascript:void(0)" data-site-lang="bn">বাংলা</a></li>
    <li><a href="javascript:void(0)" data-site-lang="en">English</a></li>
  </ul>
</li>

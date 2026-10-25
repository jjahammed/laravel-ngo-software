<div id="google_translate_element" class="google-translate-hidden" aria-hidden="true"></div>
<script defer src="{{ asset('assets/frontend/assets/js/google-translate-switcher.js') }}?v=3"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.menu-lang-switcher__toggle').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      var wrap = btn.closest('.menu-lang-switcher');
      if (!wrap) return;
      document.querySelectorAll('.menu-lang-switcher.is-open').forEach(function (el) {
        if (el !== wrap) el.classList.remove('is-open');
      });
      wrap.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', wrap.classList.contains('is-open') ? 'true' : 'false');
    });
  });

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.menu-lang-switcher')) {
      document.querySelectorAll('.menu-lang-switcher.is-open').forEach(function (el) {
        el.classList.remove('is-open');
        var toggle = el.querySelector('.menu-lang-switcher__toggle');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
      });
    }
  });
});
</script>

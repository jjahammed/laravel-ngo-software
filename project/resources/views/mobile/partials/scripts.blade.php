<script src="{{ asset('assets/frontend/mobile/asset/js/lazyload.js') }}"></script>

<script src="{{ asset('assets/frontend/mobile/asset/js/jquery-2.1.4.min.js') }}"></script>

<script src="{{ asset('assets/frontend/mobile/asset/js/bootstrap.min.js') }}"></script>

<script src="{{ asset('assets/frontend/mobile/asset/js/popper.min.js') }}"></script>

<script src="{{ asset('assets/frontend/mobile/asset/js/jquery.mmenu.all.min.js') }}"></script>

<script>

$(function () {

  var $menu = $('nav#menu');

  if ($menu.length && typeof $menu.mmenu === 'function') {

    $menu.mmenu({

      offCanvas: {

        pageSelector: '#mm-page',

        position: 'left',

        zposition: 'front'

      },

      extensions: ['effect-slide-menu', 'shadow-page', 'shadow-panels'],
      counters: false,
      navbar: {
        title: '{{ __('ক্যাটাগরি') }}'
      },

      navbars: [

        {

          position: 'top',

          content: ['prev', 'title', 'close']

        }

      ]

    });

  }



  $('.scrollup').hide();

  $(window).on('scroll', function () {

    if ($(this).scrollTop() > 400) {

      $('.scrollup').fadeIn();

    } else {

      $('.scrollup').fadeOut();

    }

  });

  $('.scrollup').on('click', function () {

    $('body,html').animate({ scrollTop: 0 }, 800);

    return false;

  });

});

</script>

<script>

(function () {

  var toggle = document.getElementById('mvSearchToggle');

  var panel = document.getElementById('mvSearchPanel');

  if (toggle && panel) {

    toggle.addEventListener('click', function () {

      panel.classList.toggle('is-open');

      var input = panel.querySelector('input');

      if (panel.classList.contains('is-open') && input) {

        input.focus();

      }

    });

  }

})();

</script>



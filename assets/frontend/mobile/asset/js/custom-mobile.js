/*************************************

Template Name: Aganinews.com - Online NewsPaper
Author: Jonayed Islam
Author Url: http://jonayed.com
Version: 1.0
Design and Developed by: Bongosoft Ltd.

****************************************/

(function($) {
  "use strict";
  var $window = $(window),
  $body = $('body');

    /*=================================
         NAVBAR STICKY
    ==================================*/
    // $('.top-nav-main').sticky({
    //  topSpacing: 0
    // });

    /*==========================
            Back To Top
    ============================*/
    $(".scrollup").hide();
      $(window).scroll(function () {
        if ($(this).scrollTop() > 400) {
        	$('.scrollup').fadeIn();
        } else {
        	$('.scrollup').fadeOut();
        }
      });
      $('.scrollup').on('click', function () {
        $('body,html').animate({
        	scrollTop: 0
        }, 800);
        return false;
      });

      // ------------------------------------------------------------------------------ //
      // Toggle Search
      // ------------------------------------------------------------------------------ //
      $(".attr-nav").each(function(){
        $("li.search > a", this).on("click", function(e){
          e.preventDefault();
          $(".top-search").slideToggle();
          });
      });
      $(".input-group-addon.close-search").on("click", function(){
          $(".top-search").slideUp();
      });


})(jQuery);


$(function() {
      $('nav#menu').mmenu({
        extensions	: [ 'effect-slide-menu', 'shadow-page', 'shadow-panels' ],
        counters	: true,
        navbar 		: {
          title		: ' ক্যাটাগরি '
        },
        navbars		: [
           {
            position	: 'top',
            content		: [
              'prev',
              'title',
              'close'
            ]
          }, {
            position	: 'bottom',
            content		: [
              '<a href="#"></a>'
            ]
          }
        ]
      });
    });

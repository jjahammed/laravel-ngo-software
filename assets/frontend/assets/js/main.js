(function ($) {
	"use strict";

    jQuery(document).ready(function($){

		$(".menuIcon").click(function(){
			$(".clickMenu").toggleClass("showMenu")
		})


		$("#wrapper").click( function() {
			$(".icon").toggleClass("close");
		});

		

		$(".searchIcon").click(function(){
			$(".searchBar").addClass("showSearch")
		})

		$(".remove").click(function(){
			$(".searchBar").removeClass("showSearch")
		})



       
 /*---------- menu js start---------*/  
     $('.stellarnav').stellarNav({
				theme: 'dark',
				breakpoint: 660,
				position: 'left',
				phoneBtn: false,
				locationBtn: false,
				sticky:false,
				showArrows:true,
				openingSpeed: 500,
				closingDelay: 500,
               
         });
        
        window.onscroll = function() {myFunction()};

			var header = document.getElementById("myHeader");
			var sticky = header.offsetTop;

			function myFunction() {
			  if (window.pageYOffset > sticky) {
			    header.classList.add("sticky");
			  } else {
			    header.classList.remove("sticky");
			  }
			}
        
/*---------- menu js End---------*/  


	
      
$(".sectionNews-active").owlCarousel({
	loop:false,
	dots:true,
	nav:true,
	autoplay:true,
	smartSpeed: 1000,
	autoplayTimeout:5000,
	navText:["<i class='las la-angle-left'></i>", 
			  "<i class='las la-angle-right'></i>"],
	responsiveClass: true,
	responsive: {
	  0: {
		items: 1,
	  },
	  480: {
		items: 1,
	  },
	  768: {
		items: 1,
	  },
	  1000: {
		items:1,
	  }
	}

});	
      
      
$(".darkNews-active").owlCarousel({
	loop:false,
	dots:true,
	nav:true,
	margin:10,
	autoplay:true,
	autoHeight: true,
	smartSpeed: 1000,
	autoplayTimeout:5000,
	navText:["<i class='las la-angle-left'></i>", 
			  "<i class='las la-angle-right'></i>"],
	responsiveClass: true,
	responsive: {
	  0: {
		items: 1,
	  },
	  480: {
		items: 2,
	  },
	  768: {
		items: 3,
	  },
	  1000: {
		items:3,
	  }
	}

});	
      

     
$('.homeGallery').owlCarousel({
	loop:false,
	margin:10,
	items:1,
	nav:true,
	dots:false,
	autoplay:false,
	smartSpeed: 1000,
	autoplayTimeout:5000,
	navText:["<i class='las la-angle-left'></i>", 
			"<i class='las la-angle-right'></i>"],

  });


  $('.homeGallery1').owlCarousel({
	loop:true,
	margin:10,
	nav:false,
	items:6,
	dots:true,
	center: true,
	autoplay:true,
	smartSpeed: 1000,
	autoplayTimeout:5000,
	responsiveClass: true,
	responsive: {
	  0: {
		items: 3,
	  },
	  480: {
		items: 3,
	  },
	  768: {
		items: 4,
	  },
	  1000: {
		items:6,
	  }
	}
	
  });

		$('.popup').magnificPopup({
			type: 'iframe'
		});


		$('.themeGallery').magnificPopup({
			type: 'image',
		mainClass: 'mfp-with-zoom', 
		gallery:{
					enabled:true
				},

		zoom: {
			enabled: true, 

			duration: 500, // duration of the effect, in milliseconds
			easing: 'ease-in-out', // CSS transition easing function

			opener: function(openerElement) {

			return openerElement.is('img') ? openerElement : openerElement.find('img');
		}
		}

		});






/*****==================================
 * PhotoGallery Active Start
=====================================*****/     
     		  
$('.themesBazar_gallery').slick({
	slidesToShow: 1,
	slidesToScroll: 1,
	arrows: false,
	asNavFor: '.themesBazar_gallery2'
  });
  
  $('.themesBazar_gallery2').slick({
	slidesToShow: 7,
	slidesToScroll: 1,
	asNavFor: '.themesBazar_gallery',
	dots: false,
	arrows: true,
	centerMode: true,
	focusOnSelect: true,
	autoplay: true,
	smartSpeed:1200,
	prevArrow: "<i class='las la-angle-left'></i>",
    nextArrow: "<i class='las la-angle-right'></i>",
	responsive: [
		{
		  breakpoint: 1024,
		  settings: {
			slidesToShow: 3,
			slidesToScroll: 3,
			infinite: true,
		
		  }
		},

		{
		  breakpoint: 600,
		  settings: {
			slidesToShow: 2,
			slidesToScroll: 2
		  }
		},

		{
		  breakpoint: 480,
		  settings: {
			slidesToShow: 3,
			slidesToScroll: 1,
		  }
		}
	]
  });


/*****==================================
 * PhotoGallery Active End
=====================================*****/  
      
       

       $("img.lazyload").lazyload();
        
       $( "#wordpress" ).datepicker();

       if ($('#archive_date_picker').length && typeof $.fn.datepicker === 'function') {
           var bnDigits = {'0':'০','1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯'};
           var bnMonths = ['জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];

           function toBnNum(value) {
               return String(value).replace(/[0-9]/g, function (digit) {
                   return bnDigits[digit] || digit;
               });
           }

           function formatBnDate(year, month, day) {
               return toBnNum(day) + ' ' + bnMonths[month - 1] + ' ' + toBnNum(year);
           }

           function parseIsoDate(value) {
               var match = String(value).match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/);
               if (!match) {
                   return null;
               }
               var date = new Date(parseInt(match[1], 10), parseInt(match[2], 10) - 1, parseInt(match[3], 10));
               return isNaN(date.getTime()) ? null : date;
           }

           function setBnDisplayFromDate(date) {
               if (!date || isNaN(date.getTime())) {
                   return;
               }
               var y = date.getFullYear();
               var m = date.getMonth() + 1;
               var d = date.getDate();
               var iso = y + '-' + ('0' + m).slice(-2) + '-' + ('0' + d).slice(-2);
               $hidden.val(iso);
               $display.val(formatBnDate(y, m, d));
           }

           function setBnDisplayFromIso(isoValue) {
               setBnDisplayFromDate(parseIsoDate(isoValue));
           }

           function toEnNum(value) {
               return String(value).replace(/[০-৯]/g, function (digit) {
                   var idx = '০১২৩৪৫৬৭৮৯'.indexOf(digit);
                   return idx >= 0 ? String(idx) : digit;
               });
           }

           function updateArchiveSelection(inst, dateText) {
               var date = null;

               if (dateText) {
                   date = parseIsoDate(toEnNum(dateText));
                   if (!date) {
                       try {
                           date = $.datepicker.parseDate('yy-mm-dd', toEnNum(dateText));
                       } catch (e) {
                           date = null;
                       }
                   }
               }

               if ((!date || isNaN(date.getTime())) && inst && inst.selectedDay) {
                   var day = parseInt(toEnNum(inst.selectedDay), 10);
                   if (!isNaN(day)) {
                       date = new Date(inst.selectedYear, inst.selectedMonth, day);
                   }
               }

               if ((!date || isNaN(date.getTime())) && inst) {
                   date = $.datepicker._getDate(inst);
               }

               setBnDisplayFromDate(date);
           }

           function bnifyCalendar() {
               /* শুধু সালের অপশন — দিনের সেল বাংলা করলে jQuery UI selectedDay ভেঙে যায় */
               $('.ui-datepicker-bn select.ui-datepicker-year option').each(function () {
                   var text = $(this).text().trim();
                   if (/^\d+$/.test(text)) {
                       $(this).text(toBnNum(text));
                   }
               });
           }

           $.datepicker.regional['bn'] = {
               closeText: 'বন্ধ',
               prevText: 'পূর্ববর্তী',
               nextText: 'পরবর্তী',
               currentText: 'আজ',
               monthNames: bnMonths,
               monthNamesShort: bnMonths,
               dayNames: ['রবিবার','সোমবার','মঙ্গলবার','বুধবার','বৃহস্পতিবার','শুক্রবার','শনিবার'],
               dayNamesShort: ['রবি','সোম','মঙ্গল','বুধ','বৃহ','শুক','শনি'],
               dayNamesMin: ['র','স','ম','ব','ব','শ','শ'],
               weekHeader: 'সপ্ত',
               dateFormat: 'yy-mm-dd',
               firstDay: 0,
               isRTL: false,
               showMonthAfterYear: true,
               yearSuffix: ' সাল'
           };

           var $hidden = $('#archive_date');
           var $display = $('#archive_date_display');
           var $picker = $('#archive_date_picker');
           var initialIso = $hidden.val();
           var initialDate = parseIsoDate(initialIso) || new Date();

           setBnDisplayFromIso(initialIso);

           function openArchiveCalendar() {
               var current = parseIsoDate($hidden.val()) || new Date();
               $picker.datepicker('setDate', current);
               $picker.datepicker('show');
           }

           $('.archive-picker__field').on('click', function (e) {
               e.preventDefault();
               openArchiveCalendar();
           });

           $picker.datepicker($.extend({}, $.datepicker.regional['bn'], {
               defaultDate: initialDate,
               changeMonth: true,
               changeYear: true,
               yearRange: '1990:+0',
               showAnim: 'fadeIn',
               beforeShow: function (input, inst) {
                   inst.dpDiv.addClass('ui-datepicker-bn');
                   setTimeout(bnifyCalendar, 0);
               },
               onChangeMonthYear: function () {
                   setTimeout(bnifyCalendar, 0);
               },
               onSelect: function (dateText, inst) {
                   updateArchiveSelection(inst, dateText);
               },
               onClose: function (dateText, inst) {
                   updateArchiveSelection(inst, dateText);
               }
           }));
       }
     
        
    
			  // Modal js start *******
			  $('.modal-live').magnificPopup({
				type:'inline',
				closeBtnInside:true,
				autoFocusLast: true,
				focus:".modal-titles",
			  });
					
		
        $(window).scroll(function(){
		        if ($(this).scrollTop() > 100) {
		            $('.scrollToTop').fadeIn();
		        } else {
		            $('.scrollToTop').fadeOut();
		        }
		    });

		    //Click event to scroll to top
		    $('.scrollToTop').on('click', function(){
		        $('html, body').animate({scrollTop : 0},800);
		        return false;
		    });
        
//        

    });



  




}(jQuery));	
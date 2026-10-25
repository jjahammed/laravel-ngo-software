(function($) {
    "use strict";

    $( "#icons" ).autocomplete({
        source: icons,
        select: function (event, ui) {
      var value = ui.item.value;
         $('#icons').val(value);
         $('#icn').prop('class', value);
  }
      })
  
  $('#icons').on('change',function(){
      $('#icn').prop('class',$(this).val());
  })
})(jQuery);
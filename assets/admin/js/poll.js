(function($) {
    "use strict";

    var dateToday = new Date();
    var dates =  $( "#from" ).datetimepicker({
    format:'Y-m-d H:i:s',
    minDate:dateToday,
    });

    $("#poll-option").on('click', function(){
        $(".pollOption").append(
            '<div class="poll-option-row">' +
            '<input type="text" name="poll_option[]" class="input-field" placeholder="পোল অপশন লিখুন..." autocomplete="off" required />' +
            '<button type="button" class="poll-option-remove" title="সরান"><i class="fas fa-times"></i></button>' +
            '</div>'
        );
    });

    $(document).on('click', '.poll-option-remove', function(){
        $(this).closest('.poll-option-row').remove();
    });

})(jQuery);
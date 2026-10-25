@php
  $pollVoteUrl = front_route('front.poll.vote');
  $pollResultBase = preg_replace('/0$/', '', front_route('front.poll.result', ['id' => 0]));
@endphp
<script>
$(function () {
  var voteUrl = @json($pollVoteUrl);
  var resultUrlBase = @json($pollResultBase);

  $(document).on('click', '.vote-btn', function (e) {
    e.preventDefault();
    var pollId = $(this).data('id');
    var answerId = $('input[name="poll_answer_id_' + pollId + '"]:checked').val();
    var box = $(this).closest('.poll-box');
    var messageBox = box.find('.poll-message');
    var resultBox = box.find('.poll-result');

    messageBox.html('');

    if (!answerId) {
      messageBox.html(@json(__('Please select an option')));
      return;
    }

    $.ajax({
      url: voteUrl,
      method: 'POST',
      data: {
        _token: @json(csrf_token()),
        poll_question_id: pollId,
        poll_answer_id: answerId
      },
      success: function (res) {
        if (res.status === 'success') {
          var actions = box.find('.home-poll-actions');
          if (actions.length) {
            actions.html(
              '<button type="button" class="home-poll-btn home-poll-btn--voted" disabled><i class="fa fa-check"></i> ' + @json(__('ভোট দিয়েছেন')) + '</button>' +
              '<button type="button" class="home-poll-btn home-poll-btn--result view-result" data-id="' + pollId + '"><i class="fa fa-bar-chart"></i> ' + @json(__('ফলাফল দেখুন')) + '</button>'
            );
          }
          $.get(resultUrlBase + pollId, function (data) {
            resultBox.html(data);
          });
        } else {
          messageBox.html(res.message || @json(__('Error submitting vote')));
        }
      },
      error: function () {
        messageBox.html(@json(__('Error submitting vote')));
      }
    });
  });

  $(document).on('click', '.view-result', function (e) {
    e.preventDefault();
    var pollId = $(this).data('id');
    var resultBox = $(this).closest('.poll-box').find('.poll-result');
    $.get(resultUrlBase + pollId, function (data) {
      resultBox.html(data);
    });
  });
});
</script>

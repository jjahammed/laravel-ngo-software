@php
  $pollItems = $polls ?? $homePolls ?? collect();
@endphp
@if($pollItems->count())
<div class="home-poll-widget">
    <div class="home-poll-widget__head">
        <div class="home-poll-widget__head-left">
            <span class="home-poll-widget__icon"><i class="fa fa-bar-chart"></i></span>
            <h5 class="home-poll-widget__title">{{ __('ভোট গ্রহণ') }}</h5>
        </div>
        <a href="{{ front_route('front.allPollResult') }}" class="home-poll-widget__link">{{ __('পূর্ববর্তী ফলাফল') }}</a>
    </div>

    <div class="home-poll-widget__body">
        @foreach ($pollItems as $poll)
        <div class="home-poll-box poll-box" data-id="{{ $poll->id }}">
            <p class="home-poll-box__question">
                <i class="fa fa-question-circle"></i>
                <span>{{ $poll->question }}</span>
            </p>

            @csrf
            <div class="home-poll-options">
                @foreach ($poll->child as $answer)
                <label class="home-poll-option" for="ans{{ $answer->id }}">
                    <input class="home-poll-option__input" type="radio" name="poll_answer_id_{{ $poll->id }}" value="{{ $answer->id }}" id="ans{{ $answer->id }}">
                    <span class="home-poll-option__radio"></span>
                    <span class="home-poll-option__text">{{ $answer->poll_option }}</span>
                </label>
                @endforeach
            </div>

            @php
                $ip = request()->ip();
                $isVote = App\Models\PollResult::where('poll_question_id', $poll->id)->where('ip_address', $ip)->exists();
            @endphp

            <div class="home-poll-actions">
                @if (!$isVote)
                    <button type="button" class="home-poll-btn home-poll-btn--vote vote-btn" data-id="{{ $poll->id }}">
                        <i class="fa fa-check-circle"></i> {{ __('ভোট দিন') }}
                    </button>
                    <button type="button" class="home-poll-btn home-poll-btn--result view-result" data-id="{{ $poll->id }}">
                        <i class="fa fa-bar-chart"></i> {{ __('ফলাফল দেখুন') }}
                    </button>
                @else
                    <button type="button" class="home-poll-btn home-poll-btn--voted" disabled>
                        <i class="fa fa-check"></i> {{ __('ভোট দিয়েছেন') }}
                    </button>
                    <button type="button" class="home-poll-btn home-poll-btn--result view-result" data-id="{{ $poll->id }}">
                        <i class="fa fa-bar-chart"></i> {{ __('ফলাফল দেখুন') }}
                    </button>
                @endif
            </div>

            <div class="poll-message"></div>
            <div class="poll-result"></div>
        </div>
        @endforeach
    </div>
</div>
@endif

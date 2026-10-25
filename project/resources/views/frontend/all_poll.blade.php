@extends('layouts.front')

@section('meta')
<title>{{ __('ভোটের ফলাফল') }}</title>
@endsection

@section('contents')

@include('frontend.partials.poll-results-page-styles')

@php
    $totalPolls = $polls->count();
    $grandTotalVotes = $polls->sum(fn ($poll) => $poll->results->count());
@endphp

<section class="poll-results-page">
    <div class="container poll-results-page__inner">
        <div class="poll-results-page__hero">
            <div class="poll-results-page__hero-top">
                <div class="poll-results-page__hero-brand">
                    <span class="poll-results-page__hero-icon"><i class="las la-chart-pie"></i></span>
                    <div>
                        <h1 class="poll-results-page__hero-title">{{ __('ভোটের ফলাফল') }}</h1>
                        <p class="poll-results-page__hero-sub">{{ __('ভোটের সরাসরি আপডেট এবং পরিসংখ্যান') }}</p>
                    </div>
                </div>
                <a href="{{ route('frontend.index') }}" class="poll-results-page__home-btn">
                    <i class="las la-home"></i> {{ __('প্রচ্ছদ') }}
                </a>
            </div>
            <div class="poll-results-page__stats">
                <span class="poll-results-page__stat">
                    <i class="las la-poll"></i>
                    {{ __('প্রশ্ন') }}: <strong>{{ bn_num($totalPolls) }}</strong>
                </span>
                <span class="poll-results-page__stat">
                    <i class="las la-user-check"></i>
                    {{ __('ভোট') }}: <strong>{{ bn_num($grandTotalVotes) }}</strong>
                </span>
            </div>
        </div>

        @forelse ($polls as $poll)
            @php
                $answers = $poll->child;
                $results = $poll->results;
                $totalVotes = $results->count();
                $voteCounts = $results->groupBy('poll_answer_id')->map->count();

                $rankedAnswers = $answers->map(function ($answer) use ($voteCounts, $totalVotes) {
                    $count = $voteCounts->get($answer->id, 0);
                    $percent = $totalVotes > 0 ? round(($count / $totalVotes) * 100, 1) : 0;

                    return [
                        'answer' => $answer,
                        'count' => $count,
                        'percent' => $percent,
                    ];
                })->sortByDesc('count')->values();

                $leader = $rankedAnswers->first();
                $leaderLabel = ($totalVotes > 0 && $leader && $leader['count'] > 0)
                    ? $leader['answer']->poll_option
                    : null;
            @endphp

            <article class="poll-results-card">
                <div class="poll-results-card__top">
                    <span class="poll-results-card__badge">
                        <i class="las la-hashtag"></i> {{ __('প্রশ্ন') }} {{ bn_num($loop->iteration) }}
                    </span>
                    @if ($leaderLabel)
                        <span class="poll-results-card__leader-tag">
                            <i class="las la-crown"></i> {{ $leaderLabel }}
                        </span>
                    @endif
                </div>

                <div class="poll-results-card__question-wrap">
                    <h2 class="poll-results-card__question">
                        <span class="poll-results-card__q-icon"><i class="las la-question"></i></span>
                        <span>{{ $poll->question }}</span>
                    </h2>
                </div>

                @if ($totalVotes > 0 && $answers->isNotEmpty())
                    <div class="poll-results-card__body">
                        @foreach ($rankedAnswers as $index => $item)
                            @php
                                $isLeader = $index === 0 && $item['count'] > 0;
                            @endphp
                            <div class="poll-results-option{{ $isLeader ? ' poll-results-option--leader' : '' }}">
                                <div class="poll-results-option__row">
                                    <span class="poll-results-option__rank">{{ bn_num($index + 1) }}</span>
                                    <span class="poll-results-option__text">{{ $item['answer']->poll_option }}</span>
                                    <span class="poll-results-option__stats">
                                        <span class="poll-results-option__percent">{{ $item['percent'] }}%</span>
                                        <span class="poll-results-option__votes">{{ bn_num($item['count']) }} {{ __('ভোট') }}</span>
                                    </span>
                                </div>
                                <div class="poll-results-option__bar">
                                    <div
                                        class="poll-results-option__fill js-poll-bar-fill"
                                        data-width="{{ $item['percent'] }}"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="poll-results-empty">
                        <div class="poll-results-empty__box">
                            <i class="las la-inbox"></i>
                            <p>{{ __('কোন ভোট পড়েনি') }}</p>
                        </div>
                    </div>
                @endif

                <div class="poll-results-card__footer">
                    <span class="poll-results-card__meta">
                        <i class="las la-user-friends"></i>
                        {{ bn_num($totalVotes) }} {{ __('ভোট') }}
                    </span>
                    <span class="poll-results-card__meta poll-results-card__meta--live">
                        <i class="las la-sync"></i>
                        {{ __('সরাসরি আপডেট') }}
                    </span>
                </div>
            </article>
        @empty
            <div class="poll-results-page-empty">
                <i class="las la-poll"></i>
                <h3>কোনো পোল পাওয়া যায়নি</h3>
                <p>বর্তমানে কোনো সক্রিয় পোল নেই।</p>
            </div>
        @endforelse
    </div>
</section>

<script>
(function () {
    function animateBars() {
        document.querySelectorAll('.js-poll-bar-fill').forEach(function (bar) {
            var width = bar.getAttribute('data-width') || '0';
            bar.style.width = '0%';
            requestAnimationFrame(function () {
                bar.style.width = width + '%';
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', animateBars);
    } else {
        animateBars();
    }
})();
</script>
@endsection

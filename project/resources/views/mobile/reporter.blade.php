@extends('layouts.mobile')

@section('title', __('প্রতিনিধির তালিকা'))

@section('meta')
<meta name="Description" content="{{ __('আমাদের সংবাদ পরিবারের প্রতিনিধি ও সাংবাদিকদের পরিচিতি') }}">
@endsection

@section('contents')
@php
  $totalReporters = $reporters->count();
@endphp

<div class="mv-page">
  <ol class="mv-breadcrumb">
    <li><a href="{{ front_route('frontend.index') }}"><i class="fa fa-home"></i> {{ __('প্রচ্ছদ') }}</a></li>
    <li>{{ __('প্রতিনিধি') }}</li>
  </ol>

  <section class="mv-rep-hero">
    <div class="mv-rep-hero__icon"><i class="fa fa-users"></i></div>
    <div>
      <h1 class="mv-rep-hero__title">{{ __('প্রতিনিধির তালিকা') }}</h1>
      <p class="mv-rep-hero__sub">আমাদের সংবাদ পরিবারের প্রতিনিধি ও সাংবাদিকদের পরিচিতি</p>
    </div>
  </section>

  @if ($totalReporters > 0)
    <div class="mv-rep-stat">
      <i class="fa fa-id-badge"></i>
      <span>মোট প্রতিনিধি: <strong>{{ bn_num($totalReporters) }}</strong></span>
    </div>

    <div class="mv-rep-grid">
      @foreach ($reporters as $reporter)
        @php
          $photo = !empty($reporter->photo)
            ? asset('assets/images/admin/'.$reporter->photo)
            : asset('assets/images/noimage.png');
          $postCount = $reporter->posts_count ?? 0;
        @endphp
        <article class="mv-rep-card">
          <div class="mv-rep-card__top">
            <div class="mv-rep-card__photo">
              <img src="{{ $photo }}" alt="{{ $reporter->name }}" loading="lazy">
            </div>
            @if ($postCount > 0)
              <span class="mv-rep-card__badge">
                <i class="fa fa-newspaper-o"></i> {{ bn_num($postCount) }}
              </span>
            @endif
          </div>
          <div class="mv-rep-card__body">
            <h2 class="mv-rep-card__name">{{ $reporter->name }}</h2>
            @if (!empty($reporter->designation))
              <span class="mv-rep-card__role">{{ $reporter->designation }}</span>
            @endif
            <div class="mv-rep-card__meta">
              @if (!empty($reporter->phone))
                <a href="tel:{{ preg_replace('/\s+/', '', $reporter->phone) }}" class="mv-rep-card__phone">
                  <i class="fa fa-phone"></i>
                  <span>{{ bn_num($reporter->phone) }}</span>
                </a>
              @endif
              @if ($postCount > 0)
                <span class="mv-rep-card__posts">
                  <i class="fa fa-file-text-o"></i>
                  প্রকাশিত সংবাদ: {{ bn_num($postCount) }}
                </span>
              @endif
            </div>
          </div>
        </article>
      @endforeach
    </div>
  @else
    <div class="mv-empty">
      <i class="fa fa-user-times"></i>
      <h3>কোনো প্রতিনিধি পাওয়া যায়নি</h3>
      <p>বর্তমানে তালিকায় কোনো প্রতিনিধি যুক্ত নেই।</p>
    </div>
  @endif
</div>
@endsection

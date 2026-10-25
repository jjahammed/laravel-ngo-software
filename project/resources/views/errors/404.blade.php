@extends(is_mobile_view() ? 'layouts.mobile' : 'layouts.front')

@section('meta')
    <title>{{ bn_num('404') }} — {{ __('পৃষ্ঠা পাওয়া যায়নি') }}</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('contents')

@include('errors.partials.404-page-styles')

<section class="error-404-page">
    <div class="error-404-page__inner">
        <div class="error-404-page__icon">
            @if(is_mobile_view())
                <i class="fa fa-chain-broken"></i>
            @else
                <i class="las la-unlink"></i>
            @endif
        </div>
        <h1 class="error-404-page__code">{{ bn_num('404') }}</h1>
        <h2 class="error-404-page__title">{{ __('পৃষ্ঠা পাওয়া যায়নি') }}</h2>
        <p class="error-404-page__text">
            {{ __('আপনি যে পৃষ্ঠাটি খুঁজছেন তা সরানো, মুছে ফেলা বা কখনও ছিল না। অনুগ্রহ করে প্রচ্ছদে ফিরে যান অথবা অন্য লিংক চেষ্টা করুন।') }}
        </p>
        <div class="error-404-page__actions">
            <a href="{{ front_route('frontend.index') }}" class="error-404-page__btn error-404-page__btn--primary">
                @if(is_mobile_view())
                    <i class="fa fa-home"></i>
                @else
                    <i class="las la-home"></i>
                @endif
                {{ __('প্রচ্ছদে ফিরুন') }}
            </a>
            <a href="javascript:history.back()" class="error-404-page__btn error-404-page__btn--ghost">
                @if(is_mobile_view())
                    <i class="fa fa-arrow-left"></i>
                @else
                    <i class="las la-arrow-left"></i>
                @endif
                {{ __('পূর্ববর্তী পৃষ্ঠা') }}
            </a>
        </div>
    </div>
</section>

@endsection

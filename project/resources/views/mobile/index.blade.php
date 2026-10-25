@extends('layouts.mobile')

@section('meta')
<meta name="Description" content="{!! $seo?->meta_description ?? '' !!}">
<meta property="og:title" content="{{ $gs->title }}" />
<meta property="og:description" content="{!! $seo?->meta_description ?? '' !!}" />
<meta property="og:image" content="{{ asset('assets/images/logo/'.($gs->og_baner ?? '')) }}" />
@endsection

@section('contents')
<style>
.mv-home-hero {
    background: linear-gradient(135deg, {{ $gs->theme_color ?? '#0a4466' }}, {{ $gs->footer_color ?? '#012e48' }});
    color: #fff;
    padding: 36px 16px 46px;
    text-align: center;
    border-radius: 0 0 18px 18px;
}
.mv-home-hero__logo { max-height: 60px; margin-bottom: 16px; }
.mv-home-hero__title { font-size: 1.35rem; font-weight: 700; margin-bottom: 8px; }
.mv-home-hero__sub { font-size: .88rem; opacity: .92; }

.mv-home-section { padding: 28px 16px; }
.mv-home-section__title {
    font-size: 1.1rem;
    font-weight: 700;
    color: {{ $gs->theme_color ?? '#0a4466' }};
    text-align: center;
    margin-bottom: 18px;
}

.mv-home-page-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 12px;
    box-shadow: 0 2px 8px rgba(15,23,42,.05);
}
.mv-home-page-card h3 { font-size: .98rem; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
.mv-home-page-card p { color: #64748b; font-size: .84rem; margin-bottom: 10px; }
.mv-home-page-card a { color: {{ $gs->theme_color ?? '#0a4466' }}; font-weight: 600; font-size: .85rem; text-decoration: none; }

.mv-home-contact { background: #f6fafd; }
.mv-home-contact-card {
    background: #fff;
    border-radius: 10px;
    padding: 14px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 2px 8px rgba(15,23,42,.05);
}
.mv-home-contact-card i { font-size: 1.1rem; color: {{ $gs->theme_color ?? '#0a4466' }}; }
.mv-home-contact-card div { color: #334155; font-size: .85rem; word-break: break-word; }

.mv-home-social { text-align: center; padding-top: 6px; }
.mv-home-social a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: {{ $gs->theme_color ?? '#0a4466' }};
    color: #fff;
    margin: 0 5px;
}

.mv-home-subscribe { background: {{ $gs->theme_color ?? '#0a4466' }}; color: #fff; text-align: center; padding: 32px 16px; }
.mv-home-subscribe h2 { font-weight: 700; margin-bottom: 6px; font-size: 1.05rem; }
.mv-home-subscribe p { opacity: .9; margin-bottom: 16px; font-size: .85rem; }
.mv-home-subscribe-form { display: flex; flex-direction: column; gap: 10px; }
.mv-home-subscribe-form input { border: none; border-radius: 8px; padding: 11px 14px; font-size: .9rem; }
.mv-home-subscribe-form button { border: none; border-radius: 8px; padding: 11px; background: #fff; color: {{ $gs->theme_color ?? '#0a4466' }}; font-weight: 700; }
#mv-subscribe-msg { margin-top: 10px; font-size: .82rem; }
</style>

<div class="mv-home-hero">
    @if(!empty($gs->logo))
        <img src="{{ asset('assets/images/logo/'.$gs->logo) }}" alt="{{ $gs->title }}" class="mv-home-hero__logo">
    @endif
    <h1 class="mv-home-hero__title">{{ $gs->title }}</h1>
    @if(!empty($gs->footer_text))
        <p class="mv-home-hero__sub">{{ $gs->footer_text }}</p>
    @endif
</div>

@if(($pages ?? collect())->count())
<div class="mv-home-section">
    <h2 class="mv-home-section__title">{{ __('আমাদের সম্পর্কে') }}</h2>
    @foreach($pages as $page)
        <div class="mv-home-page-card">
            <h3>{{ $page->title }}</h3>
            <p>{{ \Illuminate\Support\Str::limit(strip_tags($page->description), 80) }}</p>
            <a href="{{ route('dynamic.page', $page->slug) }}">{{ __('বিস্তারিত') }} &rarr;</a>
        </div>
    @endforeach
</div>
@endif

<div class="mv-home-section mv-home-contact">
    <h2 class="mv-home-section__title">{{ __('যোগাযোগ') }}</h2>
    @if(!empty($gs->contact_address))
    <div class="mv-home-contact-card"><i class="las la-map-marker"></i><div>{{ $gs->contact_address }}</div></div>
    @endif
    @if(!empty($gs->contact_phone))
    <div class="mv-home-contact-card"><i class="las la-phone"></i><div>{{ $gs->contact_phone }}</div></div>
    @endif
    @if(!empty($gs->email))
    <div class="mv-home-contact-card"><i class="las la-envelope"></i><div>{{ $gs->email }}</div></div>
    @endif

    @if(($social_links ?? collect())->count())
    <div class="mv-home-social">
        @foreach($social_links as $link)
            <a href="{{ $link->link }}" target="_blank" rel="noopener"><i class="{{ $link->icon }}"></i></a>
        @endforeach
    </div>
    @endif
</div>

<div class="mv-home-subscribe">
    <h2>{{ __('নিউজলেটার সাবস্ক্রাইব করুন') }}</h2>
    <p>{{ __('সর্বশেষ খবর সরাসরি আপনার ইমেইলে পান') }}</p>
    <form class="mv-home-subscribe-form" id="mv-subscribe-form">
        @csrf
        <input type="email" name="email" placeholder="{{ __('আপনার ইমেইল') }}" required>
        <button type="submit">{{ __('সাবস্ক্রাইব') }}</button>
    </form>
    <div id="mv-subscribe-msg"></div>
</div>

<script>
document.getElementById('mv-subscribe-form')?.addEventListener('submit', function (e) {
    e.preventDefault();
    var form = e.target;
    var msg = document.getElementById('mv-subscribe-msg');
    fetch(@json(route('front.subscribers.store')), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: new FormData(form)
    })
    .then(function (res) { return res.json(); })
    .then(function (id) {
        var messages = {
            1: "{{ __('সঠিক ইমেইল দিন') }}",
            2: "{{ __('আপনি ইতিমধ্যে সাবস্ক্রাইব করেছেন') }}",
            3: "{{ __('সাবস্ক্রাইব সফল হয়েছে, ধন্যবাদ!') }}"
        };
        msg.textContent = messages[id] || '';
        if (id === 3) { form.reset(); }
    })
    .catch(function () { msg.textContent = "{{ __('একটি সমস্যা হয়েছে, আবার চেষ্টা করুন') }}"; });
});
</script>
@endsection

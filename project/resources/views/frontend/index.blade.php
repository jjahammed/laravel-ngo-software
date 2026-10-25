@extends('layouts.front')
@section('contents')
@section('meta')
<meta name="Description" content="{!! $seo->meta_description ?? '' !!}">
<meta name="Keywords" content="{!! $seo->meta_keys ?? '' !!}">
<meta property="og:title" content="{{ $gs->title }}" />
<meta property="og:description" content="{!! $seo->meta_description ?? '' !!}" />
<meta property="og:image" content="{{ asset('assets/images/logo/'.$gs->og_baner) }}" />
@endsection

<style>
.home-hero {
    background: linear-gradient(135deg, {{ $gs->theme_color ?? '#0a4466' }}, {{ $gs->footer_color ?? '#012e48' }});
    color: #fff;
    padding: 70px 0 90px;
    text-align: center;
}
.home-hero__logo { max-height: 90px; margin-bottom: 24px; }
.home-hero__title { font-size: 2rem; font-weight: 700; margin-bottom: 12px; }
.home-hero__sub { font-size: 1.05rem; opacity: .92; max-width: 640px; margin: 0 auto; }

.home-section { padding: 56px 0; }
.home-section__title {
    font-size: 1.5rem;
    font-weight: 700;
    color: {{ $gs->theme_color ?? '#0a4466' }};
    text-align: center;
    margin-bottom: 36px;
    position: relative;
}
.home-section__title::after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background: {{ $gs->theme_color ?? '#0a4466' }};
    margin: 12px auto 0;
    border-radius: 3px;
}

.home-page-card {
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    padding: 26px 22px;
    height: 100%;
    box-shadow: 0 2px 10px rgba(15,23,42,.05);
    transition: transform .2s ease, box-shadow .2s ease;
}
.home-page-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(15,23,42,.1); }
.home-page-card h3 { font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 10px; }
.home-page-card p { color: #64748b; font-size: .92rem; margin-bottom: 16px; }
.home-page-card a {
    color: {{ $gs->theme_color ?? '#0a4466' }};
    font-weight: 600;
    font-size: .9rem;
    text-decoration: none;
}

.home-contact { background: #f6fafd; }
.home-contact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 22px;
}
.home-contact-card {
    background: #fff;
    border-radius: 12px;
    padding: 24px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(15,23,42,.05);
}
.home-contact-card i {
    font-size: 1.6rem;
    color: {{ $gs->theme_color ?? '#0a4466' }};
    margin-bottom: 12px;
    display: inline-block;
}
.home-contact-card div { color: #334155; font-size: .92rem; word-break: break-word; }

.home-social { text-align: center; padding-top: 8px; }
.home-social a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: {{ $gs->theme_color ?? '#0a4466' }};
    color: #fff;
    margin: 0 6px;
    font-size: 1rem;
}

.home-subscribe { background: {{ $gs->theme_color ?? '#0a4466' }}; color: #fff; text-align: center; padding: 56px 0; }
.home-subscribe h2 { font-weight: 700; margin-bottom: 8px; }
.home-subscribe p { opacity: .9; margin-bottom: 26px; }
.home-subscribe-form { max-width: 480px; margin: 0 auto; display: flex; gap: 10px; }
.home-subscribe-form input {
    flex: 1;
    border: none;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: .95rem;
}
.home-subscribe-form button {
    border: none;
    border-radius: 8px;
    padding: 12px 22px;
    background: #fff;
    color: {{ $gs->theme_color ?? '#0a4466' }};
    font-weight: 700;
    cursor: pointer;
}
#subscribe-msg { margin-top: 14px; font-size: .9rem; }
</style>

<div class="home-hero">
    <div class="container">
        @if(!empty($gs->logo))
            <img src="{{ asset('assets/images/logo/'.$gs->logo) }}" alt="{{ $gs->title }}" class="home-hero__logo">
        @endif
        <h1 class="home-hero__title">{{ $gs->title }}</h1>
        @if(!empty($gs->footer_text))
            <p class="home-hero__sub">{{ $gs->footer_text }}</p>
        @endif
    </div>
</div>

@if(($pages ?? collect())->count())
<div class="home-section">
    <div class="container">
        <h2 class="home-section__title">{{ __('আমাদের সম্পর্কে') }}</h2>
        <div class="row g-4">
            @foreach($pages as $page)
                <div class="col-md-4">
                    <div class="home-page-card">
                        <h3>{{ $page->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($page->description), 100) }}</p>
                        <a href="{{ route('dynamic.page', $page->slug) }}">{{ __('বিস্তারিত') }} <i class="las la-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="home-section home-contact">
    <div class="container">
        <h2 class="home-section__title">{{ __('যোগাযোগ') }}</h2>
        <div class="home-contact-grid">
            @if(!empty($gs->contact_address))
            <div class="home-contact-card">
                <i class="las la-map-marker"></i>
                <div>{{ $gs->contact_address }}</div>
            </div>
            @endif
            @if(!empty($gs->contact_phone))
            <div class="home-contact-card">
                <i class="las la-phone"></i>
                <div>{{ $gs->contact_phone }}</div>
            </div>
            @endif
            @if(!empty($gs->email))
            <div class="home-contact-card">
                <i class="las la-envelope"></i>
                <div>{{ $gs->email }}</div>
            </div>
            @endif
        </div>

        @if(($social_links ?? collect())->count())
        <div class="home-social">
            @foreach($social_links as $link)
                <a href="{{ $link->link }}" target="_blank" rel="noopener"><i class="{{ $link->icon }}"></i></a>
            @endforeach
        </div>
        @endif
    </div>
</div>

<div class="home-subscribe">
    <div class="container">
        <h2>{{ __('নিউজলেটার সাবস্ক্রাইব করুন') }}</h2>
        <p>{{ __('সর্বশেষ খবর সরাসরি আপনার ইমেইলে পান') }}</p>
        <form class="home-subscribe-form" id="subscribe-form">
            @csrf
            <input type="email" name="email" placeholder="{{ __('আপনার ইমেইল') }}" required>
            <button type="submit">{{ __('সাবস্ক্রাইব') }}</button>
        </form>
        <div id="subscribe-msg"></div>
    </div>
</div>

<script>
document.getElementById('subscribe-form')?.addEventListener('submit', function (e) {
    e.preventDefault();
    var form = e.target;
    var msg = document.getElementById('subscribe-msg');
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

@extends('layouts.front')
@section('contents')
@section('meta')
<title>{{ $admin->name }}</title>
<meta property="og:title" content="{{ $admin->name }}" />
@endsection

<style>
.author-archive { padding: 22px 0 40px; background:#f6f7f9; }
.author-bread {
    background:#fff; border:1px solid #e8e8e8; border-radius:8px;
    padding:12px 18px; margin-bottom:18px; font-size:15px; color:#444;
}
.author-bread a { color:#0a4466; text-decoration:none; }

/* News card grid */
.rn-card {
    background:#fff; border:1px solid #ececec; border-radius:10px;
    overflow:hidden; height:100%; transition:.25s; display:flex; flex-direction:column;
}
.rn-card:hover { box-shadow:0 8px 22px rgba(0,0,0,.10); transform:translateY(-4px); }
.rn-card .rn-img { display:block; overflow:hidden; aspect-ratio:16/9; }
.rn-card .rn-img img { width:100%; height:100%; object-fit:cover; transition:.4s; }
.rn-card:hover .rn-img img { transform:scale(1.06); }
.rn-card .rn-body { padding:13px 15px 16px; flex:1; display:flex; flex-direction:column; }
.rn-card .rn-title { font-size:17px; font-weight:700; line-height:1.5; margin:0 0 10px; }
.rn-card .rn-title a { color:#1a1a1a; text-decoration:none; }
.rn-card .rn-title a:hover { color:#0a4466; }
.rn-card .rn-meta { margin-top:auto; font-size:12.5px; color:#777; display:flex; gap:14px; flex-wrap:wrap; }
.rn-card .rn-meta i { color:#0a4466; }

/* Reporter sidebar card */
.reporter-box {
    background:#fff; border:1px solid #e8e8e8; border-radius:10px;
    padding:24px 18px; text-align:center; margin-bottom:22px;
}
.reporter-box .rb-photo img {
    width:120px; height:120px; object-fit:cover; border-radius:50%;
    border:4px solid #0a4466; margin-bottom:14px;
}
.reporter-box .rb-name { font-size:20px; font-weight:700; color:#1a1a1a; margin:0 0 10px; }
.reporter-box .rb-count {
    display:inline-block; background:#0a4466; color:#fff;
    padding:5px 16px; border-radius:20px; font-size:13.5px;
}
.reporter-box .rb-phone { color:#666; font-size:13.5px; margin-top:10px; }

/* Latest sidebar */
.side-block { background:#fff; border:1px solid #e8e8e8; border-radius:10px; overflow:hidden; }
.side-head { background:#0a4466; color:#fff; padding:11px 16px; font-size:16px; font-weight:600; }
.side-item { display:flex; gap:12px; padding:12px 14px; border-bottom:1px solid #f0f0f0; }
.side-item:last-child { border-bottom:0; }
.side-item .si-img { flex:0 0 78px; height:56px; border-radius:6px; overflow:hidden; }
.side-item .si-img img { width:100%; height:100%; object-fit:cover; }
.side-item .si-title { font-size:13.5px; font-weight:600; line-height:1.45; }
.side-item .si-title a { color:#222; text-decoration:none; }
.side-item .si-title a:hover { color:#0a4466; }

.author-pagi { margin-top:26px; }
.author-pagi .pagination-list { display:flex; flex-wrap:wrap; gap:6px; justify-content:center; padding:0; list-style:none; }
.author-pagi .pagination-list li span,
.author-pagi .pagination-list li a {
    display:inline-block; padding:7px 13px; border:1px solid #ddd; border-radius:5px;
    color:#0a4466; text-decoration:none; background:#fff;
}
.author-pagi .pagination-list li.active span { background:#0a4466; color:#fff; border-color:#0a4466; }
.author-pagi .pagination-list li.disabled span { color:#bbb; }
</style>

<div class="author-archive">
    <div class="container">

        <div class="author-bread">
            <a href="{{ route('frontend.index') }}"><i class="las la-home"></i> {{ __('প্রচ্ছদ') }}</a>
            <i class="las la-angle-right"></i>
            <span>{{ $admin->name }} — {{ __('সকল সংবাদ') }}</span>
        </div>

        <div class="row">
            {{-- মোবাইলে প্রতিবেদকের কার্ড সবার উপরে (ডেস্কটপে লুকানো) --}}
            <div class="col-12 d-lg-none">
                <div class="reporter-box">
                    <div class="rb-photo">
                        <img src="{{ $admin->photo ? asset('assets/images/admin/'.$admin->photo) : asset('assets/images/noimage.png') }}" alt="{{ $admin->name }}">
                    </div>
                    <h3 class="rb-name">{{ $admin->name }}</h3>
                    <span class="rb-count">সর্বমোট নিউজ করেছেন : {{ count($all_posts) }}</span>
                    @if($admin->phone)
                        <div class="rb-phone"><i class="las la-phone"></i> {{ $admin->phone }}</div>
                    @endif
                </div>
            </div>

            {{-- Main: reporter's news grid --}}
            <div class="col-lg-8 col-md-8">
                <div class="row">
                    @forelse ($posts as $post)
                        <div class="col-lg-6 col-md-6 col-sm-6 mb-4">
                            <div class="rn-card">
                                <a class="rn-img" href="{{ post_details_url($post) }}">
                                    <img class="lazyload" src="{{asset('assets/images/logo/'.$gs->lazy_baner)}}" data-src="{{asset('assets/images/post/'.$post->image_big)}}" alt="{{ $post->title }}">
                                </a>
                                <div class="rn-body">
                                    <h4 class="rn-title">
                                        <a href="{{ post_details_url($post) }}">{{ strlen($post->title)>90 ? mb_substr($post->title,0,90,'utf-8').'...' : $post->title }}</a>
                                    </h4>
                                    <div class="rn-meta">
                                        <span><i class="las la-user-edit"></i>লেখকঃ {{ $admin->name }}</span>
                                        <span><i class="las la-clock"></i>প্রকাশের তারিখঃ {{ $post->createdAt() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-lg-12">
                            <div class="rn-card"><div class="rn-body"><p class="text-danger text-center mb-0">{{ __('This reporter has no news.') }}</p></div></div>
                        </div>
                    @endforelse
                </div>

                @if ($posts->hasPages())
                    <div class="author-pagi">
                        <ul class="pagination-list">
                            @if ($posts->onFirstPage())
                                <li class="disabled"><span>« {{__('পূর্ববর্তী')}}</span></li>
                            @else
                                <li><a href="{{ $posts->previousPageUrl() }}" rel="prev">« {{__('পূর্ববর্তী')}}</a></li>
                            @endif

                            @foreach ($posts->links()->elements[0] ?? [] as $page => $url)
                                @if ($page == $posts->currentPage())
                                    <li class="active"><span>{{ $page }}</span></li>
                                @else
                                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach

                            @if ($posts->hasMorePages())
                                <li><a href="{{ $posts->nextPageUrl() }}" rel="next">{{__('পরবর্তী')}} »</a></li>
                            @else
                                <li class="disabled"><span>{{__('পরবর্তী')}} »</span></li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Sidebar: reporter info + latest news --}}
            <div class="col-lg-4 col-md-4">
                <div class="sitebar-fixd" style="position:sticky; top:10px;">

                    {{-- ডেস্কটপে প্রতিবেদকের কার্ড সাইডবারে (মোবাইলে লুকানো) --}}
                    <div class="reporter-box d-none d-lg-block">
                        <div class="rb-photo">
                            <img src="{{ $admin->photo ? asset('assets/images/admin/'.$admin->photo) : asset('assets/images/noimage.png') }}" alt="{{ $admin->name }}">
                        </div>
                        <h3 class="rb-name">{{ $admin->name }}</h3>
                        <span class="rb-count">সর্বমোট নিউজ করেছেন : {{ count($all_posts) }}</span>
                        @if($admin->phone)
                            <div class="rb-phone"><i class="las la-phone"></i> {{ $admin->phone }}</div>
                        @endif
                    </div>

                    @if(isset($latest) && count($latest))
                        <div class="side-block">
                            <div class="side-head">{{ __('সর্বশেষ সংবাদ') }}</div>
                            @foreach($latest as $row)
                                <div class="side-item">
                                    <div class="si-img">
                                        <a href="{{ post_details_url($row) }}">
                                            <img class="lazyload" src="{{asset('assets/images/logo/'.$gs->lazy_baner)}}" data-src="{{asset('assets/images/post/'.$row->image_big)}}" alt="{{ $row->title }}">
                                        </a>
                                    </div>
                                    <div class="si-title">
                                        <a href="{{ post_details_url($row) }}">{{ strlen($row->title)>70 ? mb_substr($row->title,0,70,'utf-8').'...' : $row->title }}</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if(site_ad_html($gs, 'sidebar_ads') !== '')
                        <div class="siteber-add2 mt-3">{!! site_ad_html($gs, 'sidebar_ads') !!}</div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

@endsection

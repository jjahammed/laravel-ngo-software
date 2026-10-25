<!DOCTYPE html>

<html lang="bn">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  @include('layouts.partials.canonical')

  @yield('meta')

  @include('frontend.partials.open-graph-meta')

  <title>

    @hasSection('title')

      @yield('title') — {{ $gs->title ?? config('app.name') }}

    @else

      {{ $gs->title ?? config('app.name') }}

    @endif

  </title>

  <link href="{{ asset('assets/images/'.$gs->favicon) }}" rel="shortcut icon" type="image/png">

  <link href="{{ asset('assets/frontend/mobile/asset/css/bootstrap.min.css') }}" rel="stylesheet">

  <link href="{{ asset('assets/frontend/mobile/asset/css/font-awesome.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/frontend/assets/css/line-awesome.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/frontend/mobile/asset/css/jquery.mmenu.all.css') }}" rel="stylesheet">
  @include('frontend.partials.dynamic-theme-colors')
  @include('mobile.partials.inline-styles')
  <link href="{{ asset('assets/frontend/assets/css/webpush.css') }}?v=2" rel="stylesheet">

  @stack('styles')

</head>

<body class="mv-app">

  @include('mobile.partials.footer-sticky-ad')

  @include('mobile.partials.scrollup')



  <div id="mm-page" class="mv-shell">

    <div class="mv-top">

      @include('mobile.partials.header-wrapper')

      @include('mobile.partials.scrollmenu')

    </div>

    @yield('contents')

    @include('mobile.partials.footer-mobile')

  </div>



  @include('mobile.partials.side-menu')

  @include('mobile.partials.scripts')
  @include('layouts.partials.lang-switcher-assets')

  @include('layouts.partials.webpush-assets')

  @stack('scripts')

</body>

</html>



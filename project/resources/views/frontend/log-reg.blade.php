<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <!-- External CSS libraries -->
    <link type="text/css" rel="stylesheet" href="{{asset('assets/frontend/login/assets/css/bootstrap.min.css')}}">
    <link type="text/css" rel="stylesheet" href="{{asset('assets/frontend/login/assets/fonts/font-awesome/css/font-awesome.min.css')}}">
    <link type="text/css" rel="stylesheet" href="{{asset('assets/frontend/login/assets/fonts/flaticon/font/flaticon.css')}}">
    <!-- Google fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link type="text/css" rel="stylesheet" href="{{asset('assets/frontend/login/assets/css/style.css')}}">
    @if(\App\Support\DemoMode::enabled())
    <style>
        .demo-account-box {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #e5e7eb;
        }
        .demo-account-box__label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
        }
        .demo-account-box__row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .demo-account-box__field {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 13px;
            color: #9ca3af;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .demo-account-box__field--email {
            flex: 1;
            min-width: 0;
        }
        .demo-account-box__field--pass {
            flex: 0 0 88px;
            text-align: center;
        }
        .demo-account-box__use {
            flex-shrink: 0;
            background: #fff;
            border: 1px solid #d97706;
            color: #d97706;
            border-radius: 6px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .demo-account-box__use:hover {
            background: #fff7ed;
            color: #b45309;
            border-color: #b45309;
        }
        @media (max-width: 480px) {
            .demo-account-box__field { flex: 1 1 100%; }
            .demo-account-box__use { width: 100%; }
        }
    </style>
    @endif

</head>
<body id="top">
<div class="page_loader"></div>

<!-- Login 7 start -->
<div class="login-7">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="form-section">
                    <div class="logo">
                        <a href="{{route('frontend.index')}}">
                            <img src="{{asset('assets/images/logo/'.$gs->logo)}}" alt="logo">
                        </a>
                    </div>
                    <h3>Sign Into Your Account</h3>
                    <div class="login-inner-form">
                        <form class="mloginform" action="{{ route('front.login') }}" method="POST">
						  @include('includes.validation.form_validation')
                          @csrf
                            <div class="form-group clearfix">
                                <div class="form-box">
                                    <input name="email" type="email" class="form-control" id="userLoginEmail" placeholder="{{__('Type Email Address')}}" aria-label="Email Address">
                                    <i class="flaticon-mail-2"></i>
                                </div>
                            </div>
                            <div class="form-group clearfix">
                                <div class="form-box">
                                    <input name="password" type="password" class="form-control" autocomplete="off" id="userLoginPassword" placeholder="{{__('Type Password')}}" aria-label="Password">
                                    <i class="flaticon-password"></i>
                                </div>
                            </div>
                            <div class="checkbox form-group clearfix">
                                <div class="form-check float-start">
                                    <input class="form-check-input" type="checkbox" id="remember" id="mrp">
                                    <label class="form-check-label" for="mrp">
                                       {{__('Remember Password')}}
                                    </label>
                                </div>
                                <a href="{{route('front.forgot')}}" class="link-light float-end forgot-password">Forgot your password?</a>
                            </div>
                            <div class="form-group clearfix">
							     {{-- <input type="hidden" name="modal" value="1"> --}}
                                    <input class="mauthdata" type="hidden" value="Authenticating...">
                                <button type="submit" class="btn btn-primary btn-lg btn-theme">{{__('Login')}}</button>
                            </div>

                            @if(\App\Support\DemoMode::enabled())
                            <div class="demo-account-box">
                                <div class="demo-account-box__label">ডেমো একাউন্ট</div>
                                <div class="demo-account-box__row">
                                    <div class="demo-account-box__field demo-account-box__field--email" id="demoUserEmailDisplay" title="{{ \App\Support\DemoMode::userEmail() }}">{{ \App\Support\DemoMode::userEmail() }}</div>
                                    <div class="demo-account-box__field demo-account-box__field--pass" id="demoUserPasswordDisplay">{{ \App\Support\DemoMode::userPassword() }}</div>
                                    <button type="button" class="demo-account-box__use" id="demoUserUseBtn">Use</button>
                                </div>
                            </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Login 7 end -->

<!-- External JS libraries -->
<script src="{{asset('assets/frontend/login/assets/js/jquery-3.6.0.min.js')}}"></script>
<script src="{{asset('assets/frontend/login/assets/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('assets/frontend/login/assets/js/jquery.validate.min.js')}}"></script>
<script src="{{asset('assets/frontend/login/assets/js/app.js')}}"></script>
<script src="{{asset('assets/front/js/login.js')}}"></script>
@if(\App\Support\DemoMode::enabled())
<script>
    document.getElementById('demoUserUseBtn').addEventListener('click', function () {
        document.getElementById('userLoginEmail').value = @json(\App\Support\DemoMode::userEmail());
        document.getElementById('userLoginPassword').value = @json(\App\Support\DemoMode::userPassword());
        document.getElementById('userLoginEmail').focus();
    });
</script>
@endif
<!-- Custom JS Script -->
</body>

</html>

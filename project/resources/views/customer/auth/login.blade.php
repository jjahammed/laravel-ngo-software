<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>গ্রাহক লগইন — {{ $gs->title ?? 'NGO' }}</title>
@php
    $favicon = ($gs->favicon ?? null)
        ? asset('assets/images/' . $gs->favicon)
        : (($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null);
    $loginLogo = ($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null;
@endphp
@if($favicon)
<link rel="icon" href="{{ $favicon }}" type="image/x-icon">
@endif
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    min-height: 100vh;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #00695c 0%, #004d40 60%, #00332b 100%);
    padding: 20px;
}
.login-card {
    background: #fff; width: 100%; max-width: 410px;
    border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.25);
    padding: 38px 34px; text-align: center;
}
.login-logo { margin-bottom: 18px; }
.login-logo img { max-height: 66px; width: auto; object-fit: contain; }
.login-logo .fallback {
    width: 64px; height: 64px; margin: 0 auto; border-radius: 16px;
    background: #00695c; color: #fff; display: flex; align-items: center;
    justify-content: center; font-size: 26px;
}
.login-title { font-size: 21px; font-weight: 700; color: #004d40; margin-bottom: 4px; }
.login-subtitle { font-size: 13px; color: #7f8c8d; margin-bottom: 26px; }
.form-group { margin-bottom: 18px; text-align: left; }
.form-label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #2c3e50; }
.input-wrap { position: relative; }
.input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9aa5ac; font-size: 14px; }
.form-control {
    width: 100%; padding: 12px 14px 12px 40px; border: 1.5px solid #dce1e7;
    border-radius: 9px; font-size: 14.5px; transition: border .2s; color: #2c3e50;
}
.form-control:focus { outline: none; border-color: #00695c; box-shadow: 0 0 0 3px rgba(0,105,92,.12); }
.btn-login {
    width: 100%; padding: 12px; border: none; border-radius: 9px; cursor: pointer;
    background: #00695c; color: #fff; font-size: 15px; font-weight: 700; margin-top: 6px;
    transition: background .2s;
}
.btn-login:hover { background: #004d40; }
.alert {
    padding: 11px 15px; border-radius: 9px; font-size: 13.5px; margin-bottom: 18px;
    display: flex; align-items: center; gap: 8px; text-align: left;
}
.alert-danger { background: #fce8e6; color: #c5221f; border-left: 4px solid #e74c3c; }
.alert-success { background: #e6f4ea; color: #188038; border-left: 4px solid #188038; }
.login-foot { margin-top: 22px; font-size: 12px; color: #9aa5ac; }
</style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">
        @if($loginLogo)
            <img src="{{ $loginLogo }}" alt="Logo">
        @else
            <div class="fallback"><i class="fa fa-users"></i></div>
        @endif
    </div>
    <div class="login-title">গ্রাহক প্যানেল</div>
    <div class="login-subtitle">আপনার হিসাবে প্রবেশ করুন</div>

    @if(session('error'))
        <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-triangle"></i>
            <div>@foreach($errors->all() as $error){{ $error }}<br>@endforeach</div>
        </div>
    @endif

    <form action="{{ route('customer.login.submit') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">অ্যাকাউন্ট নম্বর / ফোন</label>
            <div class="input-wrap">
                <i class="fa fa-user"></i>
                <input type="text" name="login" class="form-control" value="{{ old('login') }}" placeholder="হিসাব নম্বর বা মোবাইল নম্বর" required autofocus>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">পাসওয়ার্ড</label>
            <div class="input-wrap">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="পাসওয়ার্ড" required>
            </div>
        </div>
        <button type="submit" class="btn-login"><i class="fa fa-sign-in-alt"></i> লগইন</button>
    </form>

    <div class="login-foot">&copy; {{ date('Y') }} {{ $gs->title ?? 'NGO Management' }}</div>
</div>
</body>
</html>

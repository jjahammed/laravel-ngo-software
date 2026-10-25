<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>স্টাফ লগইন — {{ $gs->title ?? 'Staff' }}</title>
@php
    $favicon = ($gs->favicon ?? null)
        ? asset('assets/images/' . $gs->favicon)
        : (($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null);
    $loginLogo = ($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null;
@endphp
@if($favicon)
<link rel="icon" href="{{ $favicon }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
@endif
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
    --primary: #6a1b9a;
    --primary-dark: #4a148c;
    --danger: #e74c3c;
    --text: #2c3e50;
    --text-light: #7f8c8d;
    --border: #dce1e7;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #6a1b9a 0%, #4a148c 50%, #38006b 100%);
    padding: 20px; color: var(--text);
}
.login-wrap { width: 100%; max-width: 420px; }
.login-card {
    background: #fff; border-radius: 16px; overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,.3);
}
.login-head {
    padding: 32px 32px 20px; text-align: center;
    border-bottom: 1px solid var(--border);
}
.login-head .logo-box {
    width: 84px; height: 84px; margin: 0 auto 14px; border-radius: 18px;
    background: var(--primary-dark); display: flex; align-items: center; justify-content: center;
    overflow: hidden; box-shadow: 0 8px 20px rgba(106,27,154,.35);
}
.login-head .logo-box img { max-width: 100%; max-height: 100%; object-fit: contain; }
.login-head .logo-box .fallback { color: #fff; font-size: 30px; }
.login-head h1 { font-size: 21px; font-weight: 700; color: var(--primary-dark); }
.login-head p { font-size: 13px; color: var(--text-light); margin-top: 4px; }
.login-body { padding: 28px 32px 34px; }
.form-group { margin-bottom: 18px; }
.form-label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; }
.input-icon { position: relative; }
.input-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-light); font-size: 14px; }
.form-control {
    width: 100%; padding: 12px 14px 12px 40px; border: 1.5px solid var(--border);
    border-radius: 9px; font-size: 14px; transition: border .2s;
}
.form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(106,27,154,.12); }
.btn-login {
    width: 100%; padding: 13px; border: none; border-radius: 9px; cursor: pointer;
    background: var(--primary); color: #fff; font-size: 15px; font-weight: 700;
    transition: background .2s; display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-login:hover { background: var(--primary-dark); }
.alert {
    padding: 11px 15px; border-radius: 8px; font-size: 13px; margin-bottom: 18px;
    display: flex; align-items: center; gap: 8px;
}
.alert-danger { background: #fce8e6; color: #c5221f; border-left: 4px solid var(--danger); }
.login-foot { text-align: center; margin-top: 18px; font-size: 12px; color: rgba(255,255,255,.75); }
</style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="login-head">
            <div class="logo-box">
                @if($loginLogo)
                    <img src="{{ $loginLogo }}" alt="Logo">
                @else
                    <i class="fa fa-user-shield fallback"></i>
                @endif
            </div>
            <h1>স্টাফ প্যানেল</h1>
            <p>আপনার অ্যাকাউন্টে লগইন করুন</p>
        </div>
        <div class="login-body">
            @if(session('error'))
                <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i>
                    <div>@foreach($errors->all() as $error){{ $error }}<br>@endforeach</div>
                </div>
            @endif

            <form action="{{ route('staff.login.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">আইডি / ইমেইল / ফোন</label>
                    <div class="input-icon">
                        <i class="fa fa-user"></i>
                        <input type="text" name="login" class="form-control" value="{{ old('login') }}" placeholder="কর্মচারী আইডি, ইমেইল বা ফোন" required autofocus>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">পাসওয়ার্ড</label>
                    <div class="input-icon">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="পাসওয়ার্ড" required>
                    </div>
                </div>
                <button type="submit" class="btn-login"><i class="fa fa-sign-in-alt"></i> লগইন করুন</button>
            </form>
        </div>
    </div>
    <div class="login-foot">&copy; {{ date('Y') }} {{ $gs->title ?? 'Staff Panel' }}</div>
</div>
</body>
</html>

@php
    $ngo = \App\Models\Ngo\NgoSetting::current();
    $brandName = $ngo->org_name ?: ($gs->title ?? 'NGO Admin');
    $brandShort = $ngo->org_short_name ?: 'NGO';
    $logoUrl = $ngo->logoUrl()
        ?? (($gs->logo ?? null) ? asset('assets/images/logo/'.$gs->logo) : null);
    $faviconUrl = $ngo->faviconUrl()
        ?? (($gs->favicon ?? null) ? asset('assets/images/'.$gs->favicon) : null)
        ?? $logoUrl;
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>এডমিন লগইন | {{ $brandName }}</title>
    @if($faviconUrl)
    <link rel="shortcut icon" href="{{ $faviconUrl }}" type="image/x-icon">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --ink: #062636;
            --teal: #0f4c63;
            --teal-mid: #1a6b86;
            --sea: #2a9d8f;
            --line: rgba(15, 76, 99, 0.12);
            --muted: #5a7380;
            --danger: #c0392b;
            --ok: #1e7a4a;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { min-height: 100%; }

        body {
            font-family: "Hind Siliguri", sans-serif;
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 18px;
            background:
                radial-gradient(900px 520px at 15% 10%, rgba(42, 157, 143, 0.28), transparent 55%),
                radial-gradient(780px 480px at 90% 85%, rgba(26, 107, 134, 0.35), transparent 50%),
                linear-gradient(155deg, #041c28 0%, #0f4c63 48%, #12657a 100%);
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            opacity: 0.18;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,0.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.08) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(circle at center, #000 25%, transparent 80%);
            animation: gridDrift 28s linear infinite;
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            animation: floatY 9s ease-in-out infinite;
        }

        .orb--a {
            width: 220px;
            height: 220px;
            top: 8%;
            right: 10%;
            background: rgba(42, 157, 143, 0.22);
        }

        .orb--b {
            width: 140px;
            height: 140px;
            bottom: 12%;
            left: 8%;
            background: rgba(232, 244, 242, 0.1);
            animation-delay: -3s;
        }

        .login {
            width: min(100%, 420px);
            position: relative;
            z-index: 1;
            animation: riseIn 0.7s ease both;
        }

        .login__brand {
            text-align: center;
            margin-bottom: 22px;
            color: #f7fcfb;
        }

        .login__logo {
            width: auto;
            max-width: min(280px, 70vw);
            height: auto;
            margin: 0 auto 16px;
            border: 0;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: visible;
        }

        .login__logo img {
            width: 100%;
            max-width: min(280px, 70vw);
            max-height: 120px;
            height: auto;
            object-fit: contain;
            display: block;
        }

        .login__logo span {
            font-family: "Sora", sans-serif;
            font-weight: 700;
            font-size: 36px;
            color: #f7fcfb;
        }

        .login__name {
            font-family: "Sora", sans-serif;
            font-size: clamp(1.45rem, 4vw, 1.85rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.2;
        }

        .login__tag {
            margin-top: 8px;
            font-size: 0.98rem;
            color: rgba(247, 252, 251, 0.72);
        }

        .login__box {
            background: rgba(247, 251, 250, 0.96);
            border: 1px solid rgba(255,255,255,0.35);
            border-radius: 22px;
            padding: 28px 24px 24px;
            box-shadow: 0 24px 60px rgba(6, 38, 54, 0.28);
            backdrop-filter: blur(10px);
        }

        .login__box h1 {
            font-family: "Sora", sans-serif;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 6px;
            text-align: center;
        }

        .login__lead {
            text-align: center;
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .alert {
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 14px;
            font-size: 0.95rem;
            line-height: 1.45;
            border: 1px solid transparent;
        }

        .alert-info { background: #e8f3f8; color: var(--teal); border-color: #c5dde8; }
        .alert-success { background: #e8f7ee; color: var(--ok); border-color: #c6e8d2; }
        .alert-danger { background: #fdeeee; color: var(--danger); border-color: #f3c9c5; }

        .alert .close {
            float: right;
            background: none;
            border: 0;
            font-size: 1.2rem;
            line-height: 1;
            cursor: pointer;
            color: inherit;
            opacity: 0.65;
        }

        .field { margin-bottom: 14px; }

        .field label {
            display: block;
            font-size: 0.92rem;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .field__box { position: relative; }

        .field__box > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 0.95rem;
            pointer-events: none;
        }

        .field__box input {
            width: 100%;
            height: 52px;
            padding: 0 16px 0 42px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
            color: var(--ink);
            font-family: inherit;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field__box input:focus {
            border-color: var(--teal-mid);
            box-shadow: 0 0 0 4px rgba(26, 107, 134, 0.12);
        }

        .field__toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            padding: 6px;
        }

        .field__box--pass input { padding-right: 44px; }

        .login__row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 4px 0 18px;
            flex-wrap: wrap;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.92rem;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--teal-mid);
        }

        .forgot {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--teal-mid);
            text-decoration: none;
        }

        .forgot:hover { color: var(--ink); }

        .submit-btn {
            width: 100%;
            height: 52px;
            border: 0;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--teal) 0%, var(--sea) 100%);
            color: #fff;
            font-family: "Sora", sans-serif;
            font-size: 0.98rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(15, 76, 99, 0.28);
            transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(15, 76, 99, 0.34);
            filter: brightness(1.03);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: wait;
            transform: none;
        }

        .demo-box {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px dashed var(--line);
        }

        .demo-box__label {
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .demo-box__row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .demo-box__chip {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 0.85rem;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .demo-box__chip--email { flex: 1; min-width: 0; }

        .demo-box__use {
            border: 1px solid var(--sea);
            background: rgba(42, 157, 143, 0.08);
            color: var(--teal);
            border-radius: 10px;
            padding: 9px 16px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .login__foot {
            margin-top: 18px;
            text-align: center;
            font-size: 0.85rem;
            color: rgba(247, 252, 251, 0.55);
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatY {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-16px); }
        }

        @keyframes gridDrift {
            from { transform: translate3d(0, 0, 0); }
            to { transform: translate3d(48px, 48px, 0); }
        }

        @media (max-width: 480px) {
            .login__box { padding: 24px 18px 20px; }
            .demo-box__chip { flex: 1 1 100%; }
            .demo-box__use { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="orb orb--a" aria-hidden="true"></div>
    <div class="orb orb--b" aria-hidden="true"></div>

    <main class="login">
        <div class="login__brand">
            <div class="login__logo">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $brandName }}">
                @else
                    <span>{{ mb_substr($brandShort, 0, 2) }}</span>
                @endif
            </div>
            <div class="login__name">{{ $brandName }}</div>
            <p class="login__tag">এডমিন প্যানেলে প্রবেশ করুন</p>
        </div>

        <div class="login__box">
            <h1>লগইন করুন</h1>
            <p class="login__lead">ইমেইল ও পাসওয়ার্ড দিয়ে সাইন ইন করুন</p>

            @include('includes.admin.form-login')

            <form id="loginform" action="{{ route('admin.login') }}" method="POST" autocomplete="on">
                @csrf

                <div class="field">
                    <label for="loginEmail">ইমেইল</label>
                    <div class="field__box">
                        <i class="fa-regular fa-envelope"></i>
                        <input
                            name="email"
                            id="loginEmail"
                            type="email"
                            placeholder="admin@example.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="field">
                    <label for="loginPassword">পাসওয়ার্ড</label>
                    <div class="field__box field__box--pass">
                        <i class="fa-solid fa-lock"></i>
                        <input
                            name="password"
                            id="loginPassword"
                            type="password"
                            placeholder="••••••••"
                            required
                        >
                        <button type="button" class="field__toggle" id="togglePassword" aria-label="Show password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="login__row">
                    <label class="remember" for="rp">
                        <input type="checkbox" name="remember" id="rp" {{ old('remember') ? 'checked' : '' }}>
                        মনে রাখুন
                    </label>
                    <a href="{{ route('admin.forgot') }}" class="forgot">পাসওয়ার্ড ভুলে গেছেন?</a>
                </div>

                <input id="authdata" type="hidden" value="{{ __('Authenticating...') }}">
                <button type="submit" class="submit-btn">প্রবেশ করুন</button>

                @if(\App\Support\DemoMode::enabled())
                <div class="demo-box">
                    <div class="demo-box__label">ডেমো একাউন্ট</div>
                    <div class="demo-box__row">
                        <div class="demo-box__chip demo-box__chip--email" title="{{ \App\Support\DemoMode::adminEmail() }}">
                            {{ \App\Support\DemoMode::adminEmail() }}
                        </div>
                        <div class="demo-box__chip">{{ \App\Support\DemoMode::adminPassword() }}</div>
                        <button type="button" class="demo-box__use" id="demoUseBtn">Use</button>
                    </div>
                </div>
                @endif
            </form>
        </div>

        <p class="login__foot">© {{ date('Y') }} {{ $brandShort }}</p>
    </main>

<script src="{{ asset('assets/frontend/login/assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/admin/js/myscript.js') }}"></script>
@if(\App\Support\DemoMode::enabled())
<script>
    document.getElementById('demoUseBtn').addEventListener('click', function () {
        document.getElementById('loginEmail').value = @json(\App\Support\DemoMode::adminEmail());
        document.getElementById('loginPassword').value = @json(\App\Support\DemoMode::adminPassword());
        document.getElementById('loginEmail').focus();
    });
</script>
@endif
<script>
    (function () {
        var btn = document.getElementById('togglePassword');
        var input = document.getElementById('loginPassword');
        if (!btn || !input) return;
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show
                ? '<i class="fa-regular fa-eye-slash"></i>'
                : '<i class="fa-regular fa-eye"></i>';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    })();

    document.querySelectorAll('.alert .close').forEach(function (el) {
        el.addEventListener('click', function () {
            el.closest('.alert').style.display = 'none';
        });
    });
</script>
</body>
</html>

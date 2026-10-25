<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ __('Super Admin Login') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(-45deg, #312e81, #4f46e5, #6366f1, #7c3aed);
            background-size: 300% 300%;
            animation: shimmer 10s ease infinite;
            color: #0f172a;
        }

        @keyframes shimmer {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.45); }
            70% { box-shadow: 0 0 0 10px rgba(99, 102, 241, 0); }
            100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            border-radius: 22px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
            overflow: hidden;
        }

        .card__head {
            padding: 32px 32px 20px;
            text-align: center;
            background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
            border-bottom: 1px solid #f1f5f9;
        }

        .card__icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            border-radius: 18px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.35);
        }

        .card__head h1 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .card__head p {
            font-size: 0.88rem;
            color: #64748b;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 14px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #6366f1;
            animation: pulse 2s infinite;
        }

        .card__body { padding: 28px 32px 32px; }

        .alert {
            padding: 12px 14px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 0.86rem;
            margin-bottom: 18px;
        }

        .field { margin-bottom: 16px; }

        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .field input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.92rem;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fff;
        }

        .field input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 0.86rem;
            color: #64748b;
        }

        .btn {
            width: 100%;
            padding: 14px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
            transition: transform 0.2s;
        }

        .btn:hover { transform: translateY(-1px); }

        .footer {
            margin-top: 18px;
            text-align: center;
            font-size: 0.75rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card__head">
            <div class="card__icon"><i class="fas fa-user-shield"></i></div>
            <h1>{{ __('Super Admin Access') }}</h1>
            <p>{{ __('Authorized provider login only') }}</p>
            <span class="live-badge">
                <span class="live-dot"></span>
                {{ __('Secure Gateway') }}
            </span>
        </div>

        <div class="card__body">
            @if ($errors->any())
                <div class="alert">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('super.login.submit') }}">
                @csrf

                <div class="field">
                    <label for="email">{{ __('Email Address') }}</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="{{ __('Enter email') }}" required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="password">{{ __('Password') }}</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input id="password" type="password" name="password" placeholder="{{ __('Enter password') }}" required>
                    </div>
                </div>

                <label class="remember">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    {{ __('Remember me') }}
                </label>

                <button type="submit" class="btn">
                    <i class="fas fa-sign-in-alt me-1"></i> {{ __('Login to Dashboard') }}
                </button>
            </form>

            <div class="footer">
                <i class="fas fa-lock"></i> Creative Design Licensing System
            </div>
        </div>
    </div>
</body>
</html>

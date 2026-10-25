<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Cache Cleared') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #ecfdf5 50%, #f8fafc 100%);
            color: #0f172a;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(6px);
            animation: fadeIn 0.35s ease;
        }

        .popup {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow:
                0 24px 60px rgba(15, 23, 42, 0.12),
                0 8px 20px rgba(15, 23, 42, 0.06);
            padding: 36px 32px 28px;
            text-align: center;
            animation: popIn 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .popup__icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .popup__icon::before {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 50%;
            border: 2px solid rgba(16, 185, 129, 0.18);
            animation: pulse 2s ease infinite;
        }

        .popup__icon svg {
            width: 38px;
            height: 38px;
            color: #059669;
            animation: checkDraw 0.6s ease 0.2s both;
        }

        .popup__badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #ecfdf5;
            color: #047857;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .popup__title {
            font-size: 1.55rem;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .popup__text {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #64748b;
            margin-bottom: 24px;
        }

        .popup__list {
            list-style: none;
            text-align: left;
            margin-bottom: 26px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
        }

        .popup__list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            font-size: 0.88rem;
            font-weight: 500;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .popup__list li:last-child { border-bottom: 0; }

        .popup__list li span {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #ecfdf5;
            color: #059669;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.78rem;
        }

        .popup__actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .popup__btn {
            flex: 1;
            min-width: 140px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
        }

        .popup__btn--primary {
            background: linear-gradient(135deg, #059669, #047857);
            color: #fff;
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.25);
        }

        .popup__btn--primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(5, 150, 105, 0.3);
        }

        .popup__btn--ghost {
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .popup__btn--ghost:hover {
            background: #f1f5f9;
        }

        .popup__time {
            margin-top: 18px;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(0.92) translateY(12px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.06); opacity: 0.55; }
        }

        @keyframes checkDraw {
            from { opacity: 0; transform: scale(0.5); }
            to { opacity: 1; transform: scale(1); }
        }

        @media (max-width: 480px) {
            .popup { padding: 28px 20px 22px; border-radius: 16px; }
            .popup__title { font-size: 1.35rem; }
            .popup__actions { flex-direction: column; }
            .popup__btn { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="overlay" aria-hidden="true"></div>

    <div class="popup" role="dialog" aria-labelledby="cache-success-title" aria-modal="true">
        <div class="popup__icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 6L9 17l-5-5"></path>
            </svg>
        </div>

        <div class="popup__badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 6L9 17l-5-5"></path>
            </svg>
            {{ __('Success') }}
        </div>

        <h1 class="popup__title" id="cache-success-title">{{ __('Cache Cleared Successfully') }}</h1>
        <p class="popup__text">{{ __('All application caches have been refreshed. Your site is now running with the latest configuration.') }}</p>

        <ul class="popup__list">
            @foreach ($cleared as $item)
                <li>
                    <span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"></path></svg></span>
                    {{ $item }}
                </li>
            @endforeach
        </ul>

        <div class="popup__actions">
            <a href="{{ $primaryUrl ?? url('/') }}" class="popup__btn popup__btn--primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z"></path>
                    <path d="M9 21V12h6v9"></path>
                </svg>
                {{ $primaryLabel ?? __('Go to Homepage') }}
            </a>
            <a href="javascript:history.back()" class="popup__btn popup__btn--ghost">{{ __('Go Back') }}</a>
        </div>

        <div class="popup__time">{{ __('Cleared at') }}: {{ $clearedAt }}</div>
    </div>
</body>
</html>

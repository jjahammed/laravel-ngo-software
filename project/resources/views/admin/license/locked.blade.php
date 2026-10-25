<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Locked</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 24px; }
        .card { max-width: 520px; width: 100%; background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 32px; text-align: center; }
        h1 { color: #f87171; margin: 0 0 12px; font-size: 1.6rem; }
        p { color: #94a3b8; line-height: 1.6; }
        a { display: inline-block; margin-top: 20px; padding: 12px 20px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 10px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Admin Panel Locked</h1>
        <p>{{ $serverMessage ?? 'Your license could not be verified. Please renew or activate your license to continue.' }}</p>
        <a href="{{ $licenseUrl ?? 'https://www.creativedesign.com.bd/license' }}" target="_blank">Go to Creative Design License</a>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'গ্রাহক প্যানেল') — {{ $gs->title ?? 'NGO' }}</title>
@php
    $favicon = ($gs->favicon ?? null)
        ? asset('assets/images/' . $gs->favicon)
        : (($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null);
@endphp
@if($favicon)
<link rel="icon" href="{{ $favicon }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
<link rel="apple-touch-icon" href="{{ $favicon }}">
@endif
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
    --primary: #00695c;
    --primary-dark: #004d40;
    --primary-light: #e0f2f1;
    --secondary: #2ecc71;
    --warning: #f39c12;
    --danger: #e74c3c;
    --info: #3498db;
    --text: #2c3e50;
    --text-light: #7f8c8d;
    --border: #dce1e7;
    --bg: #f0f4f8;
    --sidebar-w: 260px;
    --header-h: 60px;
    --card-radius: 10px;
    --shadow: 0 2px 12px rgba(0,0,0,0.08);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

/* SIDEBAR */
.ngo-sidebar {
    position: fixed; left: 0; top: 0; width: var(--sidebar-w); height: 100vh;
    background: var(--primary-dark); overflow-y: auto; z-index: 1000;
    display: flex; flex-direction: column;
    transition: transform .3s;
}
.sidebar-logo {
    padding: 16px 16px; border-bottom: 1px solid rgba(255,255,255,.1);
    display: flex; align-items: center; justify-content: center; text-decoration: none;
    background: #fff;
}
.sidebar-logo img { max-width: 100%; max-height: 60px; width: auto; height: auto; object-fit: contain; display: block; }
.sidebar-logo .logo-fallback { width: 44px; height: 44px; background: var(--secondary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 16px; }
.sidebar-title { padding: 12px 16px; text-align: center; color: #fff; font-weight: 700; font-size: 15px; border-bottom: 1px solid rgba(255,255,255,.1); letter-spacing: .3px; }
.sidebar-nav { flex: 1; padding: 10px 0; }
.nav-section { padding: 10px 16px 4px; font-size: 10px; font-weight: 700; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: .8px; }
.nav-item { display: flex; align-items: center; gap: 10px; padding: 9px 20px; color: rgba(255,255,255,.75); text-decoration: none; font-size: 13.5px; transition: all .2s; }
.nav-item:hover, .nav-item.active { background: rgba(255,255,255,.1); color: #fff; border-left: 3px solid var(--secondary); padding-left: 17px; }
.nav-item i { width: 18px; text-align: center; font-size: 14px; }
.nav-item .badge { margin-left: auto; background: var(--secondary); color: #fff; font-size: 10px; padding: 1px 6px; border-radius: 10px; }
.sidebar-footer { padding: 14px 20px; border-top: 1px solid rgba(255,255,255,.1); font-size: 12px; color: rgba(255,255,255,.5); }

/* HEADER */
.ngo-header {
    position: fixed; top: 0; left: var(--sidebar-w); right: 0; height: var(--header-h);
    background: #fff; box-shadow: 0 1px 8px rgba(0,0,0,.08); z-index: 999;
    display: flex; align-items: center; padding: 0 24px; gap: 16px;
}
.header-toggle { display: none; background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text); }
.header-breadcrumb { flex: 1; font-size: 14px; color: var(--text-light); }
.header-breadcrumb span { color: var(--text); font-weight: 600; }
.header-actions { display: flex; align-items: center; gap: 16px; }
.header-user { display: flex; align-items: center; gap: 10px; padding: 6px 10px; border-radius: 8px; transition: background .2s; }
.header-user:hover { background: var(--bg); }
.header-user img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
.header-user .uname { font-size: 13px; font-weight: 600; }
.header-user .urole { font-size: 11px; color: var(--text-light); }
.logout-btn { background: none; border: none; cursor: pointer; color: var(--danger); font-size: 16px; padding: 8px 10px; border-radius: 8px; transition: background .2s; }
.logout-btn:hover { background: #fce8e6; }

/* MAIN */
.ngo-main { margin-left: var(--sidebar-w); margin-top: var(--header-h); padding: 24px; min-height: calc(100vh - var(--header-h)); }

/* CARDS */
.page-header { margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.page-title { font-size: 20px; font-weight: 700; color: var(--text); }
.page-subtitle { font-size: 13px; color: var(--text-light); margin-top: 2px; }
.card { background: #fff; border-radius: var(--card-radius); box-shadow: var(--shadow); overflow: hidden; margin-bottom: 20px; }
.card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
.card-title { font-size: 15px; font-weight: 600; }
.card-body { padding: 20px; }
.card-footer { padding: 12px 20px; border-top: 1px solid var(--border); background: var(--bg); }

/* STAT CARDS */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
.stat-card { background: #fff; border-radius: var(--card-radius); box-shadow: var(--shadow); padding: 20px; display: flex; align-items: center; gap: 16px; }
.stat-icon { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
.stat-icon.blue { background: #e8f0fe; color: #1a73e8; }
.stat-icon.green { background: #e6f4ea; color: #188038; }
.stat-icon.orange { background: #fef3e2; color: #e37400; }
.stat-icon.red { background: #fce8e6; color: #c5221f; }
.stat-icon.purple { background: #f3e8fd; color: #7b1fa2; }
.stat-icon.teal { background: #e0f2f1; color: #00695c; }
.stat-value { font-size: 22px; font-weight: 700; color: var(--text); line-height: 1.2; }
.stat-label { font-size: 12px; color: var(--text-light); }

/* TABLE */
.table-wrap { overflow-x: auto; }
table.ngo-table { width: 100%; border-collapse: collapse; }
.ngo-table th { background: var(--bg); padding: 10px 14px; text-align: left; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--text-light); border-bottom: 2px solid var(--border); white-space: nowrap; }
.ngo-table td { padding: 10px 14px; border-bottom: 1px solid var(--border); font-size: 13.5px; vertical-align: middle; }
.ngo-table tbody tr:hover { background: #fafbfc; }
.ngo-table tfoot td { font-weight: 700; background: var(--bg); }

/* BADGES */
.badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 600; }
.badge-success { background: #e6f4ea; color: #188038; }
.badge-danger { background: #fce8e6; color: #c5221f; }
.badge-warning { background: #fef3e2; color: #e37400; }
.badge-info { background: #e8f0fe; color: #1a73e8; }
.badge-secondary { background: #f1f3f4; color: #5f6368; }
.badge-purple { background: #f3e8fd; color: #7b1fa2; }

/* FORMS */
.form-group { margin-bottom: 18px; }
.form-label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: var(--text); }
.form-control { width: 100%; padding: 9px 13px; border: 1.5px solid var(--border); border-radius: 7px; font-size: 14px; background: #fff; transition: border .2s; color: var(--text); }
.form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,105,92,.1); }
.form-control.is-invalid { border-color: var(--danger); }
.form-text { font-size: 12px; color: var(--text-light); margin-top: 4px; }
.invalid-feedback { font-size: 12px; color: var(--danger); margin-top: 4px; display: block; }
.form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 0 20px; }
.form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0 20px; }
select.form-control { cursor: pointer; }
textarea.form-control { min-height: 90px; resize: vertical; }

/* BUTTONS */
.btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; border-radius: 7px; font-size: 13.5px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; transition: all .2s; }
.btn-sm { padding: 5px 12px; font-size: 12px; }
.btn-primary { background: var(--primary); color: #fff; }
.btn-primary:hover { background: var(--primary-dark); color: #fff; }
.btn-success { background: var(--secondary); color: #fff; }
.btn-success:hover { background: #27ae60; color: #fff; }
.btn-danger { background: var(--danger); color: #fff; }
.btn-danger:hover { background: #c0392b; color: #fff; }
.btn-warning { background: var(--warning); color: #fff; }
.btn-outline { background: transparent; border: 1.5px solid var(--border); color: var(--text); }
.btn-outline:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
.btn-info { background: var(--info); color: #fff; }

/* ALERTS */
.alert { padding: 13px 18px; border-radius: 8px; font-size: 14px; margin-bottom: 18px; display: flex; align-items: center; gap: 10px; }
.alert-success { background: #e6f4ea; color: #188038; border-left: 4px solid #188038; }
.alert-danger { background: #fce8e6; color: #c5221f; border-left: 4px solid var(--danger); }
.alert-warning { background: #fef3e2; color: #e37400; border-left: 4px solid var(--warning); }
.alert-info { background: #e8f0fe; color: #1a73e8; border-left: 4px solid var(--info); }

/* PAGINATION */
.pagination { display: flex; gap: 4px; flex-wrap: wrap; justify-content: center; list-style: none; padding: 0; }
.pagination .page-item .page-link { display: flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 8px; border-radius: 7px; border: 1.5px solid var(--border); font-size: 13px; color: var(--text); text-decoration: none; }
.pagination .page-item.active .page-link { background: var(--primary); color: #fff; border-color: var(--primary); }

/* RESPONSIVE */
@media (max-width: 900px) {
    .ngo-sidebar { transform: translateX(-100%); }
    .ngo-sidebar.open { transform: translateX(0); }
    .ngo-main { margin-left: 0; }
    .ngo-header { left: 0; }
    .header-toggle { display: flex; }
    .form-grid-3 { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .form-grid, .form-grid-3 { grid-template-columns: 1fr; }
    .stats-grid { grid-template-columns: 1fr 1fr; }
    .ngo-main { padding: 16px; }
    .header-user .uname, .header-user .urole { display: none; }
}
</style>
@stack('styles')
</head>
<body>
@php $cu = auth('customer')->user(); @endphp

{{-- SIDEBAR --}}
<aside class="ngo-sidebar" id="ngoSidebar">
    <a href="{{ route('customer.dashboard') }}" class="sidebar-logo">
        @php $sidebarLogo = ($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null; @endphp
        @if($sidebarLogo)
            <img src="{{ $sidebarLogo }}" alt="{{ $gs->title ?? 'Logo' }}">
        @else
            <div class="logo-fallback">GP</div>
        @endif
    </a>
    <div class="sidebar-title">গ্রাহক প্যানেল</div>

    <nav class="sidebar-nav">
        <div class="nav-section">প্রধান</div>
        <a href="{{ route('customer.dashboard') }}" class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            <i class="fa fa-home"></i> ড্যাশবোর্ড
        </a>

        <div class="nav-section">আমার হিসাব</div>
        <a href="{{ route('customer.savings') }}" class="nav-item {{ request()->routeIs('customer.savings*') ? 'active' : '' }}">
            <i class="fa fa-piggy-bank"></i> সঞ্চয় হিসাব
        </a>
        <a href="{{ route('customer.dps') }}" class="nav-item {{ request()->routeIs('customer.dps*') ? 'active' : '' }}">
            <i class="fa fa-calendar-check"></i> ডিপিএস
        </a>
        <a href="{{ route('customer.fdr') }}" class="nav-item {{ request()->routeIs('customer.fdr*') ? 'active' : '' }}">
            <i class="fa fa-certificate"></i> এফডিআর
        </a>
        <a href="{{ route('customer.shares') }}" class="nav-item {{ request()->routeIs('customer.shares') ? 'active' : '' }}">
            <i class="fa fa-chart-pie"></i> শেয়ার
        </a>
        <a href="{{ route('customer.loans') }}" class="nav-item {{ request()->routeIs('customer.loans*') ? 'active' : '' }}">
            <i class="fa fa-hand-holding-usd"></i> ঋণ
        </a>

        <div class="nav-section">স্টেটমেন্ট</div>
        <a href="{{ route('customer.passbook') }}" class="nav-item {{ request()->routeIs('customer.passbook') ? 'active' : '' }}">
            <i class="fa fa-book"></i> পাসবুক
        </a>
        <a href="{{ route('customer.statements') }}" class="nav-item {{ request()->routeIs('customer.statements') ? 'active' : '' }}">
            <i class="fa fa-file-invoice"></i> স্টেটমেন্ট অনুরোধ
        </a>

        <div class="nav-section">সেবা</div>
        <a href="{{ route('customer.complaints') }}" class="nav-item {{ request()->routeIs('customer.complaints*') ? 'active' : '' }}">
            <i class="fa fa-headset"></i> অভিযোগ
        </a>
        <a href="{{ route('customer.profile') }}" class="nav-item {{ request()->routeIs('customer.profile') || request()->routeIs('customer.password') ? 'active' : '' }}">
            <i class="fa fa-user-circle"></i> প্রোফাইল
        </a>
    </nav>

    <div class="sidebar-footer">
        {{ $gs->title ?? 'NGO System' }}
    </div>
</aside>

{{-- HEADER --}}
<header class="ngo-header">
    <button class="header-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
    <div class="header-breadcrumb">
        <span>@yield('page-title', 'ড্যাশবোর্ড')</span>
        @if($cu)<small style="color:var(--text-light);"> • হিসাব নং: {{ $cu->account_number }}</small>@endif
    </div>
    <div class="header-actions">
        <div class="header-user">
            @if($cu && $cu->photo)
                <img src="{{ asset('storage/' . $cu->photo) }}" alt="">
            @else
                <div style="width:32px;height:32px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">
                    {{ mb_substr($cu->name ?? 'G', 0, 1) }}
                </div>
            @endif
            <div>
                <div class="uname">{{ $cu->name ?? '' }}</div>
                <div class="urole">গ্রাহক</div>
            </div>
        </div>
        <form action="{{ route('customer.logout') }}" method="POST" onsubmit="return confirm('আপনি কি লগআউট করতে চান?');">
            @csrf
            <button type="submit" class="logout-btn" title="লগআউট"><i class="fa fa-sign-out-alt"></i></button>
        </form>
    </div>
</header>

{{-- MAIN --}}
<main class="ngo-main">
    @if(session('success'))
        <div class="alert alert-success"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fa fa-exclamation-triangle"></i>
            <ul style="margin:0;padding-left:16px;">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script>
document.getElementById('sidebarToggle').addEventListener('click', function() {
    document.getElementById('ngoSidebar').classList.toggle('open');
});
setTimeout(function() {
    document.querySelectorAll('.alert').forEach(function(el) {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(function() { el.remove(); }, 500);
    });
}, 4000);
</script>
@stack('scripts')
</body>
</html>

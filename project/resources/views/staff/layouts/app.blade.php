<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'স্টাফ প্যানেল') — {{ $gs->title ?? 'Staff' }}</title>
@php
    $favicon = ($gs->favicon ?? null)
        ? asset('assets/images/' . $gs->favicon)
        : (($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null);
    $staff = auth('staff')->user();
@endphp
@if($favicon)
<link rel="icon" href="{{ $favicon }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ $favicon }}" type="image/x-icon">
<link rel="apple-touch-icon" href="{{ $favicon }}">
@endif
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
    --primary: #6a1b9a;
    --primary-dark: #4a148c;
    --primary-light: #f3e5f5;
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
.sidebar-title { color: #fff; font-size: 15px; font-weight: 700; text-align: center; padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,.1); letter-spacing: .3px; }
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
.header-btn { width: 36px; height: 36px; border-radius: 50%; background: var(--bg); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text); font-size: 16px; position: relative; transition: background .2s; }
.header-btn:hover { background: var(--primary-light); color: var(--primary); }
.notif-count { position: absolute; top: -2px; right: -2px; width: 16px; height: 16px; background: var(--danger); color: #fff; font-size: 9px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.header-user { display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 6px 10px; border-radius: 8px; transition: background .2s; }
.header-user:hover { background: var(--bg); }
.header-user img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
.header-user .uname { font-size: 13px; font-weight: 600; }
.header-user .urole { font-size: 11px; color: var(--text-light); }

/* MAIN */
.ngo-main { margin-left: var(--sidebar-w); margin-top: var(--header-h); padding: 24px; min-height: calc(100vh - var(--header-h)); }

/* CARDS */
.page-header { margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
.page-title { font-size: 20px; font-weight: 700; color: var(--text); }
.page-subtitle { font-size: 13px; color: var(--text-light); margin-top: 2px; }
.card { background: #fff; border-radius: var(--card-radius); box-shadow: var(--shadow); overflow: hidden; }
.card + .card { margin-top: 20px; }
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
.form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(106,27,154,.1); }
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
.pagination { display: flex; gap: 4px; flex-wrap: wrap; justify-content: center; }
.pagination .page-item .page-link { display: flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 8px; border-radius: 7px; border: 1.5px solid var(--border); font-size: 13px; color: var(--text); text-decoration: none; }
.pagination .page-item.active .page-link { background: var(--primary); color: #fff; border-color: var(--primary); }

/* CHARTS */
.chart-container { position: relative; height: 250px; }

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
}
</style>
@stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="ngo-sidebar" id="ngoSidebar">
    <a href="{{ route('staff.dashboard') }}" class="sidebar-logo">
        @php
            $sidebarLogo = ($gs->logo ?? null) ? asset('assets/images/logo/' . $gs->logo) : null;
        @endphp
        @if($sidebarLogo)
            <img src="{{ $sidebarLogo }}" alt="{{ $gs->title ?? 'Logo' }}">
        @else
            <div class="logo-fallback">ST</div>
        @endif
    </a>
    <div class="sidebar-title"><i class="fa fa-user-shield"></i> স্টাফ প্যানেল</div>

    <nav class="sidebar-nav">
        <div class="nav-section">প্রধান</div>
        <a href="{{ route('staff.dashboard') }}" class="nav-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
            <i class="fa fa-home"></i> ড্যাশবোর্ড
        </a>

        <div class="nav-section">উপস্থিতি</div>
        <a href="{{ route('staff.attendance') }}" class="nav-item {{ request()->routeIs('staff.attendance') ? 'active' : '' }}">
            <i class="fa fa-clipboard-check"></i> হাজিরা/চেক-ইন
        </a>
        <a href="{{ route('staff.checkin') }}" class="nav-item {{ request()->routeIs('staff.checkin') ? 'active' : '' }}">
            <i class="fa fa-camera"></i> লাইভ চেক-ইন
        </a>

        <div class="nav-section">কাজ ও ছুটি</div>
        <a href="{{ route('staff.tasks') }}" class="nav-item {{ request()->routeIs('staff.tasks') || request()->routeIs('staff.tasks.*') ? 'active' : '' }}">
            <i class="fa fa-tasks"></i> আমার টাস্ক
        </a>
        <a href="{{ route('staff.leaves') }}" class="nav-item {{ request()->routeIs('staff.leaves') ? 'active' : '' }}">
            <i class="fa fa-plane-departure"></i> ছুটির আবেদন
        </a>

        <div class="nav-section">আর্থিক</div>
        <a href="{{ route('staff.salary') }}" class="nav-item {{ request()->routeIs('staff.salary') ? 'active' : '' }}">
            <i class="fa fa-money-bill-wave"></i> বেতন
        </a>
        <a href="{{ route('staff.collections') }}" class="nav-item {{ request()->routeIs('staff.collections') || request()->routeIs('staff.collections.*') ? 'active' : '' }}">
            <i class="fa fa-clipboard-list"></i> কালেকশন
        </a>

        <div class="nav-section">অ্যাকাউন্ট</div>
        <a href="{{ route('staff.profile') }}" class="nav-item {{ request()->routeIs('staff.profile') ? 'active' : '' }}">
            <i class="fa fa-user"></i> প্রোফাইল
        </a>
        <a href="{{ route('staff.password') }}" class="nav-item {{ request()->routeIs('staff.password') ? 'active' : '' }}">
            <i class="fa fa-key"></i> পাসওয়ার্ড
        </a>
    </nav>

    <div class="sidebar-footer">
        {{ $gs->title ?? 'Staff Panel' }}
    </div>
</aside>

{{-- HEADER --}}
<header class="ngo-header">
    <button class="header-toggle" id="sidebarToggle"><i class="fa fa-bars"></i></button>
    <div class="header-breadcrumb">
        {{ $breadcrumb ?? '' }} <span>@yield('page-title', 'ড্যাশবোর্ড')</span>
    </div>
    <div class="header-actions">
        <div class="header-user" style="position:relative;cursor:pointer;">
            @if($staff && $staff->photo)
                <img src="{{ asset('storage/' . $staff->photo) }}" alt="" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
            @else
                <div style="width:32px;height:32px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;">
                    {{ $staff ? mb_substr($staff->name, 0, 1) : 'S' }}
                </div>
            @endif
            <div>
                <div class="uname">{{ $staff->name ?? '' }}</div>
                <div class="urole">{{ $staff->designation ?? 'স্টাফ' }}</div>
            </div>
            <div id="userMenu" style="display:none;position:absolute;top:100%;right:0;background:#fff;box-shadow:0 4px 16px rgba(0,0,0,.12);border-radius:8px;min-width:180px;z-index:1000;margin-top:8px;">
                <a href="{{ route('staff.profile') }}" style="display:block;padding:10px 16px;color:var(--text);text-decoration:none;font-size:13px;"><i class="fa fa-user"></i> প্রোফাইল</a>
                <a href="{{ route('staff.password') }}" style="display:block;padding:10px 16px;color:var(--text);text-decoration:none;font-size:13px;"><i class="fa fa-key"></i> পাসওয়ার্ড</a>
                <form action="{{ route('staff.logout') }}" method="POST" style="border-top:1px solid var(--border);">
                    @csrf
                    <button type="submit" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;padding:10px 16px;color:var(--danger);font-size:13px;font-family:inherit;"><i class="fa fa-sign-out-alt"></i> লগআউট</button>
                </form>
            </div>
        </div>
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
document.addEventListener('click', function(e) {
    const menu = document.getElementById('userMenu');
    const user = document.querySelector('.header-user');
    if (menu && user) {
        if (user.contains(e.target)) {
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        } else {
            menu.style.display = 'none';
        }
    }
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

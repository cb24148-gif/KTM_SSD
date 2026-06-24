<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Management') — KTM eDOIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <script>
        (function(){
            if(localStorage.getItem('edois_sidebar_collapsed')==='true')
                document.documentElement.style.setProperty('--sidebar-w','72px');
        })();
    </script>
    <style>
        :root {
            --ktm-blue:   #003087;
            --ktm-yellow: #FFD100;
            --ktm-navy:   #0a1628;
            --accent:     #a78bfa;
            --accent-rgb: 167,139,250;
            --accent-dark: #7c3aed;
            --sidebar-w:  255px;
        }
        body { background: #f0f2f5; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }

        /* ── Sidebar Shell ── */
        .mgmt-sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--ktm-navy);
            display: flex; flex-direction: column;
            z-index: 1000;
        }

        /* ── Brand ── */
        .sidebar-brand {
            flex-shrink: 0;
            padding: 1.3rem 1.2rem 1rem;
            border-bottom: 3px solid var(--ktm-yellow);
            background: var(--ktm-blue);
        }
        .sidebar-brand .brand-logo {
            display: block;
            width: 130px;
            max-width: 100%;
            height: auto;
            max-height: 50px;
            object-fit: contain;
        }
        .sidebar-brand .brand-title {
            font-size: .68rem; font-weight: 700; letter-spacing: .12em;
            color: var(--ktm-yellow); text-transform: uppercase;
            margin-top: .35rem; line-height: 1.3;
        }
        .sidebar-badge {
            display: inline-block;
            background: #4ade80; color: #000;
            font-size: .58rem; font-weight: 800; letter-spacing: .07em;
            padding: 2px 9px; border-radius: 3px; text-transform: uppercase;
            margin-top: 5px;
        }

        /* ── Navigation ── */
        .sidebar-nav { flex: 1; overflow-y: auto; padding: .4rem 0 .5rem; }
        .sidebar-nav::-webkit-scrollbar { width: 3px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 3px; }

        .sidebar-section {
            font-size: .6rem; font-weight: 700; letter-spacing: .14em;
            color: rgba(255,255,255,.28); text-transform: uppercase;
            padding: 1.05rem 1.2rem .3rem;
        }
        .sidebar-section:first-child { padding-top: .65rem; }

        .sidebar-nav a {
            display: flex; align-items: center; gap: .72rem;
            padding: .58rem 1.05rem .58rem 1.25rem;
            margin: .1rem .65rem;
            color: rgba(255,255,255,.6);
            text-decoration: none; font-size: .875rem; font-weight: 500;
            border-radius: 8px; position: relative;
            transition: background .18s, color .18s;
        }
        .sidebar-nav a .bi {
            font-size: .95rem; width: 18px;
            text-align: center; flex-shrink: 0;
        }
        .sidebar-nav a:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
        }
        .sidebar-nav a.active {
            color: var(--accent);
            background: rgba(var(--accent-rgb), .1);
            font-weight: 600;
        }
        .sidebar-nav a.active::before {
            content: '';
            position: absolute; left: -.65rem; top: .35rem; bottom: .35rem;
            width: 3px; border-radius: 0 3px 3px 0;
            background: var(--accent);
        }

        /* ── Footer ── */
        .sidebar-footer {
            flex-shrink: 0;
            padding: .7rem .9rem .9rem;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: .6rem;
            padding: .3rem .25rem .65rem;
        }
        .sidebar-avatar {
            width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
            background: rgba(167,139,250,.15);
            border: 1.5px solid rgba(167,139,250,.3);
            display: flex; align-items: center; justify-content: center;
            font-size: .75rem; font-weight: 700; color: var(--accent);
            overflow: hidden;
        }
        .sidebar-user-name { font-size: .82rem; font-weight: 600; color: rgba(255,255,255,.85); line-height: 1.2; }
        .sidebar-user-role { font-size: .69rem; color: rgba(255,255,255,.36); margin-top: 1px; }
        .sidebar-logout-btn {
            display: flex; align-items: center; justify-content: center; gap: .45rem;
            width: 100%; padding: .5rem;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 7px;
            color: rgba(255,255,255,.52);
            font-size: .8rem; font-weight: 500;
            cursor: pointer; transition: all .18s;
        }
        .sidebar-logout-btn:hover {
            background: rgba(220,38,38,.15);
            border-color: rgba(220,38,38,.35);
            color: #fca5a5;
        }

        /* ── Main layout ── */
        .mgmt-main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .mgmt-topbar {
            background: #fff; border-bottom: 1px solid #e3e6ea;
            padding: .85rem 1.75rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .mgmt-topbar .page-title { font-size: 1.05rem; font-weight: 700; color: #1a1a2e; margin: 0; }
        .topbar-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--ktm-blue); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 700;
            overflow: hidden;
        }
        .mgmt-content { padding: 1.75rem; flex: 1; }

        /* ── Content area ── */
        .readonly-notice {
            background: #fffbeb; border: 1px solid #fde68a;
            border-radius: 8px; padding: .75rem 1.1rem;
            font-size: .8rem; color: #92400e; margin-bottom: 1.5rem;
        }
        .stat-card {
            background: #fff; border-radius: 10px;
            padding: 1.25rem 1.4rem; border: 1px solid #e8eaed;
        }
        .stat-card .stat-value { font-size: 1.6rem; font-weight: 800; color: #1a1a2e; line-height: 1; }
        .stat-card .stat-label { font-size: .78rem; color: #6b7280; font-weight: 500; margin-top: .2rem; }
        .card { border: 1px solid #e8eaed; border-radius: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid #e8eaed; font-weight: 600; }
        .table th { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; }
        .table td { vertical-align: middle; font-size: .88rem; }

        /* ── Sidebar toggle ── */
        .sidebar-toggle-btn {
            display: none; width: 34px; height: 34px; border-radius: 7px;
            border: 1.5px solid #e5e7eb; background: transparent; color: #6b7280;
            cursor: pointer; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0; padding: 0; line-height: 1;
            transition: background .18s, color .18s, border-color .18s;
        }
        .sidebar-toggle-btn:hover { background: #f3f4f6; color: var(--ktm-blue); border-color: #d1d5db; }
        .topbar-left { display: flex; align-items: center; gap: 12px; }
        @media (min-width: 992px) {
            .sidebar-toggle-btn { display: flex; }
            .mgmt-sidebar { transition: width .25s ease; }
            .mgmt-main    { transition: margin-left .25s ease; }
            .mgmt-sidebar.sidebar-collapsed { width: 72px; }
            .mgmt-sidebar.sidebar-collapsed .nav-label,
            .mgmt-sidebar.sidebar-collapsed .brand-title,
            .mgmt-sidebar.sidebar-collapsed .sidebar-badge,
            .mgmt-sidebar.sidebar-collapsed .sidebar-section,
            .mgmt-sidebar.sidebar-collapsed .sidebar-user-name,
            .mgmt-sidebar.sidebar-collapsed .sidebar-user-role { display: none; }
            .mgmt-sidebar.sidebar-collapsed .sidebar-brand {
                display: flex; align-items: center; justify-content: center; padding: .9rem .5rem;
            }
            .mgmt-sidebar.sidebar-collapsed .brand-logo { width: 46px; max-height: none; }
            .mgmt-sidebar.sidebar-collapsed .sidebar-nav a {
                justify-content: center; padding: .58rem 0; margin: .1rem .5rem; gap: 0;
            }
            .mgmt-sidebar.sidebar-collapsed .sidebar-nav a.active::before { left: -.5rem; }
            .mgmt-sidebar.sidebar-collapsed .sidebar-user { justify-content: center; }
            .mgmt-sidebar.sidebar-collapsed .sidebar-logout-btn { padding: .55rem 0; position: relative; }
            .mgmt-sidebar.sidebar-collapsed .sidebar-nav    { overflow: visible; }
            .mgmt-sidebar.sidebar-collapsed .sidebar-footer { overflow: visible; }
            .mgmt-sidebar.sidebar-collapsed .sidebar-nav a[data-tooltip]::after,
            .mgmt-sidebar.sidebar-collapsed .sidebar-logout-btn[data-tooltip]::after {
                content: attr(data-tooltip);
                position: absolute; left: calc(100% + 10px); top: 50%;
                transform: translateY(-50%);
                background: rgba(10,22,40,.93); color: #fff;
                font-size: .78rem; font-weight: 600; white-space: nowrap;
                padding: 5px 11px; border-radius: 6px;
                pointer-events: none; opacity: 0; z-index: 1050;
                transition: opacity .15s;
            }
            .mgmt-sidebar.sidebar-collapsed .sidebar-nav a[data-tooltip]:hover::after,
            .mgmt-sidebar.sidebar-collapsed .sidebar-logout-btn[data-tooltip]:hover::after { opacity: 1; }
        }
        @media print {
            .mgmt-sidebar, .sidebar-toggle-btn { display: none !important; }
            .mgmt-main { margin-left: 0 !important; width: 100% !important; }
        }
    </style>
</head>
<body>
@php
    $__photo = null;
    if (session('user_id')) {
        $__pp = \App\Models\Module1\Customer::where('user_id', session('user_id'))->value('profile_photo_path');
        if ($__pp && \Illuminate\Support\Facades\Storage::disk('public')->exists($__pp)) {
            $__photo = asset('storage/' . $__pp);
        }
    }
@endphp

<aside class="mgmt-sidebar">

    <div class="sidebar-brand">
        <img src="{{ asset('images/ktmb-logo-cropped.png') }}" alt="KTM" class="brand-logo">
        <div class="brand-title">KTM eDOIS</div>
        <div class="sidebar-badge">Management View</div>
    </div>

    <nav class="sidebar-nav">

        <div class="sidebar-section">Overview</div>
        <a href="{{ route('management.dashboard') }}"
           class="{{ request()->routeIs('management.dashboard') ? 'active' : '' }}"
           data-tooltip="Dashboard">
            <i class="bi bi-speedometer2"></i><span class="nav-label"> Dashboard</span>
        </a>
        <a href="{{ route('profile.show') }}"
           class="{{ request()->routeIs('profile.*') ? 'active' : '' }}"
           data-tooltip="My Profile">
            <i class="bi bi-person-circle"></i><span class="nav-label"> My Profile</span>
        </a>

        <div class="sidebar-section">Reporting &amp; Analytics</div>
        <a href="{{ route('management.invoice-aging') }}"
           class="{{ request()->routeIs('management.invoice-aging') ? 'active' : '' }}"
           data-tooltip="Invoice Aging Report">
            <i class="bi bi-clock-history"></i><span class="nav-label"> Invoice Aging Report</span>
        </a>
        <a href="{{ route('management.invoice-summary') }}"
           class="{{ request()->routeIs('management.invoice-summary') ? 'active' : '' }}"
           data-tooltip="Invoice Summary Report">
            <i class="bi bi-receipt-cutoff"></i><span class="nav-label"> Invoice Summary Report</span>
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-avatar">
                @if($__photo ?? null)
                    <img src="{{ $__photo }}" alt="" style="width:32px;height:32px;object-fit:cover;">
                @else
                    {{ strtoupper(substr(session('username', 'M'), 0, 1)) }}
                @endif
            </div>
            <div>
                <div class="sidebar-user-name">{{ session('username', 'Management') }}</div>
                <div class="sidebar-user-role">Management · View Only</div>
            </div>
        </div>
        <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-logout-btn" data-tooltip="Sign Out">
                <i class="bi bi-box-arrow-right"></i><span class="nav-label"> Sign Out</span>
            </button>
        </form>
    </div>

</aside>

<div class="mgmt-main">
    <div class="mgmt-topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle-btn" id="sidebarToggle" type="button"
                    aria-label="Toggle sidebar" aria-expanded="true" title="Collapse sidebar">
                <i class="bi bi-layout-sidebar" id="sidebarToggleIcon"></i>
            </button>
            <h1 class="page-title">@yield('page-title', 'Management Dashboard')</h1>
        </div>
        <div class="d-flex align-items-center gap-3">
            @include('shared.notification-bell')
            <div class="topbar-avatar">
                @if($__photo ?? null)
                    <img src="{{ $__photo }}" alt="" style="width:34px;height:34px;object-fit:cover;">
                @else
                    {{ strtoupper(substr(session('username', 'M'), 0, 1)) }}
                @endif
            </div>
        </div>
    </div>

    <div class="mgmt-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var KEY = 'edois_sidebar_collapsed';
    var CW  = '72px'; var EW = '255px';
    function isCollapsed() { return localStorage.getItem(KEY) === 'true'; }
    function applyState(collapsed, animate) {
        var s = document.querySelector('.mgmt-sidebar');
        var m = document.querySelector('.mgmt-main');
        var btn = document.getElementById('sidebarToggle');
        var ic  = document.getElementById('sidebarToggleIcon');
        if (!s) return;
        if (!animate) { s.style.transition = 'none'; if (m) m.style.transition = 'none'; }
        s.classList.toggle('sidebar-collapsed', collapsed);
        document.documentElement.style.setProperty('--sidebar-w', collapsed ? CW : EW);
        if (btn) { btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true'); btn.title = collapsed ? 'Expand sidebar' : 'Collapse sidebar'; }
        if (ic) ic.className = collapsed ? 'bi bi-layout-sidebar-reverse' : 'bi bi-layout-sidebar';
        if (!animate) requestAnimationFrame(function () { s.style.transition = ''; if (m) m.style.transition = ''; });
    }
    document.addEventListener('DOMContentLoaded', function () {
        applyState(isCollapsed(), false);
        var btn = document.getElementById('sidebarToggle');
        if (btn) btn.addEventListener('click', function () { var n = !isCollapsed(); localStorage.setItem(KEY, n); applyState(n, true); });
    });
})();
</script>
</body>
</html>

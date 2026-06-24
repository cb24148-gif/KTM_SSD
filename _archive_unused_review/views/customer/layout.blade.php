<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Customer') — KTM eDOIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --ktm-blue:   #003087;
            --ktm-yellow: #FFD100;
            --ktm-navy:   #0a1628;
            --cust-blue:  #1d4ed8;
            --sidebar-w:  260px;
        }
        body { background: #f0f2f5; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }

        .admin-sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--ktm-navy);
            display: flex; flex-direction: column;
            z-index: 1000; overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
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
            font-size: .7rem; font-weight: 700; letter-spacing: .12em;
            color: var(--ktm-yellow); text-transform: uppercase; margin-top: .35rem;
        }
        .sidebar-badge {
            display: inline-block;
            background: var(--cust-blue); color: #fff;
            font-size: .6rem; font-weight: 800; letter-spacing: .08em;
            padding: 2px 8px; border-radius: 2px; text-transform: uppercase; margin-top: 2px;
        }
        .sidebar-section {
            font-size: .65rem; font-weight: 700; letter-spacing: .15em;
            color: rgba(255,255,255,.35); text-transform: uppercase;
            padding: .75rem 1.25rem .35rem;
        }
        .sidebar-nav { padding: .5rem 0; flex: 1; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: .65rem;
            padding: .6rem 1.25rem; color: rgba(255,255,255,.7);
            text-decoration: none; font-size: .88rem; font-weight: 500;
            transition: all .15s; border-left: 3px solid transparent;
        }
        .sidebar-nav a:hover { color: #fff; background: rgba(255,255,255,.07); }
        .sidebar-nav a.active {
            color: #93c5fd; background: rgba(29,78,216,.12);
            border-left-color: #93c5fd;
        }
        .sidebar-nav a .bi { font-size: 1rem; flex-shrink: 0; }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.1);
            font-size: .78rem; color: rgba(255,255,255,.4);
        }
        .sidebar-footer .user-name { color: rgba(255,255,255,.8); font-weight: 600; }

        .admin-main { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .admin-topbar {
            background: #fff; border-bottom: 1px solid #e3e6ea;
            padding: .85rem 1.75rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .admin-topbar .page-title { font-size: 1.05rem; font-weight: 700; color: #1a1a2e; margin: 0; }
        .admin-topbar .breadcrumb { margin: 0; font-size: .8rem; }
        .admin-topbar .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--cust-blue); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 700;
        }
        .admin-content { padding: 1.75rem; flex: 1; }

        .stat-card {
            background: #fff; border-radius: 10px;
            padding: 1.25rem 1.4rem; border: 1px solid #e8eaed;
            transition: transform .15s, box-shadow .15s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.08); }
        .stat-card .stat-icon {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
        }
        .stat-card .stat-value { font-size: 1.6rem; font-weight: 800; color: #1a1a2e; line-height: 1; }
        .stat-card .stat-label { font-size: .78rem; color: #6b7280; font-weight: 500; margin-top: .2rem; }

        .card { border: 1px solid #e8eaed; border-radius: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid #e8eaed; font-weight: 600; }

        .alert { border-radius: 8px; border: none; }
        .alert-info { background: #dbeafe; color: #1e40af; }

        .table th { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: #6b7280; }
        .table td { vertical-align: middle; font-size: .88rem; }

        .btn-sm { font-size: .78rem; padding: .3rem .75rem; border-radius: 6px; }
        .btn-primary { background: var(--cust-blue); border-color: var(--cust-blue); }
        .btn-primary:hover { background: #1e40af; border-color: #1e40af; }

        .status-chip {
            display: inline-block; padding: 2px 10px; border-radius: 20px;
            font-size: .72rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
        }
        .chip-submitted          { background: #dbeafe; color: #1e40af; }
        .chip-under_review       { background: #fef3c7; color: #92400e; }
        .chip-approved           { background: #d1fae5; color: #065f46; }
        .chip-rejected           { background: #fee2e2; color: #991b1b; }
        .chip-finance_review     { background: #fef3c7; color: #92400e; }
        .chip-payment_processing { background: #fed7aa; color: #9a3412; }
        .chip-paid               { background: #d1fae5; color: #065f46; }
    </style>
    @stack('styles')
</head>
<body>

<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('images/ktmb-logo-cropped.png') }}" alt="KTM" class="brand-logo">
        <div class="brand-title">eDOIS Customer</div>
        <div class="sidebar-badge">Customer</div>
    </div>

    <nav class="sidebar-nav">
        <div class="sidebar-section">Overview</div>
        <a href="{{ route('customer.dashboard') }}" class="{{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Customer Dashboard
        </a>

        <div class="sidebar-section">Documents</div>
        <a href="{{ route('customer.dos') }}" class="{{ request()->routeIs('customer.dos') || request()->routeIs('customer.do.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Delivery Orders
        </a>
        <a href="{{ route('customer.invoices') }}" class="{{ request()->routeIs('customer.invoices') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Invoices
        </a>
        <a href="{{ route('customer.payment-status') }}" class="{{ request()->routeIs('customer.payment-status') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i> Payment Status
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-name">{{ session('username', 'Customer') }}</div>
        <div>Customer</div>
        <form action="{{ route('auth.logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary w-100" style="font-size:.75rem;">
                <i class="bi bi-box-arrow-right"></i> Sign Out
            </button>
        </form>
    </div>
</aside>

<div class="admin-main">
    <div class="admin-topbar">
        <div>
            <h1 class="page-title">@yield('page-title', 'Customer Portal')</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}" class="text-decoration-none">Customer</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="topbar-right">
            <span class="text-muted" style="font-size:.8rem;">{{ now()->format('d M Y') }}</span>
            <div class="topbar-avatar">{{ strtoupper(substr(session('username', 'C'), 0, 1)) }}</div>
        </div>
    </div>

    <div class="admin-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>

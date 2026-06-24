@extends('layouts.app')

@section('title', 'Vendor Dashboard - KTM eDOIS')

@section('styles')
<style>
body { background: #f0f4f8 !important; }

.ktm-navbar {
    background: #003087;
    border-bottom: 4px solid #FFD100;
    padding: 0 24px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 12px rgba(0,0,0,0.25);
}
.navbar-brand-wrap {
    display: flex; align-items: center; gap: 12px; text-decoration: none;
}
.navbar-logo-dot {
    height: 32px;
    width: auto;
    flex-shrink: 0;
    display: block;
    object-fit: contain;
}
.navbar-brand-text {
    font-size: 16px; font-weight: 800; color: #fff; letter-spacing: 0.3px;
}
.navbar-brand-text span {
    font-weight: 400; font-size: 12px; color: rgba(255,255,255,0.6); margin-left: 6px;
}
.navbar-actions { display: flex; align-items: center; gap: 4px; }
.nav-link-item {
    display: flex; align-items: center; gap: 6px; padding: 7px 13px;
    border-radius: 7px; font-size: 13px; font-weight: 500;
    color: rgba(255,255,255,0.80); text-decoration: none;
    transition: background 0.2s, color 0.2s;
    background: none; border: none; cursor: pointer;
}
.nav-link-item:hover,
.nav-link-item.active { background: rgba(255,255,255,0.12); color: #fff; }
.nav-link-item.active { color: #FFD100; }
.nav-logout {
    background: rgba(255,209,0,0.12); color: #FFD100;
    border: 1px solid rgba(255,209,0,0.3); margin-left: 6px;
}
.nav-logout:hover { background: #FFD100; color: #1A1A1A; border-color: #FFD100; }

/* ── Content ── */
.main-content { padding: 36px 32px; max-width: 1100px; margin: 0 auto; }

.page-greeting { margin-bottom: 28px; }
.page-greeting h2 { font-size: 26px; font-weight: 800; color: #1A1A1A; }
.page-greeting p  { font-size: 14px; color: #6b7280; margin-top: 4px; }

.info-banner {
    display: flex; align-items: flex-start; gap: 14px;
    background: #fff; border: 1px solid #e5e7eb; border-left: 4px solid #FFD100;
    border-radius: 10px; padding: 18px 20px; margin-bottom: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.info-banner-icon {
    flex-shrink: 0; width: 36px; height: 36px; border-radius: 8px;
    background: #fffbeb; display: flex; align-items: center; justify-content: center;
    color: #a16207; font-size: 18px;
}
.info-banner strong { font-size: 14px; color: #1A1A1A; }
.info-banner p { font-size: 13px; color: #6b7280; margin-top: 3px; }

.module-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}
.module-card {
    background: #fff;
    border-radius: 12px;
    padding: 26px 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e5e7eb;
    display: flex; flex-direction: column; gap: 14px;
    transition: box-shadow 0.2s, transform 0.2s;
}
.module-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.10); transform: translateY(-2px); }
.module-card-icon {
    width: 48px; height: 48px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
}
.icon-blue   { background: rgba(0,48,135,0.10); color: #003087; }
.icon-yellow { background: rgba(255,209,0,0.20); color: #a16207; }
.icon-green  { background: rgba(16,185,129,0.10); color: #059669; }
.module-card h5 { font-size: 16px; font-weight: 700; color: #1A1A1A; margin: 0; }
.module-card p  { font-size: 13px; color: #6b7280; margin: 0; flex: 1; }
.module-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 14px; border-radius: 6px;
    font-size: 12.5px; font-weight: 700; letter-spacing: 0.3px;
    background: #f3f4f6; color: #9ca3af; border: 1px solid #e5e7eb;
    width: fit-content; cursor: default;
}
</style>
@endsection

@section('content')

<nav class="ktm-navbar">
    <a class="navbar-brand-wrap" href="#">
        <img src="{{ asset('images/ktmb-logo-transparent.png') }}" alt="KTM" class="navbar-logo-dot">
        <div class="navbar-brand-text">eDOIS <span>Vendor Portal</span></div>
    </a>
    <div class="navbar-actions">
        <a href="#" class="nav-link-item active">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="#" class="nav-link-item">
            <i class="bi bi-truck"></i> Delivery Orders
        </a>
        <a href="#" class="nav-link-item">
            <i class="bi bi-receipt"></i> Invoices
        </a>
        <a href="#" class="nav-link-item">
            <i class="bi bi-person-circle"></i> Profile
        </a>
        <form method="POST" action="{{ route('auth.logout') }}" class="d-inline">
            @csrf
            <button type="submit" class="nav-link-item nav-logout">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
</nav>

<div class="main-content">

    <div class="page-greeting">
        <h2>Welcome, {{ session('username') }}!</h2>
        <p>Vendor Portal &mdash; Delivery Order &amp; Invoice Submission</p>
    </div>

    <div class="info-banner">
        <div class="info-banner-icon"><i class="bi bi-info-circle-fill"></i></div>
        <div>
            <strong>Modules Coming Soon</strong>
            <p>Delivery Order submission (Module 2) and Invoice submission (Module 3) will be available in upcoming phases.</p>
        </div>
    </div>

    <div class="module-grid">
        <div class="module-card">
            <div class="module-card-icon icon-blue"><i class="bi bi-truck"></i></div>
            <h5>Delivery Orders</h5>
            <p>Create, submit, and track delivery orders for KTM projects.</p>
            <span class="module-badge"><i class="bi bi-clock"></i> Coming Soon</span>
        </div>
        <div class="module-card">
            <div class="module-card-icon icon-yellow"><i class="bi bi-receipt-cutoff"></i></div>
            <h5>Invoices</h5>
            <p>Submit invoices and monitor payment status in real time.</p>
            <span class="module-badge"><i class="bi bi-clock"></i> Coming Soon</span>
        </div>
        <div class="module-card">
            <div class="module-card-icon icon-green"><i class="bi bi-person-vcard"></i></div>
            <h5>My Profile</h5>
            <p>Manage your vendor profile, company details, and contact information.</p>
            <span class="module-badge"><i class="bi bi-clock"></i> Coming Soon</span>
        </div>
    </div>

</div>

@endsection

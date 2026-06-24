@extends('layouts.app')

@section('title', 'Admin Dashboard - KTM eDOIS')

@section('styles')
<style>
/* ── KTM Admin Dashboard ── */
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
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}
.navbar-logo-dot {
    height: 32px;
    width: auto;
    flex-shrink: 0;
    display: block;
    object-fit: contain;
}
.navbar-brand-text {
    font-size: 16px;
    font-weight: 800;
    color: #fff;
    letter-spacing: 0.3px;
}
.navbar-brand-text span {
    font-weight: 400;
    font-size: 12px;
    color: rgba(255,255,255,0.6);
    margin-left: 6px;
}

.navbar-actions { display: flex; align-items: center; gap: 6px; }
.nav-link-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 7px;
    font-size: 13.5px;
    font-weight: 500;
    color: rgba(255,255,255,0.80);
    text-decoration: none;
    transition: background 0.2s, color 0.2s;
    background: none;
    border: none;
    cursor: pointer;
}
.nav-link-item:hover,
.nav-link-item.active {
    background: rgba(255,255,255,0.12);
    color: #fff;
}
.nav-link-item.active {
    color: #FFD100;
}
.nav-logout {
    background: rgba(255, 209, 0, 0.12);
    color: #FFD100;
    border: 1px solid rgba(255,209,0,0.3);
    margin-left: 6px;
}
.nav-logout:hover {
    background: #FFD100;
    color: #1A1A1A;
    border-color: #FFD100;
}

/* ── Main content ── */
.main-content { padding: 36px 32px; max-width: 1200px; margin: 0 auto; }

.page-greeting {
    margin-bottom: 30px;
}
.page-greeting h2 {
    font-size: 26px;
    font-weight: 800;
    color: #1A1A1A;
}
.page-greeting p { font-size: 14px; color: #6b7280; margin-top: 4px; }

.info-banner {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-left: 4px solid #FFD100;
    border-radius: 10px;
    padding: 18px 20px;
    margin-bottom: 32px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.info-banner-icon {
    flex-shrink: 0;
    width: 36px; height: 36px;
    border-radius: 8px;
    background: #fffbeb;
    display: flex; align-items: center; justify-content: center;
    color: #a16207;
    font-size: 18px;
}
.info-banner strong { font-size: 14px; color: #1A1A1A; }
.info-banner p { font-size: 13px; color: #6b7280; margin-top: 3px; }

.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
    margin-bottom: 32px;
}
.stat-card {
    background: #fff;
    border-radius: 12px;
    padding: 22px 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: box-shadow 0.2s, transform 0.2s;
}
.stat-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.10); transform: translateY(-2px); }
.stat-icon {
    width: 48px; height: 48px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
}
.stat-icon.blue   { background: rgba(0, 48, 135, 0.10); color: #003087; }
.stat-icon.yellow { background: rgba(255, 209, 0, 0.20); color: #a16207; }
.stat-icon.green  { background: rgba(16, 185, 129, 0.10); color: #059669; }
.stat-icon.red    { background: rgba(239, 68, 68, 0.10); color: #dc2626; }
.stat-label { font-size: 12.5px; color: #6b7280; font-weight: 500; }
.stat-value { font-size: 26px; font-weight: 800; color: #1A1A1A; line-height: 1.1; margin-top: 2px; }
</style>
@endsection

@section('content')

<nav class="ktm-navbar">
    <a class="navbar-brand-wrap" href="#">
        <img src="{{ asset('images/ktmb-logo-transparent.png') }}" alt="KTM" class="navbar-logo-dot">
        <div class="navbar-brand-text">eDOIS <span>Admin Portal</span></div>
    </a>
    <div class="navbar-actions">
        <a href="#" class="nav-link-item active">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="#" class="nav-link-item">
            <i class="bi bi-file-earmark-text"></i> Reports
        </a>
        <a href="#" class="nav-link-item">
            <i class="bi bi-people"></i> Users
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
        <h2>Welcome back, {{ session('username') }}!</h2>
        <p>Admin Dashboard &mdash; Keretapi Tanah Melayu Berhad</p>
    </div>

    <div class="info-banner">
        <div class="info-banner-icon"><i class="bi bi-info-circle-fill"></i></div>
        <div>
            <strong>Module 4 In Progress</strong>
            <p>The full admin interface with review workflows, approval history, and analytics will be implemented in Module 4.</p>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-file-earmark-check"></i></div>
            <div><div class="stat-label">Pending Review</div><div class="stat-value">—</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="bi bi-clock-history"></i></div>
            <div><div class="stat-label">Awaiting Approval</div><div class="stat-value">—</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check2-circle"></i></div>
            <div><div class="stat-label">Approved This Month</div><div class="stat-value">—</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-x-circle"></i></div>
            <div><div class="stat-label">Rejected</div><div class="stat-value">—</div></div>
        </div>
    </div>

</div>

@endsection

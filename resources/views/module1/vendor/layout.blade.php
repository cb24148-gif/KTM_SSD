{{--
  Vendor sidebar layout partial.
  Usage: @include('module1.vendor.layout', ['active' => 'dashboard'])
--}}
@php
    $__photo = null;
    if (session('user_id')) {
        $__pp = \App\Models\Module1\Customer::where('user_id', session('user_id'))->value('profile_photo_path');
        if ($__pp && \Illuminate\Support\Facades\Storage::disk('public')->exists($__pp)) {
            $__photo = asset('storage/' . $__pp);
        }
    }
@endphp
<script>
/* Anti-flash: runs before sidebar paints */
(function(){
    var w = localStorage.getItem('edois_sidebar_collapsed') === 'true' ? '72px' : '255px';
    document.documentElement.style.setProperty('--v-sidebar-w', w);
})();
</script>
<style>
/* ── Vendor shell ── */
*, *::before, *::after { box-sizing: border-box; }

.v-shell {
    display: flex;
    min-height: 100vh;
    background: #f0f4f8;
    font-family: 'Segoe UI', sans-serif;
}

/* ── Sidebar ── */
.v-sidebar {
    width: var(--v-sidebar-w, 255px);
    flex-shrink: 0;
    background: #0a1628;
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; bottom: 0;
    z-index: 50;
}

/* ── Brand ── */
.v-sidebar-brand {
    flex-shrink: 0;
    padding: 1.3rem 1.2rem 1rem;
    border-bottom: 3px solid #FFD100;
    background: #003087;
    display: flex;
    align-items: center;
    gap: 11px;
    text-decoration: none;
}
.v-sidebar-logo {
    display: block;
    width: 110px;
    max-width: 100%;
    height: auto;
    max-height: 44px;
    object-fit: contain;
    flex-shrink: 0;
}
.v-sidebar-name {
    color: #FFD100;
    font-weight: 800;
    font-size: 14.5px;
    line-height: 1.15;
}
.v-sidebar-name small {
    display: block;
    font-size: 10px;
    font-weight: 400;
    color: rgba(255,255,255,0.55);
    margin-top: 1px;
    letter-spacing: 0.2px;
}

/* ── Navigation ── */
.v-sidebar-nav {
    flex: 1;
    padding: .4rem 0 .5rem;
    overflow-y: auto;
}
.v-sidebar-nav::-webkit-scrollbar { width: 3px; }
.v-sidebar-nav::-webkit-scrollbar-track { background: transparent; }
.v-sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 3px; }

.v-nav-section {
    font-size: .6rem;
    font-weight: 700;
    color: rgba(255,255,255,0.28);
    letter-spacing: .14em;
    text-transform: uppercase;
    padding: 1rem 1.2rem .3rem;
}
.v-nav-section:first-child { padding-top: .65rem; }

.v-nav-item {
    display: flex;
    align-items: center;
    gap: .72rem;
    padding: .58rem 1.05rem .58rem 1.25rem;
    margin: .1rem .65rem;
    border-radius: 8px;
    font-size: .875rem;
    font-weight: 500;
    color: rgba(255,255,255,0.62);
    text-decoration: none;
    transition: background 0.18s, color 0.18s;
    position: relative;
}
.v-nav-item i {
    font-size: .95rem;
    flex-shrink: 0;
    width: 18px;
    text-align: center;
}
.v-nav-item:hover {
    background: rgba(255,255,255,0.08);
    color: #fff;
}
.v-nav-item.active {
    background: rgba(255,209,0,0.1);
    color: #FFD100;
    font-weight: 600;
}
.v-nav-item.active::before {
    content: '';
    position: absolute;
    left: -.65rem; top: .35rem; bottom: .35rem;
    width: 3px;
    border-radius: 0 3px 3px 0;
    background: #FFD100;
}
.v-nav-item.disabled {
    opacity: 0.35;
    cursor: not-allowed;
    pointer-events: none;
}
.v-nav-badge {
    margin-left: auto;
    background: rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.45);
    font-size: 10px;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 10px;
}

/* ── Footer ── */
.v-sidebar-footer {
    flex-shrink: 0;
    padding: .7rem .9rem .9rem;
    border-top: 1px solid rgba(255,255,255,0.08);
}
.v-sidebar-user {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding: .3rem .25rem .65rem;
}
.v-user-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: rgba(255,209,0,0.15);
    border: 1.5px solid rgba(255,209,0,0.35);
    display: flex; align-items: center; justify-content: center;
    font-size: .75rem; color: #FFD100; font-weight: 700;
    flex-shrink: 0;
    overflow: hidden;
}
.v-user-name {
    font-size: .82rem;
    font-weight: 600;
    color: rgba(255,255,255,0.85);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    line-height: 1.2;
}
.v-user-role {
    font-size: .69rem;
    color: rgba(255,255,255,0.36);
    margin-top: 1px;
}
.v-logout-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: .45rem;
    width: 100%;
    padding: .5rem;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 7px;
    color: rgba(255,255,255,0.52);
    font-size: .8rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.18s;
    text-decoration: none;
}
.v-logout-btn:hover {
    background: rgba(220,38,38,0.15);
    border-color: rgba(220,38,38,0.35);
    color: #fca5a5;
}

/* ── Main area ── */
.v-main {
    margin-left: var(--v-sidebar-w, 255px);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.v-topbar {
    min-height: 76px;
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 64px 12px 28px;
    position: sticky;
    top: 0;
    z-index: 40;
    box-shadow: 0 1px 6px rgba(0,0,0,0.06);
}
.v-topbar-left {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.v-topbar-title {
    font-size: 16px;
    font-weight: 700;
    color: #1A1A1A;
    display: flex;
    align-items: center;
    gap: 8px;
}
.v-topbar-title i { color: #003087; font-size: 17px; }
.v-topbar-breadcrumb {
    font-size: 12px;
    color: #9ca3af;
    display: flex;
    align-items: center;
    gap: 5px;
}
.v-topbar-breadcrumb a { color: #003087; text-decoration: none; }
.v-topbar-breadcrumb a:hover { text-decoration: underline; }

.v-content { padding: 28px 28px 40px; flex: 1; }

/* ── Desktop sidebar collapse ── */
@media (min-width: 992px) {
    .v-sidebar { transition: width .25s ease; }
    .v-main    { transition: margin-left .25s ease; }

    .v-sidebar.sidebar-collapsed { width: 72px; }

    /* Hide text labels */
    .v-sidebar.sidebar-collapsed .nav-label,
    .v-sidebar.sidebar-collapsed .v-sidebar-name,
    .v-sidebar.sidebar-collapsed .v-nav-section,
    .v-sidebar.sidebar-collapsed .v-user-name,
    .v-sidebar.sidebar-collapsed .v-user-role,
    .v-sidebar.sidebar-collapsed .v-nav-badge { display: none; }

    /* Brand: icon only */
    .v-sidebar.sidebar-collapsed .v-sidebar-brand {
        justify-content: center; padding: .9rem .5rem;
    }
    .v-sidebar.sidebar-collapsed .v-sidebar-logo { width: 46px; max-height: none; }
    /* Nav items: icon only, centred */
    .v-sidebar.sidebar-collapsed .v-nav-item {
        justify-content: center; padding: .58rem 0; margin: .1rem .5rem; gap: 0;
    }
    .v-sidebar.sidebar-collapsed .v-nav-item.active::before { left: -.5rem; }
    /* Footer */
    .v-sidebar.sidebar-collapsed .v-sidebar-user { justify-content: center; }
    .v-sidebar.sidebar-collapsed .v-logout-btn { padding: .55rem 0; justify-content: center; position: relative; }
    .v-sidebar.sidebar-collapsed .v-sidebar-nav    { overflow: visible; }
    .v-sidebar.sidebar-collapsed .v-sidebar-footer { overflow: visible; }

    /* Tooltips */
    .v-sidebar.sidebar-collapsed .v-nav-item[data-tooltip]::after,
    .v-sidebar.sidebar-collapsed .v-logout-btn[data-tooltip]::after {
        content: attr(data-tooltip);
        position: absolute; left: calc(100% + 10px); top: 50%;
        transform: translateY(-50%);
        background: rgba(10,22,40,.93); color: #fff;
        font-size: .78rem; font-weight: 600; white-space: nowrap;
        padding: 5px 11px; border-radius: 6px;
        pointer-events: none; opacity: 0; z-index: 1050;
        transition: opacity .15s;
    }
    .v-sidebar.sidebar-collapsed .v-nav-item[data-tooltip]:hover::after,
    .v-sidebar.sidebar-collapsed .v-logout-btn[data-tooltip]:hover::after { opacity: 1; }

    /* Floating edge toggle button */
    .v-sidebar-collapser {
        display: flex;
        position: absolute; right: -14px; top: 68px;
        width: 28px; height: 28px; border-radius: 50%;
        background: #fff; border: 1.5px solid #e5e7eb; color: #003087;
        cursor: pointer; align-items: center; justify-content: center;
        font-size: .75rem; z-index: 200; padding: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,.18);
        transition: background .18s, color .18s, border-color .18s;
    }
    .v-sidebar-collapser:hover { background: #003087; color: #FFD100; border-color: #003087; }
}
.v-sidebar-collapser { display: none; }

@media print {
    .v-sidebar, .v-sidebar-collapser { display: none !important; }
    .v-main { margin-left: 0 !important; width: 100% !important; }
}
</style>

{{-- ── Sidebar ── --}}
<aside class="v-sidebar" id="vendorSidebar">

    {{-- Floating edge-toggle (desktop only) --}}
    <button class="v-sidebar-collapser" id="sidebarToggle" type="button"
            aria-label="Toggle sidebar" aria-expanded="true" title="Collapse sidebar">
        <i class="bi bi-chevron-left" id="sidebarToggleIcon"></i>
    </button>

    <a class="v-sidebar-brand" href="{{ route('vendor.dashboard') }}">
        <img src="{{ asset('images/ktmb-logo-cropped.png') }}" alt="KTM" class="v-sidebar-logo">
        <div class="v-sidebar-name">eDOIS <small>Vendor Portal</small></div>
    </a>

    <nav class="v-sidebar-nav">

        <div class="v-nav-section">Overview</div>
        <a href="{{ route('vendor.dashboard') }}"
           class="v-nav-item {{ ($active ?? '') === 'dashboard' ? 'active' : '' }}"
           data-tooltip="Dashboard">
            <i class="bi bi-speedometer2"></i><span class="nav-label"> Dashboard</span>
        </a>
        <a href="{{ route('profile.show') }}"
           class="v-nav-item {{ in_array($active ?? '', ['my-account', 'profile']) ? 'active' : '' }}"
           data-tooltip="My Profile">
            <i class="bi bi-person-circle"></i><span class="nav-label"> My Profile</span>
        </a>

        <div class="v-nav-section">My Company</div>
<a href="{{ route('vendor.status') }}"
           class="v-nav-item {{ ($active ?? '') === 'status' ? 'active' : '' }}"
           data-tooltip="My Status">
            <i class="bi bi-card-checklist"></i><span class="nav-label"> My Status</span>
        </a>

        <div class="v-nav-section">Purchase &amp; Delivery</div>
        <a href="{{ route('vendor.do.index') }}"
           class="v-nav-item {{ in_array($active ?? '', ['do.index','do.show','do.create','do.submit']) ? 'active' : '' }}"
           data-tooltip="DO List">
            <i class="bi bi-truck"></i><span class="nav-label"> DO List</span>
        </a>

        <div class="v-nav-section">Invoices</div>
        <a href="{{ route('vendor.invoice.index') }}"
           class="v-nav-item {{ in_array($active ?? '', ['invoice.index','invoice.new','invoice.create','invoice.show']) ? 'active' : '' }}"
           data-tooltip="Invoice List">
            <i class="bi bi-receipt"></i><span class="nav-label"> Invoice List</span>
        </a>

    </nav>

    <div class="v-sidebar-footer">
        <div class="v-sidebar-user">
            <div class="v-user-avatar">
                @if($__photo ?? null)
                    <img src="{{ $__photo }}" alt="" style="width:32px;height:32px;object-fit:cover;">
                @else
                    {{ strtoupper(substr(($vendor ?? null)?->supplier_name ?? session('username', 'V'), 0, 1)) }}
                @endif
            </div>
            <div style="min-width:0;">
                <div class="v-user-name">
                    {{ ($vendor ?? null)?->supplier_name ?? session('username') }}
                </div>
                <div class="v-user-role">
                    {{ session('username') }} · Vendor
                </div>
            </div>
        </div>
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit" class="v-logout-btn" data-tooltip="Sign Out">
                <i class="bi bi-box-arrow-right"></i><span class="nav-label"> Sign Out</span>
            </button>
        </form>
    </div>
</aside>

<script>
(function () {
    var KEY  = 'edois_sidebar_collapsed';
    var CW   = '72px'; var EW = '255px';
    function isCollapsed() { return localStorage.getItem(KEY) === 'true'; }
    function applyState(collapsed, animate) {
        var s   = document.getElementById('vendorSidebar');
        var btn = document.getElementById('sidebarToggle');
        var ic  = document.getElementById('sidebarToggleIcon');
        var mains = document.querySelectorAll('.v-main');
        if (!s) return;
        if (!animate) {
            s.style.transition = 'none';
            mains.forEach(function(m){ m.style.transition = 'none'; });
        }
        s.classList.toggle('sidebar-collapsed', collapsed);
        document.documentElement.style.setProperty('--v-sidebar-w', collapsed ? CW : EW);
        if (btn) { btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true'); btn.title = collapsed ? 'Expand sidebar' : 'Collapse sidebar'; }
        if (ic) ic.className = collapsed ? 'bi bi-chevron-right' : 'bi bi-chevron-left';
        if (!animate) requestAnimationFrame(function () {
            s.style.transition = '';
            mains.forEach(function(m){ m.style.transition = ''; });
        });
    }
    document.addEventListener('DOMContentLoaded', function () {
        applyState(isCollapsed(), false);
        var btn = document.getElementById('sidebarToggle');
        if (btn) btn.addEventListener('click', function () {
            var n = !isCollapsed();
            localStorage.setItem(KEY, n);
            applyState(n, true);
        });
    });
})();
</script>

{{-- Notification bell — fixed in topbar reserved space (right: 20px, vertically centered in 76px bar) --}}
<div style="position:fixed;top:20px;right:20px;z-index:150;">
    @include('shared.notification-bell')
</div>

@extends('layouts.app')
@section('title', 'Dashboard — KTM eDOIS Vendor Portal')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">

    @include('module1.vendor.layout', ['active' => 'dashboard'])

    <div class="v-main">

        {{-- Top bar --}}
        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Dashboard</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            {{-- Deactivation warning --}}
            @if($vendor && !$vendor->isActive())
                <div class="deactivation-alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Account Deactivated in KTM Master System</strong>
                        <span>Your supplier record ({{ $vendor->vendor_number }}) has been deactivated. Document submission is suspended until reactivated by KTM procurement.</span>
                    </div>
                    <a href="{{ route('vendor.restricted') }}" class="deact-link">Details <i class="bi bi-arrow-right"></i></a>
                </div>
            @endif

            {{-- Welcome banner --}}
            <div class="welcome-banner {{ $vendor && !$vendor->isActive() ? 'banner-inactive' : '' }}">
                <div class="welcome-text">
                    <h2>Welcome back, {{ session('username') }}!</h2>
                    <p>Manage your Delivery Orders and Invoices through KTM eDOIS.</p>
                </div>
                @if($vendor)
                    <div class="vendor-tag">
                        @if($vendor->isActive())
                            <span class="ktm-verified-badge">
                                <i class="bi bi-patch-check-fill"></i> Verified — KTM Master System
                            </span>
                        @else
                            <span class="ktm-inactive-badge">
                                <i class="bi bi-slash-circle-fill"></i> Deactivated
                            </span>
                        @endif
                        <span>{{ $vendor->supplier_name }}</span>
                        <small>Vendor #{{ $vendor->vendor_number }}</small>
                    </div>
                @endif
            </div>

            {{-- Quick stats --}}
            <div class="stat-row">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="bi bi-building-check"></i></div>
                    <div class="stat-body">
                        <div class="stat-label">Account Status</div>
                        @if($vendor)
                            <div class="stat-value">
                                <span class="status-badge {{ $vendor->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                    {{ ucfirst($vendor->status) }}
                                </span>
                            </div>
                        @else
                            <div class="stat-value"><span class="status-badge badge-inactive">No Profile</span></div>
                        @endif
                    </div>
                </div>
                <a href="{{ route('vendor.do.index') }}" class="stat-card stat-card-link">
                    <div class="stat-icon yellow"><i class="bi bi-truck"></i></div>
                    <div class="stat-body">
                        <div class="stat-label">Delivery Orders</div>
                        @if($vendor)
                            @php $doCount = \App\Models\Module2\DeliveryOrder::where('supplier_id', $vendor->supplier_id)->count(); @endphp
                            <div class="stat-value">{{ $doCount }}</div>
                        @else
                            <div class="stat-value stat-na">—</div>
                        @endif
                    </div>
                </a>
                <a href="{{ route('vendor.invoice.index') }}" class="stat-card stat-card-link">
                    <div class="stat-icon green"><i class="bi bi-receipt-cutoff"></i></div>
                    <div class="stat-body">
                        <div class="stat-label">Invoices Submitted</div>
                        @if($vendor)
                            @php $invCount = \App\Models\Module3\Invoice::where('supplier_id', $vendor->supplier_id)->count(); @endphp
                            <div class="stat-value">{{ $invCount }}</div>
                        @else
                            <div class="stat-value stat-na">—</div>
                        @endif
                    </div>
                </a>
                <a href="{{ route('vendor.invoice.index') }}" class="stat-card stat-card-link">
                    <div class="stat-icon purple"><i class="bi bi-cash-coin"></i></div>
                    <div class="stat-body">
                        <div class="stat-label">Paid Invoices</div>
                        @if($vendor)
                            @php $paidCount = \App\Models\Module3\Invoice::where('supplier_id', $vendor->supplier_id)->where('status','paid')->count(); @endphp
                            <div class="stat-value">{{ $paidCount }}</div>
                        @else
                            <div class="stat-value stat-na">—</div>
                        @endif
                    </div>
                </a>
            </div>

            {{-- Company Profile --}}
            <div class="panel">
                <div class="panel-header">
                    <span><i class="bi bi-building"></i> Company Profile</span>
                    <a href="{{ route('vendor.profile') }}" class="panel-link">View full profile <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="panel-body">
                    @if($vendor)
                        <div class="profile-row"><span>Company Name</span><strong>{{ $vendor->supplier_name }}</strong></div>
                        <div class="profile-row"><span>Vendor Number</span><strong>{{ $vendor->vendor_number }}</strong></div>
                        <div class="profile-row"><span>Contact Person</span><strong>{{ $vendor->contact_person }}</strong></div>
                        <div class="profile-row"><span>Phone</span><strong>{{ $vendor->phone }}</strong></div>
                        <div class="profile-row"><span>Email</span><strong>{{ $vendor->email }}</strong></div>
                        <div class="profile-row">
                            <span>Status</span>
                            <span class="status-badge {{ $vendor->status === 'active' ? 'badge-active' : 'badge-inactive' }}">
                                {{ ucfirst($vendor->status) }}
                            </span>
                        </div>
                    @else
                        <div class="no-profile">
                            <i class="bi bi-exclamation-circle"></i>
                            <p>No supplier profile linked to your account.<br>Contact the administrator for assistance.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>{{-- /v-content --}}
    </div>{{-- /v-main --}}
</div>{{-- /v-shell --}}

<style>
/* ── Page-specific styles ── */
.welcome-banner {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    background: #003087;
    border-radius: 12px;
    padding: 22px 26px;
    margin-bottom: 24px;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.deactivation-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-left: 4px solid #dc2626;
    border-radius: 10px;
    padding: 14px 18px;
    margin-bottom: 16px;
    font-size: 13px;
    color: #991b1b;
}
.deactivation-alert i { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
.deactivation-alert strong { display: block; font-weight: 700; margin-bottom: 2px; }
.deact-link {
    margin-left: auto;
    flex-shrink: 0;
    font-size: 12.5px;
    font-weight: 700;
    color: #dc2626;
    text-decoration: none;
    display: flex; align-items: center; gap: 4px;
    white-space: nowrap;
}
.deact-link:hover { text-decoration: underline; }
.welcome-banner.banner-inactive { background: #374151; }
.ktm-verified-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: rgba(255,209,0,0.18); color: #FFD100;
    font-size: 11.5px; font-weight: 700;
    padding: 4px 10px; border-radius: 20px; margin-bottom: 4px;
    border: 1px solid rgba(255,209,0,0.35);
}
.ktm-inactive-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: rgba(220,38,38,0.2); color: #fca5a5;
    font-size: 11.5px; font-weight: 700;
    padding: 4px 10px; border-radius: 20px; margin-bottom: 4px;
}
.welcome-banner::after {
    content: '';
    position: absolute;
    right: -20px; top: -30px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(255,209,0,0.08);
}
.welcome-banner h2 { font-size: 20px; font-weight: 800; margin: 0 0 4px; }
.welcome-banner p  { font-size: 13px; color: rgba(255,255,255,0.70); margin: 0; }
.vendor-tag {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 3px;
    flex-shrink: 0;
    text-align: right;
}
.vendor-tag i { color: #FFD100; font-size: 18px; }
.vendor-tag span { font-size: 14px; font-weight: 700; }
.vendor-tag small { font-size: 11px; color: rgba(255,255,255,0.55); }

.stat-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.stat-card {
    background: #fff;
    border-radius: 10px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e5e7eb;
    transition: box-shadow 0.2s, transform 0.2s;
}
.stat-card:hover { box-shadow: 0 6px 18px rgba(0,0,0,0.10); transform: translateY(-2px); }
.stat-card-link { text-decoration: none; cursor: pointer; }
.stat-card-link:hover .stat-label { color: #003087; }
.stat-icon {
    width: 44px; height: 44px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0;
}
.stat-icon.blue   { background: rgba(0,48,135,0.10); color: #003087; }
.stat-icon.yellow { background: rgba(255,209,0,0.20); color: #a16207; }
.stat-icon.green  { background: rgba(16,185,129,0.10); color: #059669; }
.stat-icon.purple { background: rgba(124,58,237,0.10); color: #7c3aed; }
.stat-label { font-size: 11.5px; color: #6b7280; font-weight: 500; }
.stat-value { font-size: 20px; font-weight: 800; color: #1A1A1A; line-height: 1.2; margin-top: 2px; }
.stat-na    { font-size: 18px; color: #9ca3af; }
.stat-na small { font-size: 10px; font-weight: 500; color: #d1d5db; margin-left: 4px; }

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.3px;
}
.badge-active   { background: #dcfce7; color: #166534; }
.badge-inactive { background: #fee2e2; color: #991b1b; }
.badge-suspended{ background: #fef9c3; color: #713f12; }

.panel {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}
.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 13.5px;
    font-weight: 700;
    color: #1A1A1A;
}
.panel-header i { color: #003087; margin-right: 6px; }
.panel-link {
    font-size: 12px;
    color: #003087;
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 4px;
}
.panel-link:hover { color: #FFD100; }
.panel-body { padding: 18px 20px; }

.profile-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid #f3f4f6;
    font-size: 13px;
}
.profile-row:last-child { border-bottom: none; }
.profile-row span { color: #6b7280; }
.profile-row strong { color: #1A1A1A; font-weight: 600; text-align: right; max-width: 55%; word-break: break-word; }

.no-profile {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    padding: 24px 0;
    color: #9ca3af;
    text-align: center;
}
.no-profile i { font-size: 32px; color: #d1d5db; }
.no-profile p { font-size: 13px; line-height: 1.55; margin: 0; }


</style>
@endsection

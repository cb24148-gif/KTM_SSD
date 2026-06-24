@extends('layouts.app')
@section('title', 'Account Restricted — KTM eDOIS Vendor Portal')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">

    @include('module1.vendor.layout', ['active' => ''])

    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-shield-exclamation" style="color:#dc2626"></i> Account Restricted
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Restricted</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            <div class="restriction-card">
                {{-- Red stripe header --}}
                <div class="restriction-header">
                    <div class="restriction-icon">
                        <i class="bi bi-slash-circle"></i>
                    </div>
                    <div>
                        <h2>Submission Access Suspended</h2>
                        <p>Your supplier account has been deactivated in the KTM vendor master system.</p>
                    </div>
                </div>

                <div class="restriction-body">

                    {{-- Reason box --}}
                    @if(session('restriction_reason'))
                        <div class="reason-box">
                            <i class="bi bi-info-circle-fill"></i>
                            <span>{{ session('restriction_reason') }}</span>
                        </div>
                    @endif

                    {{-- Vendor details --}}
                    @if($vendor)
                        <div class="vendor-details">
                            <div class="vd-row">
                                <span>Company</span>
                                <strong>{{ $vendor->supplier_name }}</strong>
                            </div>
                            <div class="vd-row">
                                <span>Vendor Number</span>
                                <strong class="mono">{{ $vendor->vendor_number }}</strong>
                            </div>
                            <div class="vd-row">
                                <span>Status in Master System</span>
                                <span class="status-pill inactive">
                                    <i class="bi bi-x-circle-fill"></i> {{ ucfirst($vendor->status) }}
                                </span>
                            </div>
                            @if($vendor->inactive_date)
                                <div class="vd-row">
                                    <span>Deactivated On</span>
                                    <strong>{{ \Carbon\Carbon::parse($vendor->inactive_date)->format('d M Y') }}</strong>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- What is blocked --}}
                    <div class="blocked-list">
                        <div class="blocked-title">Actions suspended while deactivated:</div>
                        <div class="blocked-item">
                            <i class="bi bi-x-circle text-danger"></i>
                            <div>
                                <strong>Delivery Order Submission</strong>
                                <small>You cannot submit or create new Delivery Orders</small>
                            </div>
                        </div>
                        <div class="blocked-item">
                            <i class="bi bi-x-circle text-danger"></i>
                            <div>
                                <strong>Invoice Submission</strong>
                                <small>You cannot submit invoices for payment processing</small>
                            </div>
                        </div>
                    </div>

                    {{-- What is still allowed --}}
                    <div class="allowed-list">
                        <div class="allowed-title">Still accessible (read-only):</div>
                        <div class="allowed-item">
                            <i class="bi bi-check-circle text-success"></i>
                            <div>
                                <strong>Company Profile</strong>
                                <small>View your supplier information from the master registry</small>
                            </div>
                        </div>
                        <div class="allowed-item">
                            <i class="bi bi-check-circle text-success"></i>
                            <div>
                                <strong>Status Overview</strong>
                                <small>View account status and registry audit trail</small>
                            </div>
                        </div>
                    </div>

                    {{-- Contact note --}}
                    <div class="contact-note">
                        <i class="bi bi-telephone-fill"></i>
                        <div>
                            <strong>To reactivate your account</strong>
                            <p>Contact your KTM account manager or the procurement team to have your supplier status reinstated in the master system. Once reactivated, full portal access will be restored automatically.</p>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="restriction-actions">
                        <a href="{{ route('vendor.profile') }}" class="btn-view-profile">
                            <i class="bi bi-building"></i> View My Profile
                        </a>
                        <a href="{{ route('vendor.status') }}" class="btn-view-status">
                            <i class="bi bi-card-checklist"></i> View Status
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<style>
.restriction-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #fecaca;
    box-shadow: 0 4px 16px rgba(220,38,38,0.08);
    overflow: hidden;
    max-width: 720px;
    margin: 0 auto;
}
.restriction-header {
    display: flex;
    align-items: center;
    gap: 18px;
    background: linear-gradient(135deg, #dc2626, #991b1b);
    padding: 26px 28px;
    color: #fff;
}
.restriction-icon {
    width: 56px; height: 56px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
}
.restriction-header h2 { font-size: 20px; font-weight: 800; margin: 0 0 4px; }
.restriction-header p  { font-size: 13px; color: rgba(255,255,255,0.75); margin: 0; }
.restriction-body { padding: 26px 28px; display: flex; flex-direction: column; gap: 20px; }

.reason-box {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-left: 4px solid #f97316;
    border-radius: 8px;
    padding: 13px 16px;
    font-size: 13.5px;
    color: #9a3412;
}
.reason-box i { color: #f97316; flex-shrink: 0; margin-top: 1px; font-size: 16px; }

.vendor-details {
    background: #fafafa;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
}
.vd-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 16px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 13px;
}
.vd-row:last-child { border-bottom: none; }
.vd-row span { color: #6b7280; }
.vd-row strong { color: #1A1A1A; font-weight: 600; }
.vd-row strong.mono { font-family: 'Courier New', monospace; }

.status-pill {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 700;
}
.status-pill.inactive { background: #fee2e2; color: #991b1b; }

.blocked-list, .allowed-list {
    display: flex; flex-direction: column; gap: 10px;
}
.blocked-title, .allowed-title {
    font-size: 11.5px; font-weight: 700; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 2px;
}
.blocked-item, .allowed-item {
    display: flex; align-items: flex-start; gap: 12px;
    background: #fafafa; border: 1px solid #e5e7eb;
    border-radius: 8px; padding: 12px 14px;
}
.blocked-item i { color: #dc2626; font-size: 18px; flex-shrink: 0; margin-top: 1px; }
.allowed-item i { color: #059669; font-size: 18px; flex-shrink: 0; margin-top: 1px; }
.blocked-item strong, .allowed-item strong { display: block; font-size: 13.5px; color: #1A1A1A; }
.blocked-item small, .allowed-item small   { font-size: 12px; color: #9ca3af; }

.contact-note {
    display: flex; align-items: flex-start; gap: 14px;
    background: #eff6ff; border: 1px solid #bfdbfe;
    border-left: 4px solid #003087;
    border-radius: 8px; padding: 14px 16px;
    font-size: 13px;
}
.contact-note i { color: #003087; font-size: 20px; flex-shrink: 0; margin-top: 2px; }
.contact-note strong { display: block; font-size: 13.5px; font-weight: 700; color: #1A1A1A; margin-bottom: 4px; }
.contact-note p { font-size: 13px; color: #374151; margin: 0; line-height: 1.55; }

.restriction-actions {
    display: flex; gap: 12px;
}
.btn-view-profile, .btn-view-status {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 10px 20px; border-radius: 8px; font-size: 13.5px; font-weight: 700;
    text-decoration: none; transition: all 0.18s;
}
.btn-view-profile {
    background: #003087; color: #fff;
}
.btn-view-profile:hover { background: #001f5c; color: #FFD100; }
.btn-view-status {
    background: #f3f4f6; color: #374151;
    border: 1px solid #e5e7eb;
}
.btn-view-status:hover { background: #e5e7eb; }
</style>
@endsection

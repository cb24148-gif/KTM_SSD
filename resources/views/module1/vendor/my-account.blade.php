@extends('layouts.app')
@section('title', 'My Profile — KTM eDOIS Vendor Portal')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">

    @include('module1.vendor.layout', ['active' => 'my-account'])

    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-person-circle"></i> My Profile
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>My Profile</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            @php
                $__vrs      = app(\App\Services\Module1\VendorRegistryService::class);
                $vendor     = $__vrs->resolveByEmail(session('email'), session('user_id'), request()->ip());
                $recentLogs = $vendor ? $__vrs->getRecentLogs($vendor->supplier_id, 5) : collect();
            @endphp

            {{-- ── Profile photo ── --}}
            @include('shared.profile-photo-card', ['user' => $user])

            {{-- ── Account Information ── --}}
            <div class="card mb-4">
                <div class="card-header py-3 px-4 d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge text-primary" style="font-size:1rem;"></i>
                    <span style="font-size:.9rem; font-weight:700;">Account Information</span>
                </div>
                <div class="card-body px-4 py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Username</label>
                            <div style="font-size:.95rem; font-weight:600; color:#1a1a2e;">{{ $user->username }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Email</label>
                            <div style="font-size:.95rem; color:#1a1a2e;">{{ $user->email }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Role</label>
                            <div>
                                <span style="background:#003087; color:#FFD100; font-size:.75rem; font-weight:700; padding:3px 10px; border-radius:10px; display:inline-block; letter-spacing:.04em;">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Status</label>
                            <div style="font-size:.95rem; color:#065f46; font-weight:600;">{{ ucfirst($user->status) }}</div>
                        </div>
                        @if($user->last_login)
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.78rem; text-transform:uppercase; letter-spacing:.06em; color:#9ca3af; font-weight:700;">Last Login</label>
                            <div style="font-size:.88rem; color:#6b7280;">{{ $user->last_login->format('d M Y, H:i') }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ── Vendor / Supplier Profile ── --}}

            @if($vendor && !$vendor->isActive())
                <div class="ro-notice" style="background:#fef2f2;border-color:#fecaca;border-left-color:#dc2626;color:#991b1b;">
                    <i class="bi bi-slash-circle-fill" style="color:#dc2626"></i>
                    <div>
                        <strong>Supplier Account Deactivated</strong>
                        <span>This vendor record has been deactivated in the KTM master system. Document submission is suspended. Contact your account manager to reinstate.</span>
                    </div>
                </div>
            @endif

            <div class="ro-notice">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>Read-only record</strong>
                    <span>This profile is sourced directly from the KTM procurement system. Contact your account manager to request changes.</span>
                </div>
            </div>

            @if($vendor)

                <div class="ktm-source-bar">
                    <i class="bi bi-database-check"></i>
                    <span>Data sourced from <strong>KTM Vendor Master Registry</strong> — read-only. All access is logged for audit purposes.</span>
                    @if($vendor->isActive())
                        <span class="ktm-verified">
                            <i class="bi bi-patch-check-fill"></i> Active &amp; Verified
                        </span>
                    @else
                        <span class="ktm-deactivated">
                            <i class="bi bi-slash-circle-fill"></i> Deactivated
                        </span>
                    @endif
                </div>

                <div class="profile-hero">
                    <div class="profile-hero-avatar">
                        {{ strtoupper(substr($vendor->supplier_name, 0, 2)) }}
                    </div>
                    <div class="profile-hero-info">
                        <h1>{{ $vendor->supplier_name }}</h1>
                        <p>Vendor #{{ $vendor->vendor_number }}</p>
                    </div>
                    <div class="profile-hero-status">
                        @if($vendor->status === 'active')
                            <span class="status-pill active"><i class="bi bi-check-circle-fill"></i> Active</span>
                        @elseif($vendor->status === 'inactive')
                            <span class="status-pill inactive"><i class="bi bi-x-circle-fill"></i> Inactive</span>
                        @else
                            <span class="status-pill suspended"><i class="bi bi-pause-circle-fill"></i> Suspended</span>
                        @endif
                    </div>
                </div>

                <div class="details-grid">

                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-building"></i> Company Information
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-field">
                                <label>Company Name</label>
                                <div class="detail-value">{{ $vendor->supplier_name }}</div>
                            </div>
                            <div class="detail-field">
                                <label>Vendor Number</label>
                                <div class="detail-value mono">{{ $vendor->vendor_number }}</div>
                            </div>
                            <div class="detail-field">
                                <label>Company Reg. No.</label>
                                <div class="detail-value mono">{{ $vendor->company_reg_no ?? '—' }}</div>
                            </div>
                            <div class="detail-field full-width">
                                <label>Billing Address</label>
                                <div class="detail-value">{{ $vendor->billing_address ?? '—' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-person-lines-fill"></i> Contact Information
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-field">
                                <label>Contact Person</label>
                                <div class="detail-value">{{ $vendor->contact_person ?? '—' }}</div>
                            </div>
                            <div class="detail-field">
                                <label>Phone Number</label>
                                <div class="detail-value">
                                    @if($vendor->phone)
                                        <a href="tel:{{ $vendor->phone }}" class="detail-link">
                                            <i class="bi bi-telephone"></i> {{ $vendor->phone }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>
                            <div class="detail-field full-width">
                                <label>Email Address</label>
                                <div class="detail-value">
                                    @if($vendor->email)
                                        <a href="mailto:{{ $vendor->email }}" class="detail-link">
                                            <i class="bi bi-envelope"></i> {{ $vendor->email }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-shield-check"></i> Account Status
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-field">
                                <label>Status</label>
                                <div class="detail-value">
                                    @php $statusLower = strtolower(trim($vendor->status ?? '')) @endphp
                                    @if($statusLower === 'active')
                                        <span class="status-pill active"><i class="bi bi-check-circle-fill"></i> Active</span>
                                    @elseif($statusLower === 'inactive')
                                        <span class="status-pill inactive"><i class="bi bi-x-circle-fill"></i> Inactive</span>
                                    @else
                                        <span class="status-pill suspended"><i class="bi bi-pause-circle-fill"></i> {{ ucfirst($vendor->status) }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-field">
                                <label>Verification Status</label>
                                <div class="detail-value">
                                    @if($vendor->isVerified())
                                        <span class="status-pill active"><i class="bi bi-patch-check-fill"></i> Verified</span>
                                    @else
                                        <span class="status-pill inactive"><i class="bi bi-patch-exclamation-fill"></i> Not Verified</span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-field">
                                <label>Submission Permission</label>
                                <div class="detail-value">
                                    @if($vendor->isActive())
                                        <span class="status-pill active"><i class="bi bi-unlock-fill"></i> Allowed</span>
                                    @else
                                        <span class="status-pill inactive"><i class="bi bi-lock-fill"></i> Restricted</span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-field">
                                <label>Inactive Date</label>
                                <div class="detail-value">
                                    {{ $vendor->inactive_date ? \Carbon\Carbon::parse($vendor->inactive_date)->format('d M Y') : '—' }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                @if($recentLogs->isNotEmpty())
                    <div class="detail-card" style="margin-top:4px;">
                        <div class="detail-card-header">
                            <i class="bi bi-journal-text"></i> Registry Access Log
                            <small style="font-weight:400;color:#9ca3af;margin-left:auto;font-size:11px;">Last {{ $recentLogs->count() }} transactions</small>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Result</th>
                                        <th>IP Address</th>
                                        <th>Timestamp</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentLogs as $log)
                                        <tr>
                                            <td><span class="log-action">{{ $log->action }}</span></td>
                                            <td>
                                                <span class="log-result log-{{ $log->result }}">
                                                    {{ $log->result }}
                                                </span>
                                            </td>
                                            <td class="log-ip">{{ $log->ip_address ?? '—' }}</td>
                                            <td class="log-time">{{ $log->logged_at ? \Carbon\Carbon::parse($log->logged_at)->format('d M Y, H:i:s') : '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

            @else

                <div class="no-vendor-card">
                    <div class="no-vendor-icon"><i class="bi bi-building-x"></i></div>
                    <h3>No Supplier Profile Found</h3>
                    <p>Your login account (<strong>{{ session('email') }}</strong>) is not linked to any supplier record in the KTM procurement system.</p>
                    <div class="no-vendor-action">
                        <i class="bi bi-info-circle"></i>
                        Please contact the KTM procurement team or your account manager to have your profile linked.
                    </div>
                </div>

            @endif

        </div>
    </div>
</div>

<style>
.ktm-source-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f0f4ff;
    border: 1px solid #c7d7fc;
    border-radius: 8px;
    padding: 10px 16px;
    font-size: 12.5px;
    color: #374151;
    margin-bottom: 16px;
}
.ktm-source-bar i { color: #003087; font-size: 16px; flex-shrink: 0; }
.ktm-source-bar strong { color: #003087; }
.ktm-verified {
    margin-left: auto;
    display: inline-flex; align-items: center; gap: 5px;
    background: #dcfce7; color: #166534;
    font-size: 12px; font-weight: 700;
    padding: 4px 10px; border-radius: 20px;
    white-space: nowrap; flex-shrink: 0;
}
.ktm-deactivated {
    margin-left: auto;
    display: inline-flex; align-items: center; gap: 5px;
    background: #fee2e2; color: #991b1b;
    font-size: 12px; font-weight: 700;
    padding: 4px 10px; border-radius: 20px;
    white-space: nowrap; flex-shrink: 0;
}
.ro-notice {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-left: 4px solid #FFD100;
    border-radius: 10px;
    padding: 14px 18px;
    margin-bottom: 24px;
    font-size: 13px;
    color: #92400e;
}
.ro-notice i { font-size: 18px; color: #d97706; flex-shrink: 0; margin-top: 1px; }
.ro-notice strong { display: block; font-weight: 700; color: #78350f; margin-bottom: 2px; }
.profile-hero {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #003087;
    border-radius: 14px;
    padding: 22px 26px;
    margin-bottom: 24px;
    color: #fff;
}
.profile-hero-avatar {
    width: 56px; height: 56px;
    border-radius: 12px;
    background: #FFD100;
    color: #003087;
    font-size: 18px;
    font-weight: 900;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    letter-spacing: -0.5px;
}
.profile-hero-info { flex: 1; }
.profile-hero-info h1 { font-size: 20px; font-weight: 800; margin: 0 0 3px; }
.profile-hero-info p  { font-size: 13px; color: rgba(255,255,255,0.60); margin: 0; }
.profile-hero-status  { flex-shrink: 0; }
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
}
.status-pill.active    { background: #dcfce7; color: #166534; }
.status-pill.inactive  { background: #fee2e2; color: #991b1b; }
.status-pill.suspended { background: #fef9c3; color: #713f12; }
.details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}
.detail-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    overflow: hidden;
}
.detail-card:first-child { grid-column: 1 / -1; }
.detail-card-header {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 14px 20px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 13.5px;
    font-weight: 700;
    color: #1A1A1A;
    background: #fafafa;
}
.detail-card-header i { color: #003087; font-size: 16px; }
.detail-card-body {
    padding: 20px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px 24px;
}
.detail-field { display: flex; flex-direction: column; gap: 4px; }
.detail-field.full-width { grid-column: 1 / -1; }
.detail-field label {
    font-size: 11px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}
.detail-value { font-size: 14px; color: #1A1A1A; font-weight: 500; }
.detail-value.mono { font-family: 'Courier New', monospace; font-size: 13.5px; }
.detail-link { color: #003087; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
.detail-link:hover { text-decoration: underline; }
.audit-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
.audit-table th {
    padding: 9px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #f3f4f6;
    background: #fafafa;
}
.audit-table td { padding: 10px 16px; border-bottom: 1px solid #f9fafb; color: #374151; }
.audit-table tr:last-child td { border-bottom: none; }
.log-action { font-family: 'Courier New', monospace; font-size: 12px; background: #f3f4f6; padding: 2px 8px; border-radius: 4px; color: #374151; }
.log-result { display: inline-flex; align-items: center; padding: 2px 9px; border-radius: 12px; font-size: 11.5px; font-weight: 700; }
.log-success   { background: #dcfce7; color: #166534; }
.log-not_found { background: #f3f4f6; color: #6b7280; }
.log-inactive  { background: #fee2e2; color: #991b1b; }
.log-suspended { background: #fef9c3; color: #713f12; }
.log-ip   { font-family: 'Courier New', monospace; font-size: 11.5px; color: #6b7280; }
.log-time { font-size: 11.5px; color: #9ca3af; white-space: nowrap; }
.no-vendor-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e5e7eb;
    padding: 48px 32px;
    text-align: center;
    max-width: 500px;
    margin: 0 auto;
}
.no-vendor-icon { width: 64px; height: 64px; border-radius: 16px; background: #f3f4f6; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #d1d5db; }
.no-vendor-card h3 { font-size: 18px; font-weight: 700; color: #1A1A1A; margin: 0; }
.no-vendor-card p { font-size: 14px; color: #6b7280; margin: 0; }
.no-vendor-action { display: flex; align-items: flex-start; gap: 8px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #92400e; text-align: left; }
.no-vendor-action i { color: #d97706; flex-shrink: 0; margin-top: 1px; }
</style>
@endsection

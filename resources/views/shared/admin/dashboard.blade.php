@extends('shared.admin.layout')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')

{{-- ══ STAT CARDS ══════════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- Total Users --}}
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-icon" style="background:#eff6ff;">
                    <i class="bi bi-people text-primary"></i>
                </div>
            </div>
            <div class="mt-2" style="font-size:.73rem;color:#6b7280;">
                <span class="fw-semibold" style="color:#d97706;">{{ $stats['total_admins'] }}</span> admin &middot;
                <span class="fw-semibold text-primary">{{ $stats['total_reviewers'] }}</span> reviewer &middot;
                <span class="fw-semibold text-success">{{ $stats['total_finance'] }}</span> finance &middot;
                <span class="fw-semibold" style="color:#6b7280;">{{ $stats['total_management'] }}</span> mgmt
            </div>
        </div>
    </div>

    {{-- Vendors / Suppliers --}}
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $stats['total_vendors'] }}</div>
                    <div class="stat-label">Vendors / Suppliers</div>
                </div>
                <div class="stat-icon" style="background:#ede9fe;">
                    <i class="bi bi-shop" style="color:#5b21b6;"></i>
                </div>
            </div>
            <div class="mt-2" style="font-size:.73rem;color:#6b7280;">
                <span class="fw-semibold text-success">{{ $stats['active_vendors'] }}</span> active &middot;
                <a href="{{ route('admin.vendors.index') }}" class="text-decoration-none text-primary">View all →</a>
            </div>
        </div>
    </div>

    {{-- Delivery Orders --}}
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $stats['total_dos'] }}</div>
                    <div class="stat-label">Delivery Orders</div>
                </div>
                <div class="stat-icon" style="background:#fefce8;">
                    <i class="bi bi-truck" style="color:#ca8a04;"></i>
                </div>
            </div>
            <div class="mt-2" style="font-size:.73rem;color:#6b7280;">
                <span class="fw-semibold" style="color:#d97706;">{{ $stats['submitted_dos'] }}</span> pending &middot;
                <span class="fw-semibold text-success">{{ $stats['approved_dos'] }}</span> approved
            </div>
        </div>
    </div>

    {{-- Invoices --}}
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $stats['total_invoices'] }}</div>
                    <div class="stat-label">Invoices</div>
                </div>
                <div class="stat-icon" style="background:#fdf4ff;">
                    <i class="bi bi-receipt" style="color:#7c3aed;"></i>
                </div>
            </div>
            <div class="mt-2" style="font-size:.73rem;color:#6b7280;">
                <span class="fw-semibold text-success">{{ $stats['paid_invoices'] }}</span> paid
            </div>
        </div>
    </div>

</div>

{{-- ══ QUICK ACTIONS ═══════════════════════════════════════════════════════════ --}}
<div class="card mb-4">
    <div class="card-header py-3 px-4">
        <i class="bi bi-lightning-charge me-2" style="color:#003087;"></i>Quick Actions
    </div>
    <div class="card-body py-3 px-4 d-flex flex-wrap gap-2">
        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-person-plus me-1"></i>Create User
        </a>
        <a href="{{ route('admin.purchase-orders.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-file-earmark-check me-1"></i>Purchase Orders
        </a>
        <a href="{{ route('admin.manage-invoice.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-receipt-cutoff me-1"></i>Assignment Management
        </a>
        <a href="{{ route('admin.audit-logs') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-journal-text me-1"></i>Audit Logs
        </a>
    </div>
</div>

{{-- ══ RECENT TABLES ════════════════════════════════════════════════════════════ --}}
<div class="row g-4">

    {{-- Recent Delivery Orders (latest 5) --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                <span><i class="bi bi-truck me-2" style="color:#ca8a04;"></i>Recent Delivery Orders</span>
                <a href="{{ route('admin.do.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">DO Number</th>
                            <th>Supplier</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDos as $do)
                        <tr>
                            <td class="px-4">
                                <span class="fw-semibold text-primary" style="font-size:.8rem;font-family:monospace;">{{ $do->do_number }}</span>
                            </td>
                            <td style="font-size:.82rem;">{{ $do->supplier?->supplier_name ?? '—' }}</td>
                            <td style="font-size:.8rem;color:#6b7280;white-space:nowrap;">
                                {{ $do->created_at?->format('d M Y') ?? '—' }}
                            </td>
                            <td>
                                @php
                                    $statusMap = [
                                        'draft'        => ['label' => 'Draft',        'bg' => 'secondary'],
                                        'submitted'    => ['label' => 'Submitted',    'bg' => 'warning'],
                                        'under_review' => ['label' => 'Under Review', 'bg' => 'info'],
                                        'approved'     => ['label' => 'Approved',     'bg' => 'success'],
                                        'rejected'     => ['label' => 'Rejected',     'bg' => 'danger'],
                                    ];
                                    $sm = $statusMap[$do->status] ?? ['label' => ucfirst($do->status), 'bg' => 'secondary'];
                                @endphp
                                <span class="badge bg-{{ $sm['bg'] }} bg-opacity-15 text-{{ $sm['bg'] }}" style="font-size:.7rem;">
                                    {{ $sm['label'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4" style="font-size:.85rem;">
                                No delivery orders yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Activity (latest 5) --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                <span><i class="bi bi-shield-check me-2 text-success"></i>Recent Activity</span>
                <a href="{{ route('admin.audit-logs') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLogs as $log)
                        <tr>
                            <td class="px-4" style="font-size:.76rem;color:#6b7280;white-space:nowrap;vertical-align:top;padding-top:10pt;">
                                {{ $log->timestamp ? \Carbon\Carbon::parse($log->timestamp)->format('d M, H:i') : '—' }}
                            </td>
                            <td style="font-size:.8rem;vertical-align:top;padding-top:10pt;">
                                <div style="font-weight:600;margin-bottom:2px;">
                                    <code style="font-size:.74rem;background:#f3f4f6;padding:2px 5px;border-radius:4px;">{{ $log->action }}</code>
                                </div>
                                @if($log->affected_record)
                                <div style="font-size:.76rem;color:#6b7280;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:200px;">
                                    {{ $log->affected_record }}
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4" style="font-size:.85rem;">
                                No activity yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection

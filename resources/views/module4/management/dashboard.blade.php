@extends('module4.management.layout')

@section('title', 'Management Dashboard')
@section('page-title', 'Report Summary')

@section('content')

<div class="readonly-notice">
    <i class="bi bi-eye me-2"></i>
    <strong>View-Only Access.</strong> This dashboard shows system-wide summaries. You cannot approve POs, DOs, or process invoices from this portal.
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $stats['total_vendors'] }}</div>
                    <div class="stat-label">Total Vendors</div>
                </div>
                <div style="width:44px;height:44px;border-radius:10px;background:#ede9fe;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">
                    <i class="bi bi-shop" style="color:#5b21b6;"></i>
                </div>
            </div>
            <div class="mt-2" style="font-size:.73rem;color:#6b7280;">
                <span style="color:#059669;font-weight:700;">{{ $stats['active_vendors'] }}</span> active
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $stats['total_dos'] }}</div>
                    <div class="stat-label">Delivery Orders</div>
                </div>
                <div style="width:44px;height:44px;border-radius:10px;background:#fefce8;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">
                    <i class="bi bi-truck" style="color:#ca8a04;"></i>
                </div>
            </div>
            <div class="mt-2" style="font-size:.73rem;color:#6b7280;">
                <span style="color:#f59e0b;font-weight:700;">{{ $stats['submitted_dos'] }}</span> pending ·
                <span style="color:#059669;font-weight:700;">{{ $stats['approved_dos'] }}</span> approved ·
                <span style="color:#dc2626;font-weight:700;">{{ $stats['rejected_dos'] }}</span> rejected
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $stats['total_invoices'] }}</div>
                    <div class="stat-label">Invoices</div>
                </div>
                <div style="width:44px;height:44px;border-radius:10px;background:#fdf4ff;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">
                    <i class="bi bi-receipt" style="color:#7c3aed;"></i>
                </div>
            </div>
            <div class="mt-2" style="font-size:.73rem;color:#6b7280;">
                <span style="color:#059669;font-weight:700;">{{ $stats['approved_invoices'] }}</span> approved
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Delivery Orders --}}
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                <span><i class="bi bi-truck me-2" style="color:#ca8a04;"></i>Recent Delivery Orders</span>
                <span class="badge" style="background:#fefce8;color:#92400e;font-size:.72rem;">{{ $recentDos->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">DO Number</th>
                            <th>PO Number</th>
                            <th>Supplier</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDos as $do)
                        <tr>
                            <td class="px-4">
                                <span class="fw-semibold text-primary" style="font-size:.8rem;font-family:monospace;">{{ $do->do_number }}</span>
                            </td>
                            <td style="font-size:.8rem;font-family:monospace;">{{ $do->po_number ?? '—' }}</td>
                            <td style="font-size:.82rem;">{{ $do->supplier?->supplier_name ?? '—' }}</td>
                            <td>
                                @php
                                    $dc = ['draft'=>'secondary','submitted'=>'warning','under_review'=>'info','approved'=>'success','rejected'=>'danger'];
                                    $dcc = $dc[$do->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $dcc }} bg-opacity-15 text-{{ $dcc }}" style="font-size:.7rem;">
                                    {{ ucfirst(str_replace('_',' ',$do->status)) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No delivery orders</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

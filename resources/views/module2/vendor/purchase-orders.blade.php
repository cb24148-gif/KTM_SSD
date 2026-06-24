@extends('layouts.app')
@section('title', 'Purchase Orders — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'po.index'])
    <div class="v-main">

        {{-- ── Topbar ──────────────────────────────────────────────────── --}}
        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-file-earmark-text"></i> Purchase Orders
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Purchase Orders</span>
                </div>
            </div>
        </div>

        <div class="v-content">
            <div class="po-page-wrapper">

                {{-- Vendor identity bar --}}
                @if($vendor)
                <div class="page-vendor-bar">
                    <i class="bi bi-building"></i>
                    <span class="pv-name">{{ $vendor->supplier_name }}</span>
                    <span class="pv-dot">·</span>
                    <span class="pv-num">{{ $vendor->vendor_number }}</span>
                    <span class="pv-pill {{ $vendor->isActive() ? 'pv-active' : 'pv-inactive' }}">
                        {{ ucfirst($vendor->status) }}
                    </span>
                </div>
                @endif

                {{-- Page card --}}
                <div class="po-card">
                    <div class="po-card-header">
                        <div class="po-card-title">
                            <i class="bi bi-file-earmark-text"></i>
                            Purchase Orders
                        </div>
                        <div class="po-card-subtitle">
                            Purchase Orders assigned to your account by KTM procurement.
                        </div>
                    </div>

                    @if($purchaseOrders->isEmpty())
                        {{-- Empty state --}}
                        <div class="po-empty">
                            <i class="bi bi-inbox"></i>
                            <div class="po-empty-title">No Purchase Orders found</div>
                            <div class="po-empty-sub">
                                No Purchase Orders assigned to your account.<br>
                                Please contact KTM procurement.
                            </div>
                        </div>

                    @else
                        {{-- PO table --}}
                        <div class="po-table-wrap">
                            <table class="po-table">
                                <thead>
                                    <tr>
                                        <th>PO Number</th>
                                        <th>KTM Project Reference</th>
                                        <th>PO Amount</th>
                                        <th>Issued Date</th>
                                        <th>Status</th>
                                        <th style="text-align:center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseOrders as $po)
                                    <tr>
                                        <td>
                                            <span class="po-num">{{ $po->po_number }}</span>
                                            @if($po->description)
                                                <div class="po-desc">{{ Str::limit($po->description, 60) }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($po->ktm_project_ref)
                                                <span class="po-ref-chip">
                                                    <i class="bi bi-bookmark-fill"></i>
                                                    {{ $po->ktm_project_ref }}
                                                </span>
                                            @else
                                                <span class="po-none">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($po->amount > 0)
                                                <span class="po-amount">RM {{ number_format($po->amount, 2) }}</span>
                                            @else
                                                <span class="po-none">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($po->issued_date)
                                                {{ $po->issued_date->format('d M Y') }}
                                            @else
                                                <span class="po-none">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($po->status === 'active')
                                                <span class="po-status-badge po-active">
                                                    <i class="bi bi-check-circle-fill"></i> Active
                                                </span>
                                            @elseif($po->status === 'closed')
                                                <span class="po-status-badge po-closed">
                                                    <i class="bi bi-lock-fill"></i> Closed
                                                </span>
                                            @else
                                                <span class="po-status-badge po-cancelled">
                                                    <i class="bi bi-x-circle-fill"></i> Cancelled
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align:center;">
                                            @if($po->status === 'active')
                                                <a href="{{ route('vendor.do.create', ['po_number' => $po->po_number]) }}"
                                                   class="btn-create-do">
                                                    <i class="bi bi-truck"></i> Create DO
                                                </a>
                                            @else
                                                <span class="btn-na">
                                                    <i class="bi bi-slash-circle"></i> Not Available
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Summary bar --}}
                        <div class="po-summary-bar">
                            <span>
                                {{ $purchaseOrders->count() }}
                                {{ $purchaseOrders->count() === 1 ? 'Purchase Order' : 'Purchase Orders' }} total
                            </span>
                            <span>
                                {{ $purchaseOrders->where('status', 'active')->count() }}
                                active
                            </span>
                        </div>
                    @endif
                </div>

            </div>{{-- /po-page-wrapper --}}
        </div>
    </div>
</div>

<style>
/* ── Page background ─────────────────────────────────────────── */
.v-main {
    background: #f0f4f8;
}

/* ── Topbar ──────────────────────────────────────────────────── */
.v-topbar { height: auto; min-height: 58px; padding: 10px 28px; }
.v-topbar-left { display: flex; flex-direction: column; gap: 3px; }

/* ── Page wrapper ────────────────────────────────────────────── */
.po-page-wrapper {
    max-width: 1100px;
    margin: 0 auto;
}

/* ── Vendor identity bar ─────────────────────────────────────── */
.page-vendor-bar {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 18px; margin-bottom: 18px;
    background: #fff; border: 1px solid #e5e7eb; border-radius: 10px;
    font-size: 13px; color: #374151;
    box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.page-vendor-bar > i { color: #003087; font-size: 15px; flex-shrink: 0; }
.pv-name { font-weight: 700; color: #1A1A1A; }
.pv-dot  { color: #d1d5db; }
.pv-num  { font-family: 'Courier New', monospace; font-size: 12.5px; color: #6b7280; }
.pv-pill {
    margin-left: auto;
    display: inline-flex; align-items: center;
    padding: 3px 12px; border-radius: 20px;
    font-size: 11.5px; font-weight: 700;
}
.pv-active   { background: #dcfce7; color: #166534; }
.pv-inactive { background: #fee2e2; color: #991b1b; }

/* ── Main card ───────────────────────────────────────────────── */
.po-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(0,0,0,.05);
    overflow: hidden;
}
.po-card-header {
    padding: 18px 24px 16px;
    border-bottom: 1px solid #f3f4f6;
    background: #fafafa;
}
.po-card-title {
    display: flex; align-items: center; gap: 9px;
    font-size: 15px; font-weight: 800; color: #1A1A1A;
    margin-bottom: 4px;
}
.po-card-title > i { color: #003087; font-size: 17px; }
.po-card-subtitle { font-size: 12.5px; color: #6b7280; }

/* ── Empty state ─────────────────────────────────────────────── */
.po-empty {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 12px; padding: 60px 24px; text-align: center;
}
.po-empty > i { font-size: 48px; color: #d1d5db; }
.po-empty-title { font-size: 16px; font-weight: 700; color: #374151; }
.po-empty-sub { font-size: 13.5px; color: #6b7280; line-height: 1.55; }

/* ── Table ───────────────────────────────────────────────────── */
.po-table-wrap { overflow-x: auto; }
.po-table {
    width: 100%; border-collapse: collapse;
    font-size: 13.5px; color: #374151;
}
.po-table thead tr {
    background: #f8fafc;
    border-bottom: 2px solid #e5e7eb;
}
.po-table th {
    padding: 11px 18px;
    text-align: left; font-size: 11px; font-weight: 800;
    color: #9ca3af; text-transform: uppercase; letter-spacing: .07em;
    white-space: nowrap;
}
.po-table td {
    padding: 14px 18px;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}
.po-table tbody tr:last-child td { border-bottom: none; }
.po-table tbody tr:hover td { background: #f8fafc; }

.po-num {
    font-family: 'Courier New', monospace;
    font-weight: 700; font-size: 14px; color: #003087;
}
.po-desc {
    font-size: 11.5px; color: #6b7280; margin-top: 3px;
    line-height: 1.4;
}
.po-ref-chip {
    display: inline-flex; align-items: center; gap: 5px;
    background: #eff6ff; color: #1d4ed8;
    font-size: 12px; font-weight: 600;
    padding: 4px 10px; border-radius: 20px;
}
.po-ref-chip i { font-size: 10px; color: #3b82f6; }
.po-amount { font-weight: 700; color: #1A1A1A; }
.po-none { color: #d1d5db; font-size: 13px; }

/* ── Status badges ───────────────────────────────────────────── */
.po-status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 11px; border-radius: 20px;
    font-size: 11.5px; font-weight: 700; white-space: nowrap;
}
.po-active   { background: #dcfce7; color: #166534; }
.po-closed   { background: #f3f4f6; color: #6b7280; }
.po-cancelled{ background: #fee2e2; color: #991b1b; }

/* ── Action buttons ──────────────────────────────────────────── */
.btn-create-do {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: 8px;
    background: #003087; color: #fff;
    font-size: 12.5px; font-weight: 700; text-decoration: none;
    transition: background .18s, color .18s; white-space: nowrap;
}
.btn-create-do:hover { background: #FFD100; color: #1A1A1A; }
.btn-na {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 8px 14px; border-radius: 8px;
    background: #f3f4f6; color: #9ca3af;
    font-size: 12.5px; font-weight: 600;
    border: 1px solid #e5e7eb; cursor: not-allowed;
    white-space: nowrap;
}

/* ── Summary bar ─────────────────────────────────────────────── */
.po-summary-bar {
    display: flex; justify-content: space-between; align-items: center;
    padding: 11px 20px;
    border-top: 1px solid #f3f4f6;
    background: #fafafa;
    font-size: 12px; color: #6b7280;
}

/* ── Responsive ──────────────────────────────────────────────── */
@media (max-width: 700px) {
    .po-table th, .po-table td { padding: 10px 12px; }
    .v-topbar-breadcrumb { display: none; }
    .page-vendor-bar { flex-wrap: wrap; }
    .pv-pill { margin-left: 0; }
}
</style>
@endsection

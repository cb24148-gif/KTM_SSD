@extends('layouts.app')
@section('title', 'Create Invoice — Select Delivery Order')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'invoice.new'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-receipt-cutoff"></i> Create Invoice</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.invoice.index') }}">Invoice List</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Select Delivery Order</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            {{-- Page Header --}}
            <div class="ni-page-header">
                <div>
                    <h1 class="ni-page-title"><i class="bi bi-truck"></i> Select Approved Delivery Order</h1>
                    <p class="ni-page-sub">
                        Choose an approved Delivery Order to raise an invoice against.
                        Only approved DOs with a Proof of Delivery attached are listed.
                    </p>
                </div>
                <a href="{{ route('vendor.invoice.index') }}" class="ni-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Back to Invoices
                </a>
            </div>

            @if($approvedDos->isEmpty())

                {{-- Empty State --}}
                <div class="ni-empty">
                    <div class="ni-empty-icon"><i class="bi bi-inbox"></i></div>
                    <div class="ni-empty-title">No Approved Delivery Orders Available</div>
                    <div class="ni-empty-sub">
                        Invoices can only be raised against Delivery Orders that are:
                        <ul class="ni-empty-list">
                            <li><i class="bi bi-check-circle-fill" style="color:#059669;"></i> Approved by KTMB</li>
                            <li><i class="bi bi-check-circle-fill" style="color:#059669;"></i> Not already used for an invoice</li>
                            <li><i class="bi bi-check-circle-fill" style="color:#059669;"></i> Have a Proof of Delivery attached</li>
                        </ul>
                    </div>
                    <a href="{{ route('vendor.do.index') }}" class="ni-btn-primary">
                        <i class="bi bi-truck"></i> View Delivery Orders
                    </a>
                </div>

            @else

                {{-- Summary Banner --}}
                <div class="ni-summary-banner">
                    <i class="bi bi-info-circle-fill"></i>
                    <span><strong>{{ $approvedDos->count() }}</strong> approved Delivery Order{{ $approvedDos->count() === 1 ? '' : 's' }} available for invoicing.</span>
                </div>

                {{-- DO Selection Table --}}
                <div class="ni-card">
                    <div class="ni-card-header">
                        <i class="bi bi-truck-flatbed"></i> Available Delivery Orders
                    </div>

                    <div style="overflow-x:auto;">
                        <table class="ni-table">
                            <thead>
                                <tr>
                                    <th>DO Number</th>
                                    <th>PO Number</th>
                                    <th>Supplier</th>
                                    <th>Submitted Date</th>
                                    <th>Status</th>
                                    <th>Proof of Delivery</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($approvedDos as $do)
                                <tr>
                                    <td>
                                        <div class="ni-do-num">{{ $do->do_number }}</div>
                                    </td>
                                    <td>
                                        <span class="ni-po-ref">{{ $do->po_number ?? '—' }}</span>
                                    </td>
                                    <td>
                                        <span class="ni-supplier">{{ $vendor?->supplier_name ?? $do->created_by ?? '—' }}</span>
                                    </td>
                                    <td>
                                        <span class="ni-date">
                                            <i class="bi bi-calendar3" style="font-size:11px;"></i>
                                            {{ $do->created_date?->format('d M Y') ?? $do->created_at?->format('d M Y') ?? '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="ni-badge ni-badge-approved">
                                            <i class="bi bi-check-circle-fill"></i> Approved
                                        </span>
                                    </td>
                                    <td>
                                        @if($do->proof_link)
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <span class="ni-pod-ok"><i class="bi bi-paperclip"></i> Attached</span>
                                                <a href="{{ asset('storage/' . $do->proof_link) }}"
                                                   target="_blank" class="ni-pod-view" title="View Proof of Delivery">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </div>
                                        @else
                                            <span class="ni-pod-missing"><i class="bi bi-dash-circle"></i> Not attached</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('vendor.invoice.create', ['do_id' => $do->do_id]) }}"
                                           class="ni-select-btn">
                                            <i class="bi bi-arrow-right-circle-fill"></i> Select &amp; Create Invoice
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            @endif

        </div>
    </div>
</div>

<style>
/* ── Page Header ── */
.ni-page-header {
    display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:14px;
    background:#fff;border:1px solid #e5e7eb;border-radius:12px;
    padding:18px 24px;margin-bottom:22px;box-shadow:0 2px 6px rgba(0,0,0,.04);
}
.ni-page-title {
    font-size:15px;font-weight:800;color:#1A1A1A;margin:0 0 4px;
    display:flex;align-items:center;gap:8px;
}
.ni-page-title i { color:#003087; }
.ni-page-sub { font-size:12.5px;color:#6b7280;margin:0; }

/* ── Buttons ── */
.ni-btn-ghost {
    display:inline-flex;align-items:center;gap:7px;
    padding:9px 18px;border-radius:8px;
    background:#f3f4f6;color:#374151;
    border:1px solid #e5e7eb;text-decoration:none;
    font-size:13px;font-weight:700;white-space:nowrap;
    transition:background .15s;
}
.ni-btn-ghost:hover { background:#e5e7eb; }
.ni-btn-primary {
    display:inline-flex;align-items:center;gap:7px;
    padding:10px 20px;border-radius:8px;
    background:#003087;color:#fff;
    font-size:13px;font-weight:700;text-decoration:none;
    transition:background .15s;margin-top:4px;
}
.ni-btn-primary:hover { background:#002060;color:#FFD100; }

/* ── Summary Banner ── */
.ni-summary-banner {
    display:flex;align-items:center;gap:10px;
    background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;
    padding:12px 18px;margin-bottom:18px;
    font-size:13px;color:#1e40af;font-weight:500;
}
.ni-summary-banner i { font-size:16px;color:#3b82f6;flex-shrink:0; }

/* ── Empty State ── */
.ni-empty {
    display:flex;flex-direction:column;align-items:center;
    padding:60px 24px;gap:14px;text-align:center;
    background:#fff;border:1px solid #e5e7eb;border-radius:12px;
}
.ni-empty-icon {
    width:60px;height:60px;border-radius:16px;
    background:#f3f4f6;
    display:flex;align-items:center;justify-content:center;
    font-size:28px;color:#9ca3af;
}
.ni-empty-title { font-size:16px;font-weight:800;color:#374151;margin:0; }
.ni-empty-sub { font-size:13px;color:#6b7280;margin:0;max-width:380px; }
.ni-empty-list {
    list-style:none;padding:0;margin:8px 0 0;
    display:flex;flex-direction:column;gap:6px;text-align:left;
}
.ni-empty-list li {
    display:flex;align-items:center;gap:8px;
    font-size:13px;color:#374151;font-weight:500;
}

/* ── Card ── */
.ni-card {
    background:#fff;border:1px solid #e5e7eb;border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);overflow:hidden;
}
.ni-card-header {
    display:flex;align-items:center;gap:8px;
    padding:14px 20px;border-bottom:1px solid #f3f4f6;
    font-size:13.5px;font-weight:800;color:#1A1A1A;background:#fafafa;
}
.ni-card-header i { color:#003087;font-size:15px; }

/* ── Table ── */
.ni-table { width:100%;border-collapse:collapse;font-size:13px; }
.ni-table th {
    padding:10px 16px;text-align:left;
    font-size:11px;font-weight:700;color:#9ca3af;
    text-transform:uppercase;letter-spacing:.5px;
    border-bottom:1px solid #f3f4f6;background:#fafafa;
    white-space:nowrap;
}
.ni-table td {
    padding:13px 16px;border-bottom:1px solid #f9fafb;
    vertical-align:middle;color:#374151;
}
.ni-table tr:last-child td { border-bottom:none; }
.ni-table tr:hover td { background:#fafafa; }

/* ── Cell content ── */
.ni-do-num {
    font-family:'Courier New',monospace;font-weight:800;
    font-size:14px;color:#003087;
}
.ni-po-ref {
    font-family:'Courier New',monospace;font-size:12.5px;
    font-weight:600;color:#374151;
}
.ni-supplier { font-size:13px;font-weight:600;color:#1A1A1A; }
.ni-date {
    display:inline-flex;align-items:center;gap:5px;
    font-size:12.5px;color:#6b7280;
}

/* ── Status Badge ── */
.ni-badge {
    display:inline-flex;align-items:center;gap:4px;
    padding:3px 10px;border-radius:20px;
    font-size:11.5px;font-weight:700;white-space:nowrap;
}
.ni-badge-approved {
    background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;
}

/* ── Proof of Delivery ── */
.ni-pod-ok {
    display:inline-flex;align-items:center;gap:4px;
    font-size:12px;font-weight:700;color:#059669;
}
.ni-pod-view {
    display:inline-flex;align-items:center;justify-content:center;
    width:28px;height:28px;border-radius:7px;
    background:#f0fdf4;color:#059669;border:1px solid #bbf7d0;
    font-size:13px;text-decoration:none;transition:background .15s;
}
.ni-pod-view:hover { background:#059669;color:#fff;border-color:#059669; }
.ni-pod-missing {
    display:inline-flex;align-items:center;gap:4px;
    font-size:12px;color:#d1d5db;font-weight:600;
}

/* ── Select Button ── */
.ni-select-btn {
    display:inline-flex;align-items:center;gap:7px;
    padding:8px 16px;border-radius:8px;
    background:#003087;color:#fff;
    font-size:12.5px;font-weight:700;
    text-decoration:none;white-space:nowrap;
    transition:background .15s,color .15s;
    border:1.5px solid #003087;
}
.ni-select-btn:hover { background:#FFD100;color:#1A1A1A;border-color:#FFD100; }

@media (max-width:700px) {
    .ni-page-header { flex-direction:column; }
    .ni-table th:nth-child(3),
    .ni-table td:nth-child(3) { display:none; }
}
</style>
@endsection

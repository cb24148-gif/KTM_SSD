@extends('layouts.app')
@section('title', 'My Status — KTM eDOIS Vendor Portal')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">

    @include('module1.vendor.layout', ['active' => 'status'])

    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-card-checklist"></i> My Status
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>My Status</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            {{-- Tabs --}}
            <div class="status-tabs">
                <button class="stab active" data-tab="module1">
                    <i class="bi bi-shield-check"></i> Account &amp; Profile
                </button>
                <button class="stab" data-tab="module2">
                    <i class="bi bi-truck"></i> Delivery Orders
                </button>
                <button class="stab" data-tab="module3">
                    <i class="bi bi-receipt-cutoff"></i> Invoices &amp; Payment
                </button>
            </div>

            {{-- Module 1: Account & Profile status --}}
            <div id="tab-module1" class="tab-panel active">

                <div class="status-summary-row">
                    <div class="summary-box @if($vendor && $vendor->status === 'active') box-green @else box-gray @endif">
                        <div class="summary-icon"><i class="bi bi-building-check"></i></div>
                        <div>
                            <div class="summary-label">Supplier Record</div>
                            <div class="summary-val">{{ $vendor ? 'Linked' : 'Not Linked' }}</div>
                        </div>
                    </div>
                    <div class="summary-box @if($vendor && $vendor->status === 'active') box-green @else box-red @endif">
                        <div class="summary-icon"><i class="bi bi-person-check"></i></div>
                        <div>
                            <div class="summary-label">Account Status</div>
                            <div class="summary-val">{{ $vendor ? ucfirst($vendor->status) : 'Unknown' }}</div>
                        </div>
                    </div>
                    <div class="summary-box box-blue">
                        <div class="summary-icon"><i class="bi bi-envelope-check"></i></div>
                        <div>
                            <div class="summary-label">Registered Email</div>
                            <div class="summary-val">{{ session('email') }}</div>
                        </div>
                    </div>
                </div>

                {{-- Registry access log (Module 1 context — authentication events) --}}
                @if($recentLogs->isNotEmpty())
                    <div class="panel mt-20">
                        <div class="panel-header">
                            <i class="bi bi-shield-lock"></i> Master System Transaction Log
                            <small style="font-weight:400;color:#9ca3af;margin-left:auto;font-size:11px;">
                                Last {{ $recentLogs->count() }} registry communications
                            </small>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Action</th>
                                        <th>Result</th>
                                        <th>IP Address</th>
                                        <th>Logged At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentLogs as $i => $log)
                                        <tr>
                                            <td class="log-seq">{{ $i + 1 }}</td>
                                            <td><span class="log-action">{{ $log->action ?? 'N/A' }}</span></td>
                                            <td>
                                                <span class="log-result">{{ $log->result ?? 'N/A' }}</span>
                                            </td>
                                            <td class="log-ip">{{ $log->ip_address ?? '—' }}</td>
                                            <td class="log-time">{{ ($log->logged_at ?? null) ? \Carbon\Carbon::parse($log->logged_at)->format('d M Y, H:i:s') : '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

            </div>

            {{-- Module 2: Delivery Orders --}}
            <div id="tab-module2" class="tab-panel">

                @if(!$vendor)
                    <div class="mod-no-vendor">
                        <i class="bi bi-building-x"></i>
                        <span>No supplier profile linked — Delivery Order submission is unavailable.</span>
                    </div>
                @elseif(!$vendor->isActive())
                    <div class="mod-no-vendor mod-inactive">
                        <i class="bi bi-slash-circle-fill"></i>
                        <span>Your supplier account is <strong>{{ ucfirst($vendor->status) }}</strong>. DO submission is restricted until the account is reactivated by KTM.</span>
                    </div>
                @endif

                {{-- DO stat boxes --}}
                <div class="mod-stat-row">
                    <div class="mod-stat mod-stat-all">
                        <div class="mod-stat-num">{{ $doTotal }}</div>
                        <div class="mod-stat-label">Total DOs</div>
                    </div>
                    <div class="mod-stat mod-stat-blue">
                        <div class="mod-stat-num">{{ $doStats['submitted'] ?? 0 }}</div>
                        <div class="mod-stat-label">Submitted</div>
                    </div>
                    <div class="mod-stat mod-stat-yellow">
                        <div class="mod-stat-num">{{ $doStats['under_review'] ?? 0 }}</div>
                        <div class="mod-stat-label">Under Review</div>
                    </div>
                    <div class="mod-stat mod-stat-green">
                        <div class="mod-stat-num">{{ $doStats['approved'] ?? 0 }}</div>
                        <div class="mod-stat-label">Approved</div>
                    </div>
                    <div class="mod-stat mod-stat-red">
                        <div class="mod-stat-num">{{ $doStats['rejected'] ?? 0 }}</div>
                        <div class="mod-stat-label">Rejected</div>
                    </div>
                </div>

                @if($doTotal === 0)
                    <div class="mod-empty">
                        <i class="bi bi-inbox"></i>
                        <p>No Delivery Orders found for your account. Submit your first DO to get started.</p>
                    </div>
                @endif

                {{-- DO workflow reminder --}}
                <div class="mod-workflow-bar">
                    <span class="mwb-step mwb-done"><i class="bi bi-upload"></i> Submit DO</span>
                    <i class="bi bi-chevron-right mwb-arrow"></i>
                    <span class="mwb-step"><i class="bi bi-search"></i> Under Review</span>
                    <i class="bi bi-chevron-right mwb-arrow"></i>
                    <span class="mwb-step"><i class="bi bi-check-circle"></i> Approved</span>
                    <i class="bi bi-chevron-right mwb-arrow"></i>
                    <span class="mwb-step"><i class="bi bi-receipt-cutoff"></i> Invoice Ready</span>
                </div>

                <div class="mod-actions">
                    @if($vendor && $vendor->isActive())
                        <a href="{{ route('vendor.do.create') }}" class="mod-btn mod-btn-primary">
                            <i class="bi bi-plus-circle"></i> Create DO
                        </a>
                    @endif
                    <a href="{{ route('vendor.do.index') }}" class="mod-btn mod-btn-secondary">
                        <i class="bi bi-list-ul"></i> DO List
                    </a>
                </div>

            </div>

            {{-- Module 3: Invoices & Payment --}}
            <div id="tab-module3" class="tab-panel">

                @if(!$vendor)
                    <div class="mod-no-vendor">
                        <i class="bi bi-building-x"></i>
                        <span>No supplier profile linked — Invoice submission is unavailable.</span>
                    </div>
                @elseif(!$vendor->isActive())
                    <div class="mod-no-vendor mod-inactive">
                        <i class="bi bi-slash-circle-fill"></i>
                        <span>Your supplier account is <strong>{{ ucfirst($vendor->status) }}</strong>. Invoice submission requires an active account.</span>
                    </div>
                @endif

                {{-- Invoice stat boxes --}}
                <div class="mod-stat-row">
                    <div class="mod-stat mod-stat-all">
                        <div class="mod-stat-num">{{ $invoiceTotal }}</div>
                        <div class="mod-stat-label">Total Invoices</div>
                    </div>
                    <div class="mod-stat mod-stat-yellow">
                        <div class="mod-stat-num">{{ $invoiceStats['submitted'] ?? 0 }}</div>
                        <div class="mod-stat-label">Submitted</div>
                    </div>
                    <div class="mod-stat mod-stat-blue">
                        <div class="mod-stat-num">{{ $invoiceStats['payment_processing'] ?? 0 }}</div>
                        <div class="mod-stat-label">Processing</div>
                    </div>
                    <div class="mod-stat mod-stat-green">
                        <div class="mod-stat-num">{{ $invoiceStats['paid'] ?? 0 }}</div>
                        <div class="mod-stat-label">Paid</div>
                    </div>
                    <div class="mod-stat mod-stat-red">
                        <div class="mod-stat-num">{{ $invoiceStats['rejected'] ?? 0 }}</div>
                        <div class="mod-stat-label">Rejected</div>
                    </div>
                </div>

                @if($invoiceTotal === 0)
                    <div class="mod-empty">
                        <i class="bi bi-inbox"></i>
                        <p>No invoices found. To create an invoice, first have a Delivery Order approved by KTM.</p>
                    </div>
                @endif

                {{-- Invoice workflow reminder --}}
                <div class="mod-workflow-bar">
                    <span class="mwb-step mwb-done"><i class="bi bi-file-earmark-plus"></i> Submit Invoice</span>
                    <i class="bi bi-chevron-right mwb-arrow"></i>
                    <span class="mwb-step"><i class="bi bi-bank"></i> Finance Review</span>
                    <i class="bi bi-chevron-right mwb-arrow"></i>
                    <span class="mwb-step"><i class="bi bi-gear"></i> Processing</span>
                    <i class="bi bi-chevron-right mwb-arrow"></i>
                    <span class="mwb-step"><i class="bi bi-cash-coin"></i> Paid</span>
                </div>

                <div class="mod-actions">
                    @if($vendor && $vendor->isActive())
                        <a href="{{ route('vendor.invoice.create') }}" class="mod-btn mod-btn-primary">
                            <i class="bi bi-plus-circle"></i> Create Invoice
                        </a>
                    @endif
                    <a href="{{ route('vendor.invoice.index') }}" class="mod-btn mod-btn-secondary">
                        <i class="bi bi-receipt"></i> View My Invoices
                    </a>
                </div>

            </div>

        </div>{{-- /v-content --}}
    </div>{{-- /v-main --}}
</div>{{-- /v-shell --}}

<style>
/* Tabs */
.status-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 24px;
    background: #fff;
    border-radius: 10px;
    padding: 6px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
}
.stab {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    color: #6b7280;
    background: transparent;
    border: none;
    cursor: pointer;
    transition: background 0.18s, color 0.18s;
}
.stab:hover { background: #f3f4f6; color: #1A1A1A; }
.stab.active { background: #003087; color: #fff; }
.stab.active .stab-badge { background: rgba(255,209,0,0.3); color: #FFD100; }
.stab-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 10px;
    background: #f3f4f6;
    color: #9ca3af;
    margin-left: 2px;
}

.tab-panel { display: none; }
.tab-panel.active { display: block; }

/* Summary boxes */
.status-summary-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
.summary-box {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #fff;
    border-radius: 10px;
    padding: 16px 18px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.summary-icon {
    width: 40px; height: 40px;
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.box-green .summary-icon { background: rgba(16,185,129,0.10); color: #059669; }
.box-red   .summary-icon { background: rgba(239,68,68,0.10);  color: #dc2626; }
.box-blue  .summary-icon { background: rgba(0,48,135,0.10);   color: #003087; }
.box-gray  .summary-icon { background: #f3f4f6; color: #9ca3af; }
.summary-label { font-size: 11px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; }
.summary-val   { font-size: 14.5px; font-weight: 700; color: #1A1A1A; margin-top: 2px; word-break: break-word; }

/* Panel */
.panel {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    border: 1px solid #e5e7eb;
    overflow: hidden;
}
.mt-20 { margin-top: 20px; }
.panel-header {
    display: flex;
    align-items: center;
    padding: 14px 20px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 13.5px;
    font-weight: 700;
    color: #1A1A1A;
    background: #fafafa;
    gap: 8px;
}
.panel-header i { color: #003087; }
.panel-body { padding: 24px 28px; }

/* Audit table */
.audit-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
}
.audit-table th {
    padding: 9px 16px;
    text-align: left;
    font-size: 11px; font-weight: 700; color: #9ca3af;
    text-transform: uppercase; letter-spacing: 0.5px;
    border-bottom: 1px solid #f3f4f6;
    background: #fafafa;
}
.audit-table td {
    padding: 10px 16px;
    border-bottom: 1px solid #f9fafb; color: #374151;
}
.audit-table tr:last-child td { border-bottom: none; }
.log-seq  { color: #d1d5db; font-size: 12px; }
.log-action {
    font-family: 'Courier New', monospace; font-size: 12px;
    background: #f3f4f6; padding: 2px 8px; border-radius: 4px; color: #374151;
}
.log-result {
    display: inline-flex; align-items: center;
    padding: 2px 9px; border-radius: 12px;
    font-size: 11.5px; font-weight: 700;
}
.log-success   { background: #dcfce7; color: #166534; }
.log-not_found { background: #f3f4f6; color: #6b7280; }
.log-inactive  { background: #fee2e2; color: #991b1b; }
.log-suspended { background: #fef9c3; color: #713f12; }
.log-ip   { font-family: 'Courier New', monospace; font-size: 11.5px; color: #6b7280; }
.log-time { font-size: 11.5px; color: #9ca3af; white-space: nowrap; }

/* (coming-soon styles removed — modules are now live) */

.cs-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 20px;
    border-radius: 20px;
    background: #003087;
    color: #FFD100;
    font-size: 13px;
    font-weight: 700;
}

/* ── Module stat boxes (Module 2 & 3 tabs) ─────────────── */
.mod-stat-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}
.mod-stat {
    flex: 1;
    min-width: 100px;
    background: #fff;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    padding: 16px 14px;
    text-align: center;
    box-shadow: 0 1px 4px rgba(0,0,0,.04);
}
.mod-stat-num {
    font-size: 26px;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 6px;
}
.mod-stat-label {
    font-size: 11px;
    font-weight: 600;
    color: #9ca3af;
    text-transform: uppercase;
    letter-spacing: .04em;
}
.mod-stat-all    .mod-stat-num { color: #003087; }
.mod-stat-neutral .mod-stat-num { color: #6b7280; }
.mod-stat-blue   .mod-stat-num { color: #1d4ed8; }
.mod-stat-yellow .mod-stat-num { color: #d97706; }
.mod-stat-green  .mod-stat-num { color: #059669; }
.mod-stat-red    .mod-stat-num { color: #dc2626; }

.mod-empty {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #f9fafb;
    border: 1px dashed #d1d5db;
    border-radius: 10px;
    padding: 18px 22px;
    margin-bottom: 20px;
    font-size: 13.5px;
    color: #6b7280;
}
.mod-empty i { font-size: 22px; color: #d1d5db; flex-shrink: 0; }
.mod-empty p  { margin: 0; }

.mod-no-vendor {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-left: 4px solid #f59e0b;
    border-radius: 8px;
    padding: 12px 16px;
    margin-bottom: 18px;
    font-size: 13px;
    color: #92400e;
}
.mod-no-vendor.mod-inactive {
    background: #fef2f2;
    border-color: #fecaca;
    border-left-color: #dc2626;
    color: #991b1b;
}
.mod-no-vendor i { font-size: 16px; flex-shrink: 0; }

.mod-workflow-bar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    background: #f0f4ff;
    border: 1px solid #c7d7fc;
    border-radius: 10px;
    padding: 12px 18px;
    margin-bottom: 20px;
}
.mwb-step {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12.5px;
    font-weight: 600;
    color: #374151;
    padding: 4px 10px;
    border-radius: 6px;
    background: rgba(255,255,255,.7);
}
.mwb-step.mwb-done { background: #003087; color: #FFD100; }
.mwb-arrow { color: #c7d7fc; font-size: 13px; }

.mod-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.mod-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 11px 22px;
    border-radius: 9px;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    transition: background .18s, color .18s;
}
.mod-btn-primary  { background: #003087; color: #fff; }
.mod-btn-primary:hover  { background: #FFD100; color: #1A1A1A; }
.mod-btn-secondary { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
.mod-btn-secondary:hover { background: #e5e7eb; }
</style>

<script>
document.querySelectorAll('.stab').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var tab = this.dataset.tab;
        document.querySelectorAll('.stab').forEach(function(b) { b.classList.remove('active'); });
        document.querySelectorAll('.tab-panel').forEach(function(p) { p.classList.remove('active'); });
        this.classList.add('active');
        document.getElementById('tab-' + tab).classList.add('active');
    });
});
</script>
@endsection

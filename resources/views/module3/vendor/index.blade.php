@extends('layouts.app')
@section('title', 'Invoice List — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'invoice.index'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title">
                    <i class="bi bi-receipt"></i> Invoice List
                </div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Invoice List</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            @if(session('success'))
                <div class="il-flash il-flash-ok">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="il-flash il-flash-err">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                </div>
            @endif

            {{-- ── Page Header ── --}}
            <div class="il-page-header">
                <div>
                    <h1 class="il-page-title">Invoice List</h1>
                </div>
                @if($invoices->isNotEmpty())
                    <a href="{{ route('vendor.invoice.new') }}" class="il-btn-primary">
                        <i class="bi bi-plus-lg"></i> Create New Invoice
                    </a>
                @endif
            </div>

            {{-- ── Summary Cards ── --}}
            <div class="il-summary">
                <div class="il-sum-card">
                    <div class="il-sum-num">{{ $counts['all'] ?? 0 }}</div>
                    <div class="il-sum-label">Total</div>
                </div>
                <div class="il-sum-card il-sum-draft {{ request('status') === 'draft' ? 'il-sum-active' : '' }}">
                    <div class="il-sum-num">{{ $counts['draft'] ?? 0 }}</div>
                    <div class="il-sum-label">Draft</div>
                    @if(($counts['draft'] ?? 0) > 0)
                    <a href="{{ route('vendor.invoice.index') }}?status=draft" class="il-sum-view-link">View Drafts →</a>
                    @endif
                </div>
                <div class="il-sum-card il-sum-submitted">
                    <div class="il-sum-num">{{ $counts['submitted'] ?? 0 }}</div>
                    <div class="il-sum-label">Submitted</div>
                </div>
                <div class="il-sum-card il-sum-paid">
                    <div class="il-sum-num">{{ $counts['paid'] ?? 0 }}</div>
                    <div class="il-sum-label">Paid</div>
                </div>
            </div>

            {{-- ── Invoice List ── --}}
            @php
                $statusFilter    = request('status');
                $displayInvoices = $statusFilter
                    ? $invoices->filter(fn($inv) => $inv->status === $statusFilter)
                    : $invoices;
            @endphp

            @if($statusFilter)
            <div class="il-filter-bar">
                <i class="bi bi-funnel-fill"></i>
                Showing <strong>{{ ucfirst($statusFilter) }}</strong> invoices only.
                <a href="{{ route('vendor.invoice.index') }}" class="il-filter-clear">Clear filter ×</a>
            </div>
            @endif

            <div class="il-card">
                <div class="il-card-header">
                    <span><i class="bi bi-receipt-cutoff"></i> Invoices</span>
                </div>

                @if($displayInvoices->isEmpty())
                    {{-- Empty State --}}
                    <div class="il-empty">
                        <div class="il-empty-icon"><i class="bi bi-receipt"></i></div>
                        <div class="il-empty-title">No invoices created yet</div>
                        <div class="il-empty-sub">Create an invoice from an approved Delivery Order.</div>
                        <a href="{{ route('vendor.invoice.new') }}" class="il-btn-primary">
                            <i class="bi bi-plus-lg"></i> Create New Invoice
                        </a>
                    </div>
                @else
                    <div style="overflow-x:auto;">
                        <table class="il-table">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>DO Number</th>
                                    <th>PO Number</th>
                                    <th class="il-col-total">Total (RM)</th>
                                    <th class="il-col-status">Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($displayInvoices as $inv)
                                    @php
                                        $doNum  = $inv->deliveryOrder?->do_number ?? ($inv->do_id ? '#'.$inv->do_id : '—');
                                        $poNum  = $inv->deliveryOrder?->po_number ?? '—';

                                        $badges = [
                                            'draft'              => ['cls'=>'il-b-draft',      'label'=>'Draft'],
                                            'submitted'          => ['cls'=>'il-b-submitted',   'label'=>'Submitted'],
                                            'finance_review'     => ['cls'=>'il-b-finance',     'label'=>'Finance Review'],
                                            'payment_processing' => ['cls'=>'il-b-processing',  'label'=>'Processing'],
                                            'paid'               => ['cls'=>'il-b-paid',        'label'=>'Paid'],
                                            'rejected'           => ['cls'=>'il-b-rejected',    'label'=>'Rejected'],
                                            'overdue'            => ['cls'=>'il-b-overdue',     'label'=>'Overdue'],
                                        ];
                                        $badge = $badges[$inv->status] ?? ['cls'=>'il-b-submitted','label'=>ucfirst($inv->status)];
                                    @endphp
                                    <tr>
                                        <td>
                                            <span class="il-inv-num">{{ $inv->invoice_number }}</span>
                                        </td>
                                        <td>
                                            <span class="il-ref">{{ $doNum }}</span>
                                        </td>
                                        <td>
                                            <span class="il-ref">{{ $poNum }}</span>
                                        </td>
                                        <td class="il-amount il-col-total">
                                            {{ number_format($inv->total, 2) }}
                                        </td>
                                        <td class="il-col-status">
                                            <span class="il-badge {{ $badge['cls'] }}">{{ $badge['label'] }}</span>
                                        </td>
                                        <td class="il-actions">
                                            <a href="{{ route('vendor.invoice.show', $inv->invoice_id) }}"
                                               class="il-act il-act-view" title="View">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            @if($inv->status === 'draft')
                                                <a href="{{ route('vendor.invoice.edit', $inv->invoice_id) }}"
                                                   class="il-act il-act-edit" title="Edit Draft">
                                                    <i class="bi bi-pencil-square"></i> Edit Draft
                                                </a>
                                            @endif
                                            <a href="{{ route('invoice.pdf.preview', $inv->invoice_id) }}"
                                               class="il-act il-act-preview" title="Preview" target="_blank">
                                                <i class="bi bi-file-earmark-text"></i> Preview
                                            </a>
                                            @if($inv->status !== 'draft')
                                                <a href="{{ route('vendor.invoice.pdf', $inv->invoice_id) }}"
                                                   class="il-act il-act-pdf" title="Download PDF" target="_blank">
                                                    <i class="bi bi-download"></i> PDF
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>{{-- /v-content --}}
    </div>{{-- /v-main --}}
</div>{{-- /v-shell --}}

<style>
/* ── Flash ── */
.il-flash {
    display: flex; align-items: center; gap: 9px;
    padding: 12px 16px; border-radius: 8px;
    font-size: 13.5px; font-weight: 600; margin-bottom: 18px;
}
.il-flash i { font-size: 15px; }
.il-flash-ok  { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.il-flash-err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

/* ── Page Header ── */
.il-page-header {
    display: flex; align-items: flex-start;
    justify-content: space-between; gap: 16px;
    margin-bottom: 22px;
}
.il-page-title {
    font-size: 20px; font-weight: 800;
    color: #1A1A1A; margin: 0 0 3px;
}
.il-page-sub {
    font-size: 13px; color: #6b7280; margin: 0;
}

/* ── Primary Button ── */
.il-btn-primary {
    display: inline-flex; align-items: center; gap: 6px;
    background: #003087; color: #fff;
    padding: 9px 18px; border-radius: 8px;
    font-size: 13px; font-weight: 700;
    text-decoration: none; white-space: nowrap;
    transition: background .18s;
    flex-shrink: 0;
}
.il-btn-primary:hover { background: #002060; color: #FFD100; }

/* ── Summary Cards ── */
.il-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 22px;
}
.il-sum-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-top: 3px solid #e5e7eb;
    border-radius: 10px;
    padding: 14px 16px;
    box-shadow: 0 1px 4px rgba(0,0,0,.04);
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    gap: 5px;
}
.il-sum-card.il-sum-draft      { border-top-color: #f59e0b; }
.il-sum-card.il-sum-submitted  { border-top-color: #0ea5e9; }
.il-sum-card.il-sum-paid       { border-top-color: #059669; }
.il-sum-card.il-sum-active { box-shadow: 0 0 0 2px #f59e0b; }
.il-sum-num   { font-size: 24px; font-weight: 900; color: #1A1A1A; line-height: 1; }
.il-sum-label { font-size: 12px; color: #6b7280; font-weight: 500; }
.il-sum-view-link {
    font-size: 11px; font-weight: 700; color: #d97706;
    text-decoration: none; margin-top: 2px;
}
.il-sum-view-link:hover { text-decoration: underline; }

/* ── Filter Bar ── */
.il-filter-bar {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 16px; border-radius: 8px; margin-bottom: 14px;
    background: #fffbeb; border: 1px solid #fde68a;
    font-size: 13px; color: #92400e;
}
.il-filter-bar i { color: #f59e0b; }
.il-filter-clear {
    margin-left: auto; font-size: 12px; font-weight: 700;
    color: #92400e; text-decoration: none; padding: 2px 8px;
    border: 1px solid #fbbf24; border-radius: 5px;
}
.il-filter-clear:hover { background: #fef3c7; }

/* ── Card ── */
.il-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 1px 6px rgba(0,0,0,.05);
    overflow: hidden;
}
.il-card-header {
    display: flex; align-items: center;
    padding: 14px 20px;
    border-bottom: 1px solid #f3f4f6;
    font-size: 14px; font-weight: 700; color: #1A1A1A;
}
.il-card-header i { color: #003087; margin-right: 7px; }

/* ── Empty State ── */
.il-empty {
    display: flex; flex-direction: column;
    align-items: center; gap: 10px;
    padding: 52px 24px; text-align: center;
}
.il-empty-icon {
    width: 52px; height: 52px; border-radius: 14px;
    background: #f3f4f6;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; color: #9ca3af;
    margin-bottom: 4px;
}
.il-empty-title { font-size: 15px; font-weight: 700; color: #374151; }
.il-empty-sub   { font-size: 13px; color: #9ca3af; margin-bottom: 6px; }

/* ── Table ── */
.il-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.il-table th {
    padding: 10px 14px;
    text-align: left; font-size: 11px; font-weight: 700;
    color: #9ca3af; text-transform: uppercase; letter-spacing: .5px;
    border-bottom: 1px solid #f3f4f6; background: #fafafa;
    white-space: nowrap; vertical-align: middle;
}
.il-th-right  { text-align: right; }
.il-th-center { text-align: center; }
.il-table td {
    padding: 11px 14px;
    border-bottom: 1px solid #f9fafb;
    color: #374151; vertical-align: middle;
}
.il-td-center { text-align: center; vertical-align: middle; }
.il-col-total {
    width: 130px;
    min-width: 110px;
    text-align: left;
    white-space: nowrap;
}
.il-col-status {
    width: 140px;
    min-width: 120px;
    text-align: left;
    white-space: nowrap;
}
.il-table tr:last-child td { border-bottom: none; }
.il-table tr:hover td { background: #fafafa; }

.il-inv-num {
    font-family: 'Courier New', monospace;
    font-weight: 700; color: #003087;
}
.il-ref {
    font-family: 'Courier New', monospace;
    font-size: 12px; color: #6b7280;
}
.il-amount {
    font-family: 'Courier New', monospace;
    font-weight: 700; color: #1A1A1A;
    text-align: left;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

/* ── Status Badges ── */
.il-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 90px;
    height: 26px;
    padding: 0 12px;
    border-radius: 20px;
    font-size: 11.5px; font-weight: 700; white-space: nowrap;
}
.il-b-draft      { background: #fef3c7; color: #92400e; }
.il-b-submitted  { background: #dbeafe; color: #1d4ed8; }
.il-b-finance    { background: #ede9fe; color: #6d28d9; }
.il-b-processing { background: #ffedd5; color: #c2410c; }
.il-b-paid       { background: #dcfce7; color: #166534; }
.il-b-rejected   { background: #fee2e2; color: #991b1b; }
.il-b-overdue    { background: #fee2e2; color: #991b1b; }

/* ── Action Buttons ── */
.il-actions { white-space: nowrap; }
.il-act {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 11.5px; font-weight: 700;
    padding: 3px 9px; border-radius: 5px; border: 1px solid;
    text-decoration: none; transition: all .15s;
    margin-right: 3px;
}
.il-act-view    { color: #003087; background: #eff6ff; border-color: #bfdbfe; }
.il-act-view:hover { background: #003087; color: #fff; border-color: #003087; }
.il-act-edit    { color: #92400e; background: #fefce8; border-color: #fde047; }
.il-act-edit:hover { background: #f59e0b; color: #fff; border-color: #f59e0b; }
.il-act-preview { color: #065f46; background: #f0fdf4; border-color: #6ee7b7; }
.il-act-preview:hover { background: #059669; color: #fff; border-color: #059669; }
.il-act-pdf     { color: #7c3aed; background: #f5f3ff; border-color: #c4b5fd; }
.il-act-pdf:hover { background: #7c3aed; color: #fff; border-color: #7c3aed; }

@media (max-width: 700px) {
    .il-summary { grid-template-columns: 1fr 1fr; }
    .il-page-header { flex-direction: column; align-items: flex-start; }
}
</style>
@endsection

@extends('module4.management.layout')
@section('title', 'Invoice Summary Report')
@section('page-title', 'Invoice Summary Report')

@section('content')

<div class="readonly-notice">
    <i class="bi bi-eye me-1"></i>
    <strong>View Only</strong> — This report is read-only. Management cannot approve, reject, or modify invoices.
</div>

{{-- ── Status Count Cards ───────────────────────────────────────────── --}}
@php
$statusDefs = [
    ['key'=>'submitted',          'label'=>'Submitted',          'icon'=>'bi-send',                'color'=>'#1e40af','bg'=>'#dbeafe','border'=>'#93c5fd'],
    ['key'=>'finance_review',     'label'=>'Finance Review',     'icon'=>'bi-search',              'color'=>'#0369a1','bg'=>'#e0f2fe','border'=>'#7dd3fc'],
    ['key'=>'payment_processing', 'label'=>'Payment Processing', 'icon'=>'bi-credit-card',         'color'=>'#6b21a8','bg'=>'#f3e8ff','border'=>'#d8b4fe'],
    ['key'=>'paid',               'label'=>'Paid',               'icon'=>'bi-check-circle-fill',   'color'=>'#166534','bg'=>'#dcfce7','border'=>'#86efac'],
    ['key'=>'rejected',           'label'=>'Rejected',           'icon'=>'bi-x-circle-fill',       'color'=>'#991b1b','bg'=>'#fef2f2','border'=>'#fecaca'],
    ['key'=>'overdue',            'label'=>'Overdue',            'icon'=>'bi-exclamation-triangle-fill','color'=>'#92400e','bg'=>'#fff7ed','border'=>'#fdba74'],
];
@endphp

<div class="row g-3 mb-4">
    @foreach($statusDefs as $s)
    <div class="col-6 col-md-4 col-lg-3">
        <div class="sum-stat-card" style="border-color:{{ $s['border'] }};background:{{ $s['bg'] }};">
            <div class="sum-stat-icon" style="color:{{ $s['color'] }};"><i class="bi {{ $s['icon'] }}"></i></div>
            <div class="sum-stat-count" style="color:{{ $s['color'] }};">{{ $counts[$s['key']] ?? 0 }}</div>
            <div class="sum-stat-label">{{ $s['label'] }}</div>
        </div>
    </div>
    @endforeach
    <div class="col-6 col-md-4 col-lg-3">
        <div class="sum-stat-card" style="border-color:#c7d2fe;background:#eef2ff;">
            <div class="sum-stat-icon" style="color:#4338ca;"><i class="bi bi-receipt-cutoff"></i></div>
            <div class="sum-stat-count" style="color:#4338ca;">{{ $counts['total'] }}</div>
            <div class="sum-stat-label">Total Invoices</div>
        </div>
    </div>
</div>

{{-- ── Financial Summary ────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    @php
    $amtCards = [
        ['label'=>'Total Invoiced',    'value'=>$amounts['total_invoiced'],  'color'=>'#003087','sub'=>'All invoices combined'],
        ['label'=>'Total Paid',        'value'=>$amounts['total_paid'],      'color'=>'#166534','sub'=>'Status: Paid'],
        ['label'=>'Pending Payment',   'value'=>$amounts['total_pending'],   'color'=>'#6b21a8','sub'=>'Submitted / Review / Processing'],
        ['label'=>'Rejected Amount',   'value'=>$amounts['total_rejected'],  'color'=>'#991b1b','sub'=>'Status: Rejected'],
    ];
    @endphp
    @foreach($amtCards as $a)
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body py-3 px-4">
                <div class="text-muted" style="font-size:.74rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin-bottom:6px;">
                    {{ $a['label'] }}
                </div>
                <div style="font-size:1.45rem;font-weight:900;font-family:'Courier New',monospace;color:{{ $a['color'] }};line-height:1.1;">
                    RM {{ number_format($a['value'], 2) }}
                </div>
                <div class="text-muted" style="font-size:.74rem;margin-top:5px;">{{ $a['sub'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Invoice Table ────────────────────────────────────────────────── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between px-4 py-3">
        <div style="font-size:.9rem;font-weight:700;color:#1A1A2E;">
            <i class="bi bi-table me-1 text-muted"></i>All Invoices
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted" style="font-size:.78rem;">{{ $invoices->count() }} records</span>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>Print
            </button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Vendor</th>
                    <th>DO / PO Reference</th>
                    <th>Invoice Date</th>
                    <th class="text-end">Subtotal (RM)</th>
                    <th class="text-end">Tax (RM)</th>
                    <th class="text-end">Discount (RM)</th>
                    <th class="text-end">Total (RM)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                @php
                $statusBadge = match($inv->status) {
                    'paid'               => 'badge-paid',
                    'rejected'           => 'badge-rejected',
                    'draft'              => 'badge-draft',
                    'submitted'          => 'badge-submitted',
                    'finance_review'     => 'badge-review',
                    'payment_processing' => 'badge-processing',
                    'overdue'            => 'badge-overdue',
                    default              => 'badge-draft',
                };
                @endphp
                <tr>
                    <td style="font-family:'Courier New',monospace;font-weight:700;font-size:.82rem;color:#003087;">
                        {{ $inv->invoice_number }}
                    </td>
                    <td style="font-size:.84rem;">
                        {{ $inv->supplier?->supplier_name ?? '—' }}
                        @if($inv->supplier?->vendor_number)
                            <br><span class="text-muted" style="font-size:.74rem;">{{ $inv->supplier->vendor_number }}</span>
                        @endif
                    </td>
                    <td style="font-size:.82rem;">
                        @if($inv->deliveryOrder)
                            {{ $inv->deliveryOrder->do_number }}
                            @if($inv->deliveryOrder->po_number)
                                <br><span class="text-muted" style="font-size:.74rem;">{{ $inv->deliveryOrder->po_number }}</span>
                            @endif
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td style="font-size:.83rem;">{{ $inv->issue_date ? \Carbon\Carbon::parse($inv->issue_date)->format('d M Y') : '—' }}</td>
                    <td class="text-end" style="font-family:'Courier New',monospace;font-size:.83rem;">{{ number_format($inv->subtotal ?? 0, 2) }}</td>
                    <td class="text-end" style="font-family:'Courier New',monospace;font-size:.83rem;">{{ number_format($inv->tax ?? 0, 2) }}</td>
                    <td class="text-end" style="font-family:'Courier New',monospace;font-size:.83rem;color:{{ ($inv->discount ?? 0) > 0 ? '#16a34a' : '#9ca3af' }};">
                        {{ number_format($inv->discount ?? 0, 2) }}
                    </td>
                    <td class="text-end" style="font-family:'Courier New',monospace;font-size:.84rem;font-weight:700;color:#003087;">
                        {{ number_format($inv->total ?? 0, 2) }}
                    </td>
                    <td><span class="status-badge {{ $statusBadge }}">{{ ucwords(str_replace('_',' ',$inv->status)) }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted py-4">No invoices found.</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:#f8f9fa;">
                    <td colspan="5" class="fw-bold text-end" style="font-size:.83rem;color:#374151;">TOTALS</td>
                    <td class="text-end fw-bold" style="font-family:'Courier New',monospace;font-size:.83rem;">{{ number_format($invoices->sum('subtotal'), 2) }}</td>
                    <td class="text-end fw-bold" style="font-family:'Courier New',monospace;font-size:.83rem;">{{ number_format($invoices->sum('tax'), 2) }}</td>
                    <td class="text-end fw-bold" style="font-family:'Courier New',monospace;font-size:.83rem;color:#dc2626;">{{ number_format($invoices->sum('penalty'), 2) }}</td>
                    <td class="text-end fw-bold" style="font-family:'Courier New',monospace;font-size:.84rem;color:#003087;">{{ number_format($invoices->sum('total'), 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<style>
.sum-stat-card { display:flex;flex-direction:column;align-items:center;text-align:center;padding:16px 12px;border:1.5px solid;border-radius:10px;height:100%; }
.sum-stat-icon { font-size:1.5rem;margin-bottom:6px; }
.sum-stat-count { font-size:2rem;font-weight:900;line-height:1; }
.sum-stat-label { font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#6b7280;margin-top:4px; }

.status-badge { display:inline-block;padding:3px 10px;border-radius:20px;font-size:.73rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em; }
.badge-paid       { background:#dcfce7;color:#166534; }
.badge-rejected   { background:#fef2f2;color:#991b1b; }
.badge-draft      { background:#fef9c3;color:#854d0e; }
.badge-submitted  { background:#dbeafe;color:#1e40af; }
.badge-review     { background:#e0f2fe;color:#0369a1; }
.badge-processing { background:#f3e8ff;color:#6b21a8; }
.badge-overdue    { background:#fef2f2;color:#991b1b; }

@media print {
    .mgmt-sidebar, .sidebar-toggle-btn, .btn, .readonly-notice { display:none !important; }
    .mgmt-main { margin-left:0 !important; }
    .card { border:1px solid #e5e7eb !important; box-shadow:none !important; }
    @page { size:A4 landscape; margin:10mm; }
}
</style>

@endsection

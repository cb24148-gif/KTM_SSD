@extends('module4.management.layout')
@section('title', 'Invoice Aging Report')
@section('page-title', 'Invoice Aging Report')

@section('content')

<div class="readonly-notice">
    <i class="bi bi-eye me-1"></i>
    <strong>View Only</strong> — This report is read-only. Management cannot approve, reject, or modify invoices.
</div>

{{-- ── Summary Aging Buckets ──────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    @php
    $bucketDefs = [
        ['key'=>'current', 'label'=>'Current',        'icon'=>'bi-check-circle-fill',   'color'=>'#16a34a','bg'=>'#f0fdf4','border'=>'#86efac'],
        ['key'=>'1_30',    'label'=>'1–30 Days',      'icon'=>'bi-exclamation-circle',  'color'=>'#d97706','bg'=>'#fffbeb','border'=>'#fde68a'],
        ['key'=>'31_60',   'label'=>'31–60 Days',     'icon'=>'bi-exclamation-triangle','color'=>'#ea580c','bg'=>'#fff7ed','border'=>'#fed7aa'],
        ['key'=>'61_90',   'label'=>'61–90 Days',     'icon'=>'bi-x-circle',            'color'=>'#dc2626','bg'=>'#fef2f2','border'=>'#fecaca'],
        ['key'=>'over_90', 'label'=>'>90 Days',       'icon'=>'bi-fire',                'color'=>'#7c3aed','bg'=>'#f5f3ff','border'=>'#c4b5fd'],
    ];
    @endphp
    @foreach($bucketDefs as $b)
    <div class="col-sm-6 col-lg-auto flex-lg-fill">
        <div class="aging-bucket-card" style="border-color:{{ $b['border'] }};background:{{ $b['bg'] }};">
            <div class="aging-bucket-icon" style="color:{{ $b['color'] }};"><i class="bi {{ $b['icon'] }}"></i></div>
            <div>
                <div class="aging-bucket-label">{{ $b['label'] }}</div>
                <div class="aging-bucket-amt" style="color:{{ $b['color'] }};">RM {{ number_format($totals[$b['key']], 2) }}</div>
                <div class="aging-bucket-count">{{ $buckets[$b['key']]->count() }} invoice{{ $buckets[$b['key']]->count() !== 1 ? 's' : '' }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Total Outstanding ────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3 py-3 px-4">
        <div>
            <div class="text-muted" style="font-size:.82rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Total Outstanding</div>
            <div style="font-size:1.75rem;font-weight:900;color:#003087;font-family:'Courier New',monospace;line-height:1.1;">
                RM {{ number_format($totals['outstanding'], 2) }}
            </div>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>Print
            </button>
        </div>
    </div>
</div>

{{-- ── Full Aging Table ─────────────────────────────────────────────── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between px-4 py-3">
        <div style="font-size:.9rem;font-weight:700;color:#1A1A2E;">
            <i class="bi bi-table me-1 text-muted"></i>Invoice Aging Detail
        </div>
        <div class="text-muted" style="font-size:.78rem;">{{ $rows->count() }} total invoices</div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Vendor</th>
                    <th>Customer / DO</th>
                    <th>Invoice Date</th>
                    <th>Due Date</th>
                    <th class="text-end">Total (RM)</th>
                    <th class="text-end">Outstanding (RM)</th>
                    <th class="text-center">Aging Days</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                @php
                    $inv     = $row['invoice'];
                    $bucket  = $row['bucket'];
                    $bdColour = match($bucket) {
                        '1_30'    => '#d97706',
                        '31_60'   => '#ea580c',
                        '61_90'   => '#dc2626',
                        'over_90' => '#7c3aed',
                        default   => '#16a34a',
                    };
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
                    <td style="font-size:.84rem;">
                        {{ $inv->deliveryOrder?->do_number ?? '—' }}
                        @if($inv->deliveryOrder?->po_number)
                            <br><span class="text-muted" style="font-size:.74rem;">PO: {{ $inv->deliveryOrder->po_number }}</span>
                        @endif
                    </td>
                    <td style="font-size:.83rem;">{{ $inv->issue_date ? \Carbon\Carbon::parse($inv->issue_date)->format('d M Y') : '—' }}</td>
                    <td style="font-size:.83rem;">{{ $row['due_date']->format('d M Y') }}</td>
                    <td class="text-end" style="font-family:'Courier New',monospace;font-size:.84rem;font-weight:600;">
                        {{ number_format($inv->total ?? 0, 2) }}
                    </td>
                    <td class="text-end" style="font-family:'Courier New',monospace;font-size:.84rem;font-weight:600;color:#003087;">
                        {{ number_format($row['outstanding'], 2) }}
                    </td>
                    <td class="text-center">
                        @if($inv->status === 'paid')
                            <span style="color:#16a34a;font-size:.8rem;font-weight:700;">Paid</span>
                        @elseif($row['aging_days'] <= 0)
                            <span style="color:#16a34a;font-size:.8rem;font-weight:700;">Current</span>
                        @else
                            <span style="color:{{ $bdColour }};font-size:.83rem;font-weight:700;">{{ $row['aging_days'] }} days</span>
                        @endif
                    </td>
                    <td><span class="status-badge {{ $statusBadge }}">{{ ucwords(str_replace('_',' ',$inv->status)) }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">No invoices found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
.aging-bucket-card { display:flex;align-items:center;gap:14px;padding:14px 18px;border:1.5px solid;border-radius:10px;height:100%; }
.aging-bucket-icon { font-size:1.6rem;flex-shrink:0; }
.aging-bucket-label { font-size:.74rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#6b7280; }
.aging-bucket-amt { font-size:1.1rem;font-weight:900;font-family:'Courier New',monospace;line-height:1.1; }
.aging-bucket-count { font-size:.74rem;color:#9ca3af;margin-top:2px; }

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

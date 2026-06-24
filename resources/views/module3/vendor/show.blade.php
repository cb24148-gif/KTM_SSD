@extends('layouts.app')
@section('title', '{{ $invoice->invoice_number }} — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'invoice.show'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-file-text"></i> {{ $invoice->invoice_number }}</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.invoice.index') }}">Invoices</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>{{ $invoice->invoice_number }}</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            @if(session('success'))
                <div class="flash flash-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
            @endif

            {{-- Status banner --}}
            @php
                $sc = [
                    'draft'              => ['bg'=>'#fafafa',  'border'=>'#e5e7eb','accent'=>'#6b7280','text'=>'#374151','icon'=>'bi-pencil-square',    'label'=>'Draft',                'desc'=>'This invoice has been saved as a draft. Edit and submit it when ready.'],
                    'submitted'          => ['bg'=>'#f0f9ff',  'border'=>'#bae6fd','accent'=>'#0ea5e9','text'=>'#0369a1','icon'=>'bi-send-fill',         'label'=>'Submitted to Finance', 'desc'=>'Your invoice has been submitted and is awaiting Finance team review.'],
                    'finance_review'     => ['bg'=>'#fffbeb',  'border'=>'#fde68a','accent'=>'#f59e0b','text'=>'#92400e','icon'=>'bi-hourglass-split',   'label'=>'Under Finance Review', 'desc'=>'The KTM Finance team is reviewing your invoice.'],
                    'payment_processing' => ['bg'=>'#f5f3ff',  'border'=>'#ddd6fe','accent'=>'#7c3aed','text'=>'#5b21b6','icon'=>'bi-arrow-repeat',      'label'=>'Payment Processing',   'desc'=>'Your invoice has been approved and payment is being processed.'],
                    'approved'           => ['bg'=>'#eff6ff',  'border'=>'#bfdbfe','accent'=>'#003087','text'=>'#1e40af','icon'=>'bi-check-circle-fill', 'label'=>'Approved',             'desc'=>'Your invoice has been approved. Payment will be scheduled per the payment terms.'],
                    'paid'               => ['bg'=>'#f0fdf4',  'border'=>'#bbf7d0','accent'=>'#059669','text'=>'#166534','icon'=>'bi-cash-coin',         'label'=>'Payment Issued',       'desc'=>'Payment has been processed and issued. This invoice is complete.'],
                    'completed'          => ['bg'=>'#f0fdf4',  'border'=>'#bbf7d0','accent'=>'#059669','text'=>'#166534','icon'=>'bi-cash-coin',         'label'=>'Payment Issued',       'desc'=>'Payment has been processed and issued. This invoice is complete.'],
                    'rejected'           => ['bg'=>'#fef2f2',  'border'=>'#fecaca','accent'=>'#dc2626','text'=>'#991b1b','icon'=>'bi-x-circle-fill',     'label'=>'Rejected',             'desc'=>'This invoice was rejected by Finance. Please see the reason below.'],
                    'cancelled'          => ['bg'=>'#fef2f2',  'border'=>'#fecaca','accent'=>'#dc2626','text'=>'#991b1b','icon'=>'bi-x-circle-fill',     'label'=>'Cancelled',            'desc'=>'This invoice has been cancelled.'],
                ][$invoice->status] ?? ['bg'=>'#fafafa','border'=>'#e5e7eb','accent'=>'#6b7280','text'=>'#374151','icon'=>'bi-circle','label'=>ucwords(str_replace('_',' ',$invoice->status)),'desc'=>''];
            @endphp

            <div class="status-banner" style="background:{{ $sc['bg'] }};border-color:{{ $sc['border'] }};border-left-color:{{ $sc['accent'] }};">
                <i class="bi {{ $sc['icon'] }}" style="color:{{ $sc['accent'] }};font-size:22px;flex-shrink:0;"></i>
                <div>
                    <strong style="color:{{ $sc['text'] }};font-size:14.5px;">{{ $sc['label'] }}</strong>
                    <p style="color:{{ $sc['text'] }};opacity:0.8;font-size:13px;margin:3px 0 0;">{{ $sc['desc'] }}</p>
                    @if($invoice->reason)
                        <p style="color:{{ $sc['text'] }};font-size:12.5px;margin:6px 0 0;"><strong>Reason:</strong> {{ $invoice->reason }}</p>
                    @endif
                </div>
            </div>

            <div class="detail-layout">

                {{-- Left column --}}
                <div class="detail-main">

                    {{-- Invoice details card --}}
                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-file-earmark-text"></i> Invoice Information
                        </div>
                        <div class="detail-grid">
                            <div class="dg-field">
                                <label>Invoice Number</label>
                                <div class="dg-value mono">{{ $invoice->invoice_number }}</div>
                            </div>
                            @if($invoice->do_id)
                                <div class="dg-field">
                                    <label>Linked Delivery Order</label>
                                    <div class="dg-value mono">
                                        {{ $invoice->deliveryOrder?->do_number ?? 'DO #'.$invoice->do_id }}
                                    </div>
                                </div>
                            @endif
                            <div class="dg-field">
                                <label>Invoice Date</label>
                                <div class="dg-value">{{ \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') }}</div>
                            </div>
                            <div class="dg-field">
                                <label>Payment Terms</label>
                                <div class="dg-value">30 DAYS</div>
                            </div>
                            <div class="dg-field">
                                <label>Submitted By</label>
                                <div class="dg-value">{{ $invoice->created_id }}</div>
                            </div>
                            <div class="dg-field">
                                <label>Assigned Staff</label>
                                <div class="dg-value">{{ $invoice->staff_id === 'PENDING' ? '— Awaiting assignment' : $invoice->staff_id }}</div>
                            </div>
                            @if($invoice->description)
                                <div class="dg-field full-span">
                                    <label>Description</label>
                                    <div class="dg-value">{{ $invoice->description }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Amount breakdown card --}}
                    <div class="detail-card">
                        <div class="detail-card-header">
                            <i class="bi bi-calculator"></i> Amount Breakdown
                        </div>
                        <div class="amount-breakdown">
                            <div class="ab-row">
                                <span>Subtotal</span>
                                <span>RM {{ number_format($invoice->subtotal, 2) }}</span>
                            </div>
                            <div class="ab-row">
                                <span>Tax / SST (6%)</span>
                                <span>RM {{ number_format($invoice->tax, 2) }}</span>
                            </div>
                            @if($invoice->discount > 0)
                                <div class="ab-row discount-row">
                                    <span>Discount / Credit Note</span>
                                    <span>− RM {{ number_format($invoice->discount, 2) }}</span>
                                </div>
                            @endif
                            <div class="ab-divider"></div>
                            <div class="ab-row ab-total">
                                <span>Total</span>
                                <span>RM {{ number_format($invoice->total, 2) }}</span>
                            </div>

                            {{-- Payment status indicator --}}
                            @php
                                $pStatus = $invoice->status;
                            @endphp
                            <div class="payment-status-box
                                @if(in_array($pStatus, ['paid','completed'])) pbox-paid
                                @elseif(in_array($pStatus, ['approved','payment_processing'])) pbox-approved
                                @elseif(in_array($pStatus, ['cancelled','rejected'])) pbox-cancelled
                                @else pbox-pending @endif">
                                @if(in_array($pStatus, ['paid','completed']))
                                    <i class="bi bi-check-circle-fill"></i>
                                    <div><strong>Payment Issued</strong><small>Amount paid: RM {{ number_format($invoice->total, 2) }}</small></div>
                                @elseif($pStatus === 'payment_processing')
                                    <i class="bi bi-arrow-repeat"></i>
                                    <div><strong>Payment Being Processed</strong><small>Approved — payment is in progress per 30 DAYS</small></div>
                                @elseif($pStatus === 'approved')
                                    <i class="bi bi-clock-fill"></i>
                                    <div><strong>Awaiting Payment Processing</strong><small>Approved — payment being scheduled per 30 DAYS</small></div>
                                @elseif($pStatus === 'finance_review')
                                    <i class="bi bi-hourglass-split"></i>
                                    <div><strong>Under Finance Review</strong><small>Finance team is verifying this invoice</small></div>
                                @elseif(in_array($pStatus, ['cancelled','rejected']))
                                    <i class="bi bi-x-circle-fill"></i>
                                    <div><strong>{{ $pStatus === 'rejected' ? 'Invoice Rejected' : 'Invoice Cancelled' }}</strong><small>This invoice will not be paid</small></div>
                                @elseif($pStatus === 'draft')
                                    <i class="bi bi-pencil-square"></i>
                                    <div><strong>Draft — Not Submitted</strong><small>Submit this invoice to begin the review process</small></div>
                                @else
                                    <i class="bi bi-send"></i>
                                    <div><strong>Submitted — Awaiting Finance Review</strong><small>Payment will be scheduled after Finance approval</small></div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Right column --}}
                <div class="detail-aside">

                    {{-- Status timeline --}}
                    <div class="aside-card">
                        <div class="aside-header"><i class="bi bi-clock-history"></i> Invoice Timeline</div>
                        <div class="aside-body">
                            @php
                                $steps = [
                                    ['key'=>'submitted',          'icon'=>'bi-send',           'label'=>'Submitted'],
                                    ['key'=>'finance_review',     'icon'=>'bi-hourglass-split', 'label'=>'Finance Review'],
                                    ['key'=>'payment_processing', 'icon'=>'bi-arrow-repeat',   'label'=>'Payment Processing'],
                                    ['key'=>'paid',               'icon'=>'bi-cash-coin',      'label'=>'Payment Issued'],
                                ];
                                $order  = [
                                    'draft'              => -1,
                                    'submitted'          => 0,
                                    'finance_review'     => 1,
                                    'payment_processing' => 2,
                                    'approved'           => 2,
                                    'paid'               => 3,
                                    'completed'          => 3,
                                    'rejected'           => -2,
                                    'cancelled'          => -2,
                                ];
                                $curIdx = $order[$invoice->status] ?? 0;
                                $isNegative = $curIdx < 0;
                            @endphp

                            @if($invoice->status === 'draft')
                                <div class="tl-step tl-future">
                                    <div class="tl-dot"><i class="bi bi-pencil-square"></i></div>
                                    <div class="tl-info"><div class="tl-title" style="color:#6b7280;">Saved as Draft</div><div class="tl-sub">Submit to begin review</div></div>
                                </div>
                            @elseif(in_array($invoice->status, ['rejected','cancelled']))
                                <div class="tl-step tl-cancelled">
                                    <div class="tl-dot"><i class="bi bi-x-circle-fill"></i></div>
                                    <div class="tl-info"><div class="tl-title">{{ $invoice->status === 'rejected' ? 'Rejected' : 'Cancelled' }}</div></div>
                                </div>
                            @else
                                <div class="tl">
                                    @foreach($steps as $i => $step)
                                        @php
                                            $isDone    = $i < $curIdx;
                                            $isCurrent = $i === $curIdx;
                                        @endphp
                                        <div class="tl-step {{ $isDone ? 'tl-done' : ($isCurrent ? 'tl-current' : 'tl-future') }}">
                                            <div class="tl-dot">
                                                @if($isDone)<i class="bi bi-check-lg"></i>
                                                @elseif($isCurrent)<i class="bi {{ $step['icon'] }}"></i>
                                                @else<i class="bi bi-circle"></i>@endif
                                            </div>
                                            <div class="tl-info">
                                                <div class="tl-title">{{ $step['label'] }}</div>
                                            </div>
                                        </div>
                                        @if(!$loop->last)<div class="tl-connector"></div>@endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Vendor --}}
                    @if($vendor)
                        <div class="aside-card">
                            <div class="aside-header"><i class="bi bi-building"></i> Vendor</div>
                            <div class="aside-body">
                                <div class="aside-row"><span>Company</span><strong>{{ $vendor->supplier_name }}</strong></div>
                                <div class="aside-row"><span>Vendor No.</span><strong class="mono">{{ $vendor->vendor_number }}</strong></div>
                            </div>
                        </div>
                    @endif

                    {{-- Invoice Actions --}}
                    <div class="inv-action-group">

                        @if($invoice->status === 'draft')
                            <form method="POST"
                                  action="{{ route('vendor.invoice.submit-draft', $invoice->invoice_id) }}">
                                @csrf
                                <button type="submit" class="btn-back btn-submit-draft"
                                        onclick="return confirm('Submit this invoice to Finance for review?')">
                                    <i class="bi bi-send-fill"></i> Submit Invoice
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('invoice.pdf.preview', $invoice->invoice_id) }}"
                           class="btn-back btn-preview">
                            <i class="bi bi-eye"></i> Preview Invoice
                        </a>
                        <a href="{{ route('vendor.invoice.pdf', $invoice->invoice_id) }}"
                           class="btn-back btn-pdf">
                            <i class="bi bi-file-earmark-pdf"></i> Download PDF
                        </a>
                    </div>

                    <a href="{{ route('vendor.invoice.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i> Back to Invoices
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
.flash { display:flex;align-items:center;gap:10px;padding:13px 18px;border-radius:9px;margin-bottom:20px;font-size:13.5px;font-weight:600; }
.flash-success { background:#dcfce7;color:#166534;border:1px solid #bbf7d0; }

.status-banner { display:flex;align-items:flex-start;gap:14px;border:1px solid;border-left:4px solid;border-radius:10px;padding:16px 20px;margin-bottom:24px; }

.detail-layout { display:grid;grid-template-columns:1fr 280px;gap:20px;align-items:flex-start; }
.detail-card,.aside-card { background:#fff;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 2px 8px rgba(0,0,0,0.05);overflow:hidden;margin-bottom:16px; }
.detail-card-header,.aside-header { display:flex;align-items:center;gap:8px;padding:14px 20px;border-bottom:1px solid #f3f4f6;font-size:13.5px;font-weight:700;color:#1A1A1A;background:#fafafa; }
.detail-card-header i,.aside-header i { color:#003087;font-size:16px; }

.detail-grid { padding:20px 22px;display:grid;grid-template-columns:1fr 1fr;gap:18px 24px; }
.dg-field { display:flex;flex-direction:column;gap:4px; }
.dg-field.full-span { grid-column:1/-1; }
.dg-field label { font-size:11px;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:0.6px; }
.dg-value { font-size:14px;color:#1A1A1A;font-weight:500; }
.dg-value.mono { font-family:'Courier New',monospace;font-weight:700;color:#003087; }

/* Amount breakdown */
.amount-breakdown { padding:20px 22px; }
.ab-row { display:flex;justify-content:space-between;align-items:center;padding:10px 0;font-size:14px;color:#374151;border-bottom:1px solid #f9fafb; }
.ab-row:last-of-type { border-bottom:none; }
.discount-row { color:#059669; }
.discount-row span:last-child { font-family:'Courier New',monospace; }
.penalty-row { color:#dc2626; }
.penalty-row span:last-child { font-family:'Courier New',monospace; }
.ab-row span:last-child { font-family:'Courier New',monospace; }
.ab-divider { height:2px;background:#e5e7eb;margin:4px 0 10px; }
.ab-total { font-size:18px;font-weight:900;color:#003087; }
.ab-total span:last-child { font-size:18px; }

.payment-status-box { display:flex;align-items:flex-start;gap:12px;border-radius:10px;padding:14px 16px;margin-top:16px;border:1px solid; }
.payment-status-box i { font-size:20px;flex-shrink:0;margin-top:2px; }
.payment-status-box strong { display:block;font-size:13.5px;font-weight:700; }
.payment-status-box small { display:block;font-size:12px;margin-top:2px;opacity:0.8; }
.pbox-paid     { background:#f0fdf4;border-color:#bbf7d0;color:#166534; }
.pbox-approved { background:#eff6ff;border-color:#bfdbfe;color:#1e40af; }
.pbox-pending  { background:#fffbeb;border-color:#fde68a;color:#92400e; }
.pbox-cancelled{ background:#fef2f2;border-color:#fecaca;color:#991b1b; }

/* Timeline */
.tl { display:flex;flex-direction:column; }
.tl-step { display:flex;align-items:flex-start;gap:10px; }
.tl-dot { width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0; }
.tl-done     .tl-dot { background:#003087;color:#FFD100; }
.tl-current  .tl-dot { background:#FFD100;color:#1A1A1A; }
.tl-future   .tl-dot { background:#f3f4f6;color:#d1d5db;border:2px dashed #e5e7eb; }
.tl-cancelled .tl-dot { background:#fee2e2;color:#dc2626; }
.tl-info { flex:1;padding-top:4px; }
.tl-title { font-size:13px;font-weight:700;color:#1A1A1A; }
.tl-future .tl-title { color:#9ca3af; }
.tl-sub { font-size:11px;color:#9ca3af;margin-top:2px; }
.tl-connector { width:2px;height:20px;background:#e5e7eb;margin-left:14px; }

.aside-body { padding:14px 16px; }
.aside-row { display:flex;justify-content:space-between;align-items:center;padding:7px 0;border-bottom:1px solid #f3f4f6;font-size:12.5px; }
.aside-row:last-child { border-bottom:none; }
.aside-row span { color:#6b7280; }
.aside-row strong { color:#1A1A1A;font-weight:600;text-align:right;max-width:60%; }
.aside-row strong.mono { font-family:'Courier New',monospace; }

.btn-back { display:flex;align-items:center;gap:7px;padding:10px 18px;border-radius:8px;background:#f3f4f6;color:#374151;border:1px solid #e5e7eb;text-decoration:none;font-size:13.5px;font-weight:700;transition:all 0.18s; }
.btn-back:hover { background:#e5e7eb; }

.inv-action-group { display:flex;flex-direction:column;gap:8px;margin-bottom:10px; }
.btn-submit-draft { background:#003087;color:#fff;border-color:#003087;justify-content:center;width:100%;cursor:pointer; }
.btn-submit-draft:hover { background:#FFD100;color:#1A1A1A;border-color:#FFD100; }
.inv-action-group form { display:contents; }
.btn-edit-draft { background:#fef9c3;color:#854d0e;border-color:#fde047;justify-content:center; }
.btn-edit-draft:hover { background:#fef08a; }
.btn-preview { background:#eff6ff;color:#1e40af;border-color:#bfdbfe;justify-content:center; }
.btn-preview:hover { background:#dbeafe; }
.btn-pdf { background:#003087;color:#FFD100;border-color:#003087;justify-content:center; }
.btn-pdf:hover { background:#002470;color:#FFD100; }
</style>
@endsection

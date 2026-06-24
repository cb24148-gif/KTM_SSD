@extends('layouts.app')
@section('title', '{{ isset($invoice) ? "Edit Draft " . $invoice->invoice_number : "Create Invoice" }} — KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'invoice.create'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-receipt-cutoff"></i> {{ isset($invoice) ? 'Edit Draft Invoice' : 'Create Invoice' }}</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.invoice.index') }}">Invoices</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    @if(!isset($invoice))
                    <a href="{{ route('vendor.invoice.new') }}">Select DO</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    @endif
                    <span>{{ isset($invoice) ? 'Edit Draft' : 'Enter Details' }}</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            @if(session('error'))
            <div class="ci-flash ci-flash-error">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="ci-flash ci-flash-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
            </div>
            @endif

            {{-- ════════════════════════════════════════════════════════
                 SECTION 1 — Select Approved Delivery Order
                 ════════════════════════════════════════════════════════ --}}
            <div class="ci-do-banner">
                <div class="ci-do-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="ci-do-info">
                    <div class="ci-do-label"><i class="bi bi-truck"></i> Approved Delivery Order Selected</div>
                    <div class="ci-do-meta">
                        <span class="ci-do-num">{{ $do->do_number }}</span>
                        @if($do->po_number)
                        <span class="ci-do-sep">·</span>
                        <span class="ci-do-sub">PO: <strong>{{ $do->po_number }}</strong></span>
                        @endif
                        <span class="ci-do-sep">·</span>
                        <span class="ci-do-sub">
                            <i class="bi bi-calendar3" style="font-size:11px;"></i>
                            {{ $do->created_date?->format('d M Y') ?? $do->created_at?->format('d M Y') ?? '—' }}
                        </span>
                    </div>
                </div>
                @if(!isset($invoice))
                <a href="{{ route('vendor.invoice.new') }}" class="ci-do-change">
                    <i class="bi bi-arrow-repeat"></i> Change DO
                </a>
                @endif
            </div>

            <form action="{{ isset($invoice) ? route('vendor.invoice.update', $invoice->invoice_id) : route('vendor.invoice.store') }}"
                  method="POST" enctype="multipart/form-data" id="invoiceForm">
                @csrf
                @if(!isset($invoice))
                <input type="hidden" name="do_id" value="{{ $do->do_id }}">
                @endif

                <div class="ci-layout">

                    {{-- ════════════════════════════════════════════════
                         MAIN COLUMN
                         ════════════════════════════════════════════════ --}}
                    <div class="ci-main">

                        {{-- ── SECTION 3: Delivery Order Information ────────── --}}
                        <div class="ci-section-card">
                            <div class="ci-section-header">
                                <i class="bi bi-truck"></i> Delivery Order Information
                                <span class="ci-badge-readonly">Read-Only</span>
                            </div>
                            <div class="ci-info-grid">
                                <div class="ci-info-field">
                                    <label>DO Number</label>
                                    <div class="ci-info-val mono">{{ $do->do_number }}</div>
                                </div>
                                <div class="ci-info-field">
                                    <label>PO Reference</label>
                                    <div class="ci-info-val mono">{{ $do->po_number ?? '—' }}</div>
                                </div>
                                <div class="ci-info-field">
                                    <label>DO Status</label>
                                    <div class="ci-info-val">
                                        <span class="ci-status-pill ci-status-approved">
                                            <i class="bi bi-check-circle-fill"></i> Approved
                                        </span>
                                    </div>
                                </div>
                                <div class="ci-info-field">
                                    <label>Submitted On</label>
                                    <div class="ci-info-val">
                                        {{ $do->created_date?->format('d M Y') ?? $do->created_at?->format('d M Y') ?? '—' }}
                                    </div>
                                </div>
                                <div class="ci-info-field">
                                    <label>Supplier</label>
                                    <div class="ci-info-val">{{ $vendor->supplier_name }}</div>
                                </div>
                                <div class="ci-info-field">
                                    <label>Created By</label>
                                    <div class="ci-info-val">{{ $do->created_by ?? session('username') }}</div>
                                </div>
                                @if($do->do_link)
                                <div class="ci-info-field ci-info-field-full">
                                    <label>Delivery Order Document</label>
                                    <div class="ci-info-val">
                                        <a href="{{ asset('storage/' . $do->do_link) }}" target="_blank" class="ci-doc-link">
                                            <i class="bi bi-file-earmark-arrow-up"></i> View DO Document
                                        </a>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- ── SECTION 4: Proof of Delivery ─────────────────── --}}
                        <div class="ci-section-card">
                            <div class="ci-section-header">
                                <i class="bi bi-patch-check"></i> Proof of Delivery
                                <span class="ci-badge-readonly">Read-Only</span>
                            </div>
                            <div class="ci-pod-body">
                                @if($do->proof_link)
                                    <div class="ci-pod-row">
                                        <div class="ci-pod-icon">
                                            <i class="bi bi-file-earmark-check-fill"></i>
                                        </div>
                                        <div class="ci-pod-info">
                                            <div class="ci-pod-title">Proof of Delivery Document</div>
                                            <div class="ci-pod-sub">Delivery confirmation attached to DO {{ $do->do_number }}</div>
                                        </div>
                                        <a href="{{ asset('storage/' . $do->proof_link) }}"
                                           target="_blank" class="ci-pod-btn">
                                            <i class="bi bi-eye"></i> View Proof of Delivery
                                        </a>
                                    </div>
                                @else
                                    <div class="ci-pod-empty">
                                        <i class="bi bi-file-earmark-x"></i>
                                        <span>No Proof of Delivery was attached to this Delivery Order.</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- ── SECTION 5: Invoice Header / Invoice Details ───── --}}
                        <div class="ci-section-card">
                            <div class="ci-section-header">
                                <i class="bi bi-receipt"></i> Invoice Details
                            </div>
                            <div class="ci-form-grid">

                                {{-- Invoice Number — system generated or existing --}}
                                <div class="ci-field">
                                    <label class="ci-label">Invoice Number</label>
                                    <div class="ci-static-val">
                                        @if(isset($invoice))
                                            <span class="ci-static-text mono">{{ $invoice->invoice_number }}</span>
                                        @else
                                            <span class="ci-static-text"><i class="bi bi-magic"></i> Auto-generated on submit</span>
                                        @endif
                                    </div>
                                    <div class="ci-hint">{{ isset($invoice) ? 'System-assigned invoice number' : 'Assigned automatically by the system' }}</div>
                                </div>

                                {{-- Issue Date — existing or today --}}
                                <div class="ci-field">
                                    <label class="ci-label">Issue Date</label>
                                    <div class="ci-static-val">
                                        @if(isset($invoice))
                                            <span class="ci-static-text">{{ $invoice->issue_date ? \Carbon\Carbon::parse($invoice->issue_date)->format('d M Y') : date('d M Y') }}</span>
                                        @else
                                            <span class="ci-static-text">{{ date('d M Y') }}</span>
                                        @endif
                                    </div>
                                    <div class="ci-hint">{{ isset($invoice) ? 'Original invoice issue date' : 'Set to today automatically on submit' }}</div>
                                </div>

                                {{-- Supplier Name (read-only) --}}
                                <div class="ci-field">
                                    <label class="ci-label">Supplier Name</label>
                                    <input type="text" class="ci-input ci-input-readonly"
                                           value="{{ $vendor->supplier_name }}" readonly>
                                    <div class="ci-hint">Read-only — from supplier registry</div>
                                </div>

                                {{-- Customer Information (dropdown) --}}
                                <div class="ci-field">
                                    <label class="ci-label">Customer / Billed To</label>
                                    <select class="ci-input" name="customer_information">
                                        <option value="KTM eDOIS" selected>KTM eDOIS — Keretapi Tanah Melayu Berhad</option>
                                    </select>
                                    <div class="ci-hint">Invoice is billed to KTM eDOIS only.</div>
                                </div>

                                {{-- Billing Address (read-only) --}}
                                <div class="ci-field ci-field-span2">
                                    <label class="ci-label">Billing Address</label>
                                    <textarea class="ci-input ci-input-readonly" rows="2" readonly>{{ $vendor->billing_address ?? 'N/A' }}</textarea>
                                    <div class="ci-hint">Read-only — from supplier registry</div>
                                </div>

                                {{-- DO Reference --}}
                                <div class="ci-field">
                                    <label class="ci-label">Delivery Order No.</label>
                                    <input type="text" class="ci-input ci-input-readonly mono"
                                           value="{{ $do->do_number }}" readonly>
                                </div>

                                {{-- PO Reference --}}
                                <div class="ci-field">
                                    <label class="ci-label">PO Number / Reference</label>
                                    <input type="text" class="ci-input ci-input-readonly mono"
                                           value="{{ $do->po_number ?? 'N/A' }}" readonly>
                                </div>

                                {{-- Description --}}
                                <div class="ci-field ci-field-span2">
                                    <label class="ci-label">Description / Scope of Services <span class="ci-req">*</span></label>
                                    <textarea name="description" rows="4"
                                              class="ci-input @error('description') ci-input-err @enderror"
                                              placeholder="Describe the goods or services delivered, including reference to the Delivery Order…">{{ old('description', $invoice->description ?? '') }}</textarea>
                                    @error('description')<div class="ci-err">{{ $message }}</div>@enderror
                                </div>

                            </div>
                        </div>

                        {{-- ── SECTION 6: Invoice Items ──────────────────────── --}}
                        @php
                            $__po          = $do->po_number ? \App\Models\Module2\PurchaseOrder::where('po_number', $do->po_number)->first() : null;
                            $__items       = ($__po && $__po->getItemsArray()) ? $__po->getItemsArray() : [];
                            $__savedPrices = isset($invoice) ? $invoice->getUnitPrices() : [];
                        @endphp
                        <div class="ci-section-card">
                            <div class="ci-section-header">
                                <i class="bi bi-list-ul"></i> Invoice Items
                                <span class="ci-badge-readonly">From Delivery Order</span>
                            </div>
                            @if(!empty($__items))
                            <div style="overflow-x:auto;">
                                <table class="ci-items-table">
                                    <thead>
                                        <tr>
                                            <th class="ci-it-no">#</th>
                                            <th class="ci-it-desc">Description</th>
                                            <th class="ci-it-qty">Qty</th>
                                            <th class="ci-it-price">Unit Price (RM) <span class="ci-req">*</span></th>
                                            <th class="ci-it-amount">Amount (RM)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ciItemsBody">
                                        @foreach($__items as $idx => $item)
                                        <tr class="ci-item-row" data-qty="{{ (int)($item['quantity'] ?? 1) }}">
                                            <td class="ci-it-no">{{ $item['item_no'] ?? ($idx + 1) }}</td>
                                            <td class="ci-it-desc">{{ $item['description'] ?? '' }}</td>
                                            <td class="ci-it-qty">{{ (int)($item['quantity'] ?? 1) }}</td>
                                            <td class="ci-it-price">
                                                <input type="number" name="unit_prices[]"
                                                       class="ci-input ci-item-price"
                                                       step="0.01" min="0"
                                                       value="{{ old('unit_prices.' . $idx, isset($__savedPrices[$idx]) ? number_format((float)$__savedPrices[$idx], 2, '.', '') : '0.00') }}"
                                                       placeholder="0.00" oninput="calcItems()">
                                            </td>
                                            <td class="ci-it-amount">
                                                <span class="ci-item-amount">0.00</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="ci-items-msg">
                                <i class="bi bi-info-circle"></i>
                                <div>
                                    <strong>No items linked to this Delivery Order.</strong>
                                    <p>The subtotal below will reflect RM 0.00. Enter a Description to proceed.</p>
                                </div>
                            </div>
                            @endif
                        </div>

                        {{-- ── SECTION 7: Invoice Calculation ───────────────── --}}
                        <div class="ci-section-card">
                            <div class="ci-section-header">
                                <i class="bi bi-calculator"></i> Invoice Calculation (RM)
                            </div>
                            <div class="ci-calc-body">

                                {{-- Row 1: Subtotal + Tax (auto) --}}
                                <div class="ci-calc-row">
                                    <div class="ci-field">
                                        <label class="ci-label">Subtotal (RM)</label>
                                        <input type="text" id="subtotalDisplay"
                                               class="ci-input ci-input-readonly mono"
                                               value="{{ old('subtotal', isset($invoice) ? number_format((float)$invoice->subtotal, 2, '.', '') : '0.00') }}" readonly>
                                        <input type="hidden" name="subtotal" id="subtotal"
                                               value="{{ old('subtotal', isset($invoice) ? number_format((float)$invoice->subtotal, 2, '.', '') : '0.00') }}">
                                        <div class="ci-hint"><i class="bi bi-magic"></i> Auto-calculated from items above.</div>
                                    </div>
                                    <div class="ci-field">
                                        <label class="ci-label">
                                            Service Tax (RM)
                                            <span class="ci-tax-rate-badge">{{ $taxRate }}% SST{{ !$taxEnabled ? ' — Disabled' : '' }}</span>
                                        </label>
                                        <input type="number" name="tax" id="tax"
                                               step="0.01" min="0"
                                               value="{{ old('tax', '0.00') }}"
                                               class="ci-input ci-input-readonly @error('tax') ci-input-err @enderror"
                                               readonly>
                                        @error('tax')<div class="ci-err">{{ $message }}</div>@enderror
                                        <div class="ci-hint">
                                            <i class="bi bi-magic"></i>
                                            Auto-calculated from subtotal at {{ $taxRate }}%
                                            @if(!$taxEnabled)(currently disabled by Admin)@endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Row 2: Discount type + value --}}
                                <div class="ci-calc-row ci-calc-row-discount" style="margin-top:14px;">
                                    <div class="ci-field">
                                        <label class="ci-label">Discount Type</label>
                                        <select id="discountType" class="ci-input" onchange="recalc()">
                                            <option value="fixed">Fixed Amount (RM)</option>
                                            <option value="percentage">Percentage (%)</option>
                                        </select>
                                        <div class="ci-hint">Choose percentage or fixed amount discount.</div>
                                    </div>
                                    <div class="ci-field">
                                        <label class="ci-label">Discount Value <span id="discountUnit">(RM)</span></label>
                                        <input type="number" id="discountValue"
                                               step="0.01" min="0"
                                               value="{{ old('discount', '0.00') }}"
                                               class="ci-input"
                                               oninput="recalc()" placeholder="0.00">
                                        <input type="hidden" name="discount" id="discountHidden"
                                               value="{{ old('discount', isset($invoice) ? number_format((float)$invoice->discount, 2, '.', '') : '0.00') }}">
                                        @error('discount')<div class="ci-err">{{ $message }}</div>@enderror
                                        <div class="ci-hint">Computed discount: RM <span id="discountDisplay">0.00</span></div>
                                    </div>
                                </div>

                                <div class="ci-calc-formula" style="margin-top:14px;">
                                    <span class="ci-formula-label">Total = Subtotal + Tax − Discount</span>
                                </div>
                                <div class="ci-total-row">
                                    <span class="ci-total-label">Total Payable</span>
                                    <span class="ci-total-val">RM&nbsp;<span id="totalDisplay">0.00</span></span>
                                </div>
                            </div>
                        </div>

                        {{-- ── SECTION 8: Supporting Document ───────────────── --}}
                        <div class="ci-section-card">
                            <div class="ci-section-header">
                                <i class="bi bi-paperclip"></i> Supporting Document
                            </div>
                            <div class="ci-form-grid">
                                <div class="ci-field ci-field-span2">
                                    <label class="ci-label">Credit Note (optional)</label>
                                    <input type="file" name="credit_note"
                                           class="ci-input @error('credit_note') ci-input-err @enderror"
                                           accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="ci-hint">Accepted formats: PDF, JPG, JPEG, PNG · Maximum size: 5 MB</div>
                                    @error('credit_note')<div class="ci-err">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- ── SECTION 9: Actions ───────────────────────────── --}}
                        <div class="ci-actions-bar">
                            <div class="ci-actions-left">
                                <button type="submit" name="_action" value="draft"
                                        class="ci-btn ci-btn-draft" formnovalidate>
                                    <i class="bi bi-floppy"></i> Save as Draft
                                </button>
                                <button type="submit" name="_action" value="preview"
                                        class="ci-btn ci-btn-preview" formnovalidate>
                                    <i class="bi bi-file-earmark-pdf"></i> Preview PDF
                                </button>
                                <button type="submit" name="_action" value="submit"
                                        class="ci-btn ci-btn-submit" id="submitBtn">
                                    <i class="bi bi-send-fill"></i> Submit Invoice
                                </button>
                            </div>
                            <a href="{{ route('vendor.invoice.index') }}" class="ci-btn ci-btn-cancel">
                                <i class="bi bi-x-lg"></i> Cancel
                            </a>
                        </div>

                    </div>{{-- /ci-main --}}

                </div>{{-- /ci-layout --}}

            </form>

        </div>
    </div>
</div>

<script>
var CI_TAX_RATE          = @json($taxRate);
var CI_TAX_ENABLED       = @json($taxEnabled);
var CI_EDIT_MODE         = @json(isset($invoice));
var CI_ORIGINAL_SUBTOTAL = @json(isset($invoice) ? (float)$invoice->subtotal : 0.0);

function calcItems() {
    var rows = document.querySelectorAll('.ci-item-row');
    var subtotal = 0;
    rows.forEach(function(row) {
        var qty   = parseFloat(row.getAttribute('data-qty')) || 0;
        var input = row.querySelector('.ci-item-price');
        var price = parseFloat(input ? input.value : 0) || 0;
        var amount = Math.round(qty * price * 100) / 100;
        var span = row.querySelector('.ci-item-amount');
        if (span) span.textContent = amount.toFixed(2);
        subtotal += amount;
    });
    subtotal = Math.round(subtotal * 100) / 100;
    // In edit mode: if vendor hasn't entered any unit prices, preserve the saved subtotal
    if (CI_EDIT_MODE && subtotal === 0 && CI_ORIGINAL_SUBTOTAL > 0) {
        subtotal = CI_ORIGINAL_SUBTOTAL;
    }
    var disp = document.getElementById('subtotalDisplay');
    if (disp) disp.value = subtotal.toFixed(2);
    document.getElementById('subtotal').value = subtotal.toFixed(2);
    recalc();
}

function recalc() {
    var s = parseFloat(document.getElementById('subtotal').value) || 0;

    // Auto-calculate tax
    var taxInput = document.getElementById('tax');
    var t = 0;
    if (CI_TAX_ENABLED) {
        t = Math.round(s * CI_TAX_RATE / 100 * 100) / 100;
    }
    taxInput.value = t.toFixed(2);

    // Compute discount
    var discountType  = document.getElementById('discountType').value;
    var discountVal   = parseFloat(document.getElementById('discountValue').value) || 0;
    var d = 0;
    if (discountType === 'percentage') {
        d = Math.round(s * discountVal / 100 * 100) / 100;
        document.getElementById('discountUnit').textContent = '(%)';
    } else {
        d = discountVal;
        document.getElementById('discountUnit').textContent = '(RM)';
    }
    // Cap discount to subtotal + tax
    var maxDiscount = Math.round((s + t) * 100) / 100;
    if (d > maxDiscount) d = maxDiscount;
    d = Math.round(d * 100) / 100;

    document.getElementById('discountHidden').value   = d.toFixed(2);
    document.getElementById('discountDisplay').textContent = d.toFixed(2);

    var total = Math.round((s + t - d) * 100) / 100;
    if (total < 0) total = 0;
    document.getElementById('totalDisplay').textContent = total.toFixed(2);
}

document.addEventListener('DOMContentLoaded', function () {
    var oldDiscount = @json((float) old('discount', isset($invoice) ? $invoice->discount : 0));
    document.getElementById('discountValue').value = oldDiscount.toFixed(2);
    calcItems();
});

// Disable submit button on form submit (prevent double-submit)
document.getElementById('invoiceForm').addEventListener('submit', function(e) {
    calcItems(); // ensure subtotal, tax, discount are up-to-date before submit
    var btn = document.getElementById('submitBtn');
    if (btn && document.activeElement === btn) {
        setTimeout(function(){ btn.disabled = true; }, 10);
    }
});
</script>

<style>
/* ── Flash / Alerts ─────────────────────────────────────────────── */
.ci-flash { display:flex;align-items:flex-start;gap:10px;padding:14px 16px;border-radius:10px;margin-bottom:18px;font-size:13.5px;font-weight:600; }
.ci-flash-error { background:#fef2f2;border:1px solid #fecaca;color:#991b1b; }

/* ── Section 1: DO Banner ───────────────────────────────────────── */
.ci-do-banner {
    display:flex;align-items:center;gap:14px;
    background:#f0fdf4;border:1.5px solid #86efac;border-radius:12px;
    padding:16px 20px;margin-bottom:20px;
}
.ci-do-icon { font-size:26px;color:#166534;flex-shrink:0; }
.ci-do-info { flex:1;min-width:0; }
.ci-do-label { font-size:12px;color:#15803d;font-weight:700;text-transform:uppercase;letter-spacing:.05em;margin-bottom:4px;display:flex;align-items:center;gap:6px; }
.ci-do-meta { display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:13.5px;color:#374151; }
.ci-do-num { font-family:'Courier New',monospace;font-weight:900;font-size:15px;color:#003087; }
.ci-do-sep { color:#d1d5db; }
.ci-do-sub { font-size:13px;color:#6b7280;display:flex;align-items:center;gap:4px; }
.ci-do-change {
    flex-shrink:0;font-size:13px;font-weight:700;color:#003087;text-decoration:none;
    padding:8px 14px;border:1.5px solid #003087;border-radius:8px;display:inline-flex;align-items:center;gap:6px;
    transition:background .15s,color .15s;
}
.ci-do-change:hover { background:#003087;color:#fff; }

/* ── Main Layout ────────────────────────────────────────────────── */
.ci-layout { display:flex;gap:20px;align-items:flex-start; }
.ci-main { flex:1;min-width:0;display:flex;flex-direction:column;gap:20px; }

/* ── Section Cards ──────────────────────────────────────────────── */
.ci-section-card { background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden; }
.ci-section-header {
    display:flex;align-items:center;gap:8px;
    padding:13px 18px;font-size:13.5px;font-weight:800;color:#1A1A1A;
    background:#fafafa;border-bottom:1px solid #e5e7eb;
}
.ci-badge-readonly {
    margin-left:auto;font-size:10.5px;font-weight:700;color:#6b7280;
    background:#f3f4f6;border:1px solid #e5e7eb;border-radius:20px;
    padding:2px 8px;letter-spacing:.04em;
}

/* ── Read-only Info Grid ────────────────────────────────────────── */
.ci-info-grid { display:grid;grid-template-columns:1fr 1fr;gap:0; }
.ci-info-field { padding:12px 18px;border-bottom:1px solid #f3f4f6; }
.ci-info-field:nth-child(odd) { border-right:1px solid #f3f4f6; }
.ci-info-field-full { grid-column:1 / -1;border-right:none !important; }
.ci-info-field label { display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#9ca3af;margin-bottom:4px; }
.ci-info-val { font-size:13.5px;color:#1A1A1A;font-weight:600; }
.ci-info-val.mono { font-family:'Courier New',monospace; }

/* ── Proof of Delivery ──────────────────────────────────────────── */
.ci-pod-body { padding:16px 18px; }
.ci-pod-row { display:flex;align-items:center;gap:14px; }
.ci-pod-icon { width:44px;height:44px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:22px;color:#059669;flex-shrink:0; }
.ci-pod-info { flex:1;min-width:0; }
.ci-pod-title { font-size:13.5px;font-weight:700;color:#1A1A1A; }
.ci-pod-sub { font-size:12px;color:#6b7280;margin-top:2px; }
.ci-pod-btn { display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:8px;background:#003087;color:#fff;font-size:13px;font-weight:700;text-decoration:none;white-space:nowrap;transition:background .15s; }
.ci-pod-btn:hover { background:#001f6b;color:#FFD100; }
.ci-pod-empty { display:flex;align-items:center;gap:10px;padding:8px 0;font-size:13px;color:#9ca3af; }
.ci-pod-empty i { font-size:20px; }
.ci-doc-link { display:inline-flex;align-items:center;gap:6px;color:#003087;font-weight:700;font-size:13px;text-decoration:none; }
.ci-doc-link:hover { text-decoration:underline; }

/* ── Status Pills ───────────────────────────────────────────────── */
.ci-status-pill { display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700; }
.ci-status-approved { background:#f0fdf4;color:#166534;border:1px solid #bbf7d0; }

/* ── Items Table ────────────────────────────────────────────────── */
.ci-items-table { width:100%;border-collapse:collapse;font-size:13px; }
.ci-items-table th {
    padding:9px 14px;text-align:left;font-size:11px;font-weight:700;
    color:#9ca3af;text-transform:uppercase;letter-spacing:.4px;
    border-bottom:1px solid #f3f4f6;background:#fafafa;white-space:nowrap;
}
.ci-items-table td { padding:10px 14px;border-bottom:1px solid #f9fafb;color:#374151;vertical-align:middle; }
.ci-items-table tr:last-child td { border-bottom:none; }
.ci-it-no     { width:50px;text-align:center; }
.ci-it-qty    { width:70px;text-align:center; }
.ci-it-price  { width:170px; }
.ci-it-amount { width:130px;text-align:right; }
.ci-item-amount { font-family:'Courier New',monospace;font-weight:700;color:#003087;font-size:13.5px; }
.ci-items-table .ci-input { padding:7px 10px;font-size:13px; }

/* ── Items fallback message ─────────────────────────────────────── */
.ci-items-msg { display:flex;align-items:flex-start;gap:12px;padding:16px 18px;font-size:13px;color:#374151; }
.ci-items-msg > i { font-size:18px;color:#003087;flex-shrink:0;margin-top:1px; }
.ci-items-msg strong { font-size:13.5px;font-weight:700;color:#1A1A1A;display:block;margin-bottom:4px; }
.ci-items-msg p { margin:0;color:#6b7280;font-size:12.5px;line-height:1.55; }

/* ── Subtotal readonly mono ─────────────────────────────────────── */
.mono { font-family:'Courier New',monospace;font-weight:700; }

/* ── Static display (non-editable system fields) ───────────────── */
.ci-static-val { display:flex;align-items:center;min-height:40px;padding:9px 12px;border:1.5px solid #e5e7eb;border-radius:8px;background:#f9fafb;box-sizing:border-box; }
.ci-static-text { font-size:13.5px;color:#6b7280;font-weight:600; }
.ci-static-text i { margin-right:5px;color:#9ca3af; }

/* ── Form Grid ──────────────────────────────────────────────────── */
.ci-form-grid { display:grid;grid-template-columns:1fr 1fr;gap:14px 18px;padding:18px; }
@media(max-width:640px) { .ci-form-grid { grid-template-columns:1fr; } }
.ci-field { display:flex;flex-direction:column; }
.ci-field-span2 { grid-column:1 / -1; }
.ci-label { font-size:12.5px;font-weight:700;color:#374151;margin-bottom:5px; }
.ci-req { color:#dc2626; }
.ci-input { width:100%;padding:9px 12px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:13.5px;color:#1A1A1A;background:#fff;box-sizing:border-box;transition:border-color .15s,box-shadow .15s; }
.ci-input:focus { outline:none;border-color:#003087;box-shadow:0 0 0 3px rgba(0,48,135,.12); }
.ci-input-err { border-color:#dc2626; }
.ci-input-readonly { background:#f9fafb;color:#6b7280;cursor:default; }
textarea.ci-input { resize:vertical; }
.ci-err { font-size:11.5px;color:#dc2626;margin-top:4px;font-weight:600; }
.ci-hint { font-size:11px;color:#9ca3af;margin-top:4px; }

/* ── Tax rate badge ─────────────────────────────────────────────── */
.ci-tax-rate-badge {
    display:inline-flex;align-items:center;
    margin-left:6px;padding:1px 7px;border-radius:20px;
    font-size:10px;font-weight:700;
    background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe;
    letter-spacing:.03em;
}

/* ── Calculation Section ────────────────────────────────────────── */
.ci-calc-body { padding:18px; }
.ci-calc-row { display:grid;grid-template-columns:1fr 1fr;gap:14px 18px; }
.ci-calc-row-discount { grid-template-columns:1fr 1fr; }
@media(max-width:640px) { .ci-calc-row, .ci-calc-row-discount { grid-template-columns:1fr; } }
.ci-calc-formula { margin-top:14px;padding:10px 14px;background:#f8faff;border:1px dashed #bfdbfe;border-radius:8px;font-size:12px;color:#1e40af;font-weight:600; }
.ci-formula-label { font-style:italic; }
.ci-total-row { display:flex;align-items:center;justify-content:space-between;border-top:2px solid #e5e7eb;padding-top:14px;margin-top:14px; }
.ci-total-label { font-size:14px;font-weight:800;color:#374151; }
.ci-total-val { font-size:22px;font-weight:900;color:#003087;font-family:'Courier New',monospace; }

/* ── Actions Bar ────────────────────────────────────────────────── */
.ci-actions-bar { display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:18px;background:#fff;border:1px solid #e5e7eb;border-radius:12px; }
.ci-actions-left { display:flex;align-items:center;gap:10px;flex-wrap:wrap; }
.ci-btn { display:inline-flex;align-items:center;gap:7px;padding:11px 22px;border-radius:10px;font-size:13.5px;font-weight:700;border:none;cursor:pointer;text-decoration:none;transition:background .15s,color .15s;white-space:nowrap; }
.ci-btn-draft   { background:#f0fdf4;color:#166534;border:1.5px solid #86efac; }
.ci-btn-draft:hover   { background:#dcfce7;border-color:#4ade80; }
.ci-btn-preview { background:#eff6ff;color:#1e40af;border:1.5px solid #bfdbfe; }
.ci-btn-preview:hover { background:#dbeafe;border-color:#93c5fd; }
.ci-btn-submit  { background:#003087;color:#fff;border:1.5px solid #003087; }
.ci-btn-submit:hover:not(:disabled) { background:#FFD100;color:#1A1A1A;border-color:#FFD100; }
.ci-btn-submit:disabled { opacity:.6;cursor:not-allowed; }
.ci-btn-cancel  { background:#fff;color:#374151;border:1.5px solid #e5e7eb; }
.ci-btn-cancel:hover { background:#f3f4f6; }

</style>
@endsection

@extends('layouts.app')
@section('title', 'Create DO - KTM eDOIS')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endsection

@section('content')
<div class="v-shell">
    @include('module1.vendor.layout', ['active' => 'do.create'])
    <div class="v-main">

        <div class="v-topbar">
            <div class="v-topbar-left">
                <div class="v-topbar-title"><i class="bi bi-file-earmark-plus"></i> Create DO</div>
                <div class="v-topbar-breadcrumb">
                    <a href="{{ route('vendor.dashboard') }}">Home</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <a href="{{ route('vendor.do.index') }}">DO List</a>
                    <i class="bi bi-chevron-right" style="font-size:9px"></i>
                    <span>Create DO</span>
                </div>
            </div>
        </div>

        <div class="v-content">

            {{-- Page Header Bar --}}
            <div class="page-header-bar">
                <div>
                    <h5 class="phb-title"><i class="bi bi-file-earmark-plus"></i> New Delivery Order</h5>
                    <p class="phb-sub">Select an approved PO, fill in delivery details, then save as draft or submit directly.</p>
                </div>
                <a href="{{ route('vendor.do.index') }}" class="btn-ghost-act">
                    <i class="bi bi-arrow-left"></i> Back to DO List
                </a>
            </div>

            {{-- Error flash --}}
            @if ($errors->any())
            <div class="flash flash-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('vendor.do.store') }}" enctype="multipart/form-data" id="createDoForm">
                @csrf

                {{-- ── Top two-column layout ── --}}
                <div class="do-top-grid">

                    {{-- LEFT: Step 1 - Select Approved PO --}}
                    <div class="po-select-panel">
                        <div class="panel-header">
                            <span class="step-badge">Step 1</span>
                            <span class="panel-title">Select Approved PO</span>
                        </div>
                        <div class="panel-body">
                            <label class="field-label">Purchase Order Number <span class="req">*</span></label>
                            <select id="poSelect" class="field-input" onchange="onPoSelected(this)">
                                <option value="">-- Select a PO Number --</option>
                                @forelse($approvedPos as $po)
                                <option value="{{ $po->po_number }}"
                                        data-ktm="{{ $po->ktm_project_ref ?? '' }}"
                                        data-items="{{ json_encode($po->getItemsArray()) }}"
                                        {{ old('po_number') === $po->po_number ? 'selected' : '' }}>
                                    {{ $po->po_number }}@if($po->ktm_project_ref) &middot; {{ $po->ktm_project_ref }}@endif
                                </option>
                                @empty
                                <option value="" disabled>No approved POs available</option>
                                @endforelse
                            </select>
                            <div class="field-hint">Only your approved purchase orders are shown.</div>

                            {{-- Selected PO summary card --}}
                            <div id="poInfoCard" class="po-info-card" style="display:none;">
                                <div class="po-info-row">
                                    <span class="poi-label"><i class="bi bi-receipt"></i> PO Number</span>
                                    <span class="poi-val font-mono" id="poInfoNumber">-</span>
                                </div>
                                <div class="po-info-row">
                                    <span class="poi-label"><i class="bi bi-tag"></i> KTM Ref</span>
                                    <span class="poi-val" id="poInfoRef">-</span>
                                </div>
                                <div class="po-info-row">
                                    <span class="poi-label"><i class="bi bi-list-ul"></i> Items</span>
                                    <span class="poi-val" id="poInfoItems">-</span>
                                </div>
                            </div>

                            @if($approvedPos->isEmpty())
                            <div class="no-pos-note">
                                <i class="bi bi-exclamation-circle"></i>
                                No approved POs assigned to your account. Contact your KTMB administrator.
                            </div>
                            @endif
                        </div>
                    </div>

                    {{-- RIGHT: A - Delivery Order Details --}}
                    <div class="detail-card" style="margin-bottom:0;">
                        <div class="detail-card-header">
                            <i class="bi bi-file-earmark-text"></i> Delivery Order Details
                        </div>
                        <div style="padding:22px 24px;">

                            <div class="form-row-2 mb-3">
                                <div>
                                    <label class="field-label">DO Number</label>
                                    <input type="text" name="do_number" id="doNumberDisplay"
                                           class="field-input field-readonly"
                                           value="{{ old('do_number', $suggested ?? '') }}"
                                           readonly
                                           title="Auto-generated by the system on save">
                                    <div class="field-hint">Auto Generated on save</div>
                                    @error('do_number')
                                        <div class="field-msg-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div>
                                    <label class="field-label">PO Number</label>
                                    <input type="text" name="po_number" id="poNumberInput"
                                           class="field-input field-readonly"
                                           value="{{ old('po_number') }}"
                                           readonly
                                           placeholder="-- Select a PO from the left panel --">
                                    @error('po_number')
                                        <div class="field-msg-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row-2 mb-3">
                                <div>
                                    <label class="field-label">KTM Project Reference</label>
                                    <input type="text" id="ktmRefInput"
                                           class="field-input field-readonly"
                                           readonly
                                           placeholder="Auto-filled from selected PO">
                                </div>
                                <div>
                                    <label class="field-label">Customer Name / Receiving Company <span class="req">*</span></label>
                                    <select name="receiving_company" class="field-input">
                                        <option value="">-- Select receiving company --</option>
                                        <option value="KTM eDOIS" {{ old('receiving_company', 'KTM eDOIS') === 'KTM eDOIS' ? 'selected' : '' }}>
                                            KTM eDOIS
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row-2 mb-3">
                                <div>
                                    <label class="field-label">Expected Delivery Date</label>
                                    <input type="date" name="delivery_date"
                                           class="field-input"
                                           value="{{ old('delivery_date') }}">
                                    <div class="field-hint">Optional</div>
                                </div>
                                <div>
                                    <label class="field-label">Supplier Name</label>
                                    <input type="text" class="field-input field-readonly" readonly
                                           value="{{ $vendor?->supplier_name ?? session('username') }}">
                                    <div class="field-hint">{{ $vendor?->vendor_number ?? '' }}</div>
                                </div>
                            </div>

                            <div>
                                <label class="field-label">Remarks</label>
                                <textarea name="remarks" class="field-input" rows="3"
                                          maxlength="2000"
                                          placeholder="Optional remarks or additional notes...">{{ old('remarks') }}</textarea>
                                <div class="field-hint">Optional - max 2000 characters</div>
                            </div>

                        </div>
                    </div>

                </div>{{-- end do-top-grid --}}

                {{-- ── B - Delivery Items ── --}}
                <div class="detail-card">
                    <div class="detail-card-header" style="justify-content:space-between;">
                        <span style="display:flex;align-items:center;gap:8px;">
                            <i class="bi bi-list-ul"></i> Delivery Items
                        </span>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="items-table" id="itemsTable">
                            <thead>
                                <tr>
                                    <th style="width:90px;padding-left:16px;">ITEM NO.</th>
                                    <th>DESCRIPTION <span class="req">*</span></th>
                                    <th style="width:110px;">QTY <span class="req">*</span></th>
                                    <th style="width:56px;"></th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <tr class="item-row">
                                    <td class="item-no-cell"><span class="item-no-badge">1001</span></td>
                                    <td><input type="text" name="items[0][description]" class="field-input item-field field-readonly" placeholder="Item description..." readonly></td>
                                    <td><input type="number" name="items[0][quantity]" class="field-input item-field" value="1" min="1"></td>
                                    <td style="text-align:center;"><button type="button" class="btn-del-row" onclick="removeRow(this)" disabled><i class="bi bi-trash"></i></button></td>
                                </tr>
                                <tr class="item-row">
                                    <td class="item-no-cell"><span class="item-no-badge">1002</span></td>
                                    <td><input type="text" name="items[1][description]" class="field-input item-field field-readonly" placeholder="Item description..." readonly></td>
                                    <td><input type="number" name="items[1][quantity]" class="field-input item-field" value="1" min="1"></td>
                                    <td style="text-align:center;"><button type="button" class="btn-del-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                                </tr>
                                <tr class="item-row">
                                    <td class="item-no-cell"><span class="item-no-badge">1003</span></td>
                                    <td><input type="text" name="items[2][description]" class="field-input item-field field-readonly" placeholder="Item description..." readonly></td>
                                    <td><input type="number" name="items[2][quantity]" class="field-input item-field" value="1" min="1"></td>
                                    <td style="text-align:center;"><button type="button" class="btn-del-row" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ── C - Upload Documents ── --}}
                <div class="detail-card">
                    <div class="detail-card-header">
                        <i class="bi bi-cloud-upload"></i> Upload Documents
                    </div>
                    <div style="padding:22px 24px;">
                        <div class="form-row-2">
                            <div>
                                <label class="field-label">Delivery Order Document <span class="req">*</span></label>
                                <input type="file" name="do_document" id="doDocInput"
                                       class="field-input {{ $errors->has('do_document') ? 'field-error' : '' }}"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       required
                                       onchange="showFileName(this,'doDocNameDisplay')">
                                @error('do_document')
                                    <div class="field-msg-error">{{ $message }}</div>
                                @enderror
                                <div id="doDocNameDisplay" class="file-name-display" style="display:none;"></div>
                                <div class="field-hint">PDF, JPG, JPEG or PNG &mdash; max 10 MB. Required before submission.</div>
                            </div>
                            <div>
                                <label class="field-label">Proof of Delivery <span class="req">*</span></label>
                                <input type="file" name="proof_of_delivery" id="proofInput"
                                       class="field-input {{ $errors->has('proof_of_delivery') ? 'field-error' : '' }}"
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       required
                                       onchange="showFileName(this,'proofNameDisplay')">
                                @error('proof_of_delivery')
                                    <div class="field-msg-error">{{ $message }}</div>
                                @enderror
                                <div id="proofNameDisplay" class="file-name-display" style="display:none;"></div>
                                <div class="field-hint">PDF, JPG, JPEG or PNG &mdash; max 10 MB. Required before submission.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── Action Bar ── --}}
                <div class="actions-bar">
                    <button type="submit" name="action" value="submit" class="btn-primary-act" id="submitBtn">
                        <i class="bi bi-send-fill"></i> Submit Delivery Order
                    </button>
                    <button type="submit" name="action" value="draft" class="btn-ghost-act btn-draft" id="draftBtn">
                        <i class="bi bi-floppy"></i> Save as Draft
                    </button>
                    <a href="{{ route('vendor.do.index') }}" class="btn-ghost-act">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                    <div style="margin-left:auto;">
                        <button type="button" class="btn-ghost-act"
                                disabled title="Print is available after the DO is created"
                                style="opacity:.5;cursor:not-allowed;">
                            <i class="bi bi-printer"></i> Print the DO after creation
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<style>
/* ── Page header ── */
.page-header-bar{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px 24px;margin-bottom:20px;box-shadow:0 2px 6px rgba(0,0,0,.04);}
.phb-title{font-size:15px;font-weight:800;color:#1A1A1A;margin:0;display:flex;align-items:center;gap:8px;}
.phb-title i{color:#003087;}
.phb-sub{font-size:12.5px;color:#9ca3af;margin:4px 0 0;}
/* ── Flash ── */
.flash{display:flex;align-items:flex-start;gap:12px;padding:14px 18px;border-radius:10px;margin-bottom:18px;font-size:13.5px;}
.flash-error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;}
.flash-error i{font-size:17px;margin-top:2px;flex-shrink:0;}
/* ── Top grid ── */
.do-top-grid{display:grid;grid-template-columns:290px 1fr;gap:20px;margin-bottom:20px;align-items:start;}
@media(max-width:860px){.do-top-grid{grid-template-columns:1fr;}}
/* ── PO select panel ── */
.po-select-panel{background:#fff;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 2px 8px rgba(0,0,0,.05);overflow:hidden;}
.panel-header{display:flex;align-items:center;gap:8px;padding:14px 20px;border-bottom:1px solid #f3f4f6;background:#fafafa;}
.panel-title{font-size:13.5px;font-weight:700;color:#1A1A1A;}
.panel-body{padding:18px 20px;}
.po-info-card{margin-top:14px;background:#f0f4ff;border:1px solid #c7d2fe;border-radius:8px;padding:12px 14px;}
.po-info-row{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:7px;}
.po-info-row:last-of-type{margin-bottom:0;}
.poi-label{font-size:11.5px;color:#6b7280;font-weight:600;white-space:nowrap;display:flex;align-items:center;gap:4px;}
.poi-val{font-size:12.5px;color:#003087;font-weight:700;text-align:right;word-break:break-word;}
.no-pos-note{margin-top:14px;background:#fef9c3;border:1px solid #fde047;border-radius:8px;padding:10px 13px;font-size:12px;color:#713f12;display:flex;align-items:flex-start;gap:6px;}
/* ── Detail card ── */
.detail-card{background:#fff;border-radius:12px;border:1px solid #e5e7eb;box-shadow:0 2px 8px rgba(0,0,0,.05);overflow:hidden;margin-bottom:20px;}
.detail-card-header{display:flex;align-items:center;gap:8px;padding:14px 20px;border-bottom:1px solid #f3f4f6;font-size:13.5px;font-weight:700;color:#1A1A1A;background:#fafafa;}
.detail-card-header i{color:#003087;font-size:15px;}
/* ── Badges ── */
.step-badge{display:inline-flex;align-items:center;justify-content:center;padding:2px 10px;background:#003087;color:#FFD100;border-radius:20px;font-size:11px;font-weight:800;letter-spacing:.04em;white-space:nowrap;}
.sec-badge{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;background:#003087;color:#FFD100;border-radius:6px;font-size:11.5px;font-weight:900;flex-shrink:0;}
/* ── Form fields ── */
.form-row-2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
@media(max-width:640px){.form-row-2{grid-template-columns:1fr;}}
.mb-3{margin-bottom:16px;}
.field-label{display:block;font-size:12.5px;font-weight:700;color:#374151;margin-bottom:6px;}
.req{color:#dc2626;}
.field-input{width:100%;padding:9px 13px;border:1.5px solid #d1d5db;border-radius:8px;font-size:13.5px;color:#1A1A1A;background:#fff;outline:none;transition:border .15s;box-sizing:border-box;font-family:inherit;}
.field-input:focus{border-color:#003087;}
.field-readonly{background:#f9fafb !important;cursor:default;color:#6b7280;}
.field-error{border-color:#dc2626 !important;}
.field-msg-error{font-size:12px;color:#dc2626;margin-top:4px;}
.field-hint{font-size:11.5px;color:#9ca3af;margin-top:4px;}
.font-mono{font-family:monospace;}
.file-name-display{display:flex;align-items:center;gap:6px;margin-top:7px;padding:6px 12px;background:#f0f4ff;border:1px solid #c7d2fe;border-radius:7px;font-size:12.5px;color:#003087;font-weight:600;}
/* ── Items table ── */
.items-table{width:100%;border-collapse:collapse;}
.items-table th{padding:10px 12px;font-size:11.5px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.04em;background:#fafafa;border-bottom:1px solid #e5e7eb;}
.items-table td{padding:8px 10px;border-bottom:1px solid #f3f4f6;vertical-align:middle;}
.item-no-cell{padding-left:16px !important;}
.item-no-badge{font-family:monospace;font-size:12.5px;font-weight:700;color:#003087;}
.item-field{padding:7px 10px !important;font-size:13px !important;}
.btn-del-row{background:transparent;border:1px solid #fecaca;color:#dc2626;border-radius:6px;padding:5px 9px;cursor:pointer;transition:background .15s;font-size:13px;line-height:1;}
.btn-del-row:hover:not([disabled]){background:#fef2f2;}
.btn-del-row[disabled]{opacity:.35;cursor:not-allowed;}
.btn-sm-add{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:7px;background:#f0f4ff;color:#003087;font-size:12.5px;font-weight:700;border:1px solid #c7d2fe;cursor:pointer;transition:background .15s;}
.btn-sm-add:hover{background:#e0e7ff;}
.items-footer{padding:10px 16px;border-top:1px solid #f3f4f6;background:#fafafa;display:flex;align-items:center;}
/* ── Action bar ── */
.actions-bar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:16px 20px;box-shadow:0 2px 6px rgba(0,0,0,.04);}
.btn-primary-act{display:inline-flex;align-items:center;gap:7px;padding:10px 22px;border-radius:8px;background:#003087;color:#FFD100;font-size:13.5px;font-weight:800;border:none;cursor:pointer;transition:background .15s;}
.btn-primary-act:hover{background:#002060;color:#FFD100;}
.btn-ghost-act{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:8px;background:#f3f4f6;color:#374151;font-size:13.5px;font-weight:700;border:1px solid #e5e7eb;text-decoration:none;transition:background .15s;cursor:pointer;}
.btn-ghost-act:hover:not([disabled]){background:#e5e7eb;}
.btn-draft{border-color:#d1d5db;color:#4b5563;}
</style>

<script>
// ── PO selection ─────────────────────────────────────────────────────────
function onPoSelected(sel) {
    var opt    = sel.options[sel.selectedIndex];
    var poNum  = sel.value;
    var ktmRef = opt.dataset.ktm || '';
    var items  = [];
    try { items = JSON.parse(opt.dataset.items || '[]'); } catch(e) {}

    document.getElementById('poNumberInput').value = poNum;
    document.getElementById('ktmRefInput').value   = ktmRef || (poNum ? 'N/A' : '');

    var card = document.getElementById('poInfoCard');
    if (poNum) {
        document.getElementById('poInfoNumber').textContent = poNum;
        document.getElementById('poInfoRef').textContent    = ktmRef || 'N/A';
        document.getElementById('poInfoItems').textContent  = items.length ? items.length + ' item(s)' : 'No items';
        card.style.display = 'block';
        if (items.length) { autoFillItems(items); }
    } else {
        card.style.display = 'none';
        document.getElementById('poNumberInput').value = '';
        document.getElementById('ktmRefInput').value   = '';
    }
}

// Restore pre-selected PO on page load (after validation error)
(function() {
    var poSel = document.getElementById('poSelect');
    if (poSel && poSel.value) { onPoSelected(poSel); }
})();

// ── Items table ──────────────────────────────────────────────────────────
var rowIdx = 3;

function autoFillItems(items) {
    var body = document.getElementById('itemsBody');
    body.innerHTML = '';
    rowIdx = 0;
    items.forEach(function(item, i) {
        appendRow(item.item_no || (1001 + i), item.description || '', item.quantity || 1);
    });
    refreshDelBtns();
}

function addItemRow() {
    var rows   = document.querySelectorAll('#itemsBody .item-row');
    var lastNo = rows.length > 0
        ? parseInt(rows[rows.length - 1].querySelector('.item-no-badge').textContent) + 1
        : 1001;
    appendRow(lastNo, '', 1);
    refreshDelBtns();
    var body   = document.getElementById('itemsBody');
    var newRow = body.lastElementChild;
    if (newRow) { newRow.querySelector('input[type="number"]').focus(); }
}

function appendRow(itemNo, desc, qty) {
    var body = document.getElementById('itemsBody');
    var idx  = rowIdx++;
    var tr   = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML =
        '<td class="item-no-cell"><span class="item-no-badge">' + itemNo + '</span></td>' +
        '<td><input type="text" name="items[' + idx + '][description]" class="field-input item-field field-readonly"' +
            ' value="' + escHtml(desc) + '" placeholder="Item description..." readonly></td>' +
        '<td><input type="number" name="items[' + idx + '][quantity]" class="field-input item-field"' +
            ' value="' + qty + '" min="1"></td>' +
        '<td style="text-align:center;"><button type="button" class="btn-del-row"' +
            ' onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>';
    body.appendChild(tr);
}

function removeRow(btn) {
    if (document.querySelectorAll('#itemsBody .item-row').length <= 1) { return; }
    btn.closest('tr').remove();
    reindexRows();
    refreshDelBtns();
}

function reindexRows() {
    document.querySelectorAll('#itemsBody .item-row').forEach(function(tr, i) {
        tr.querySelectorAll('input').forEach(function(inp) {
            inp.name = inp.name.replace(/items\[\d+\]/, 'items[' + i + ']');
        });
    });
    rowIdx = document.querySelectorAll('#itemsBody .item-row').length;
}

function refreshDelBtns() {
    var rows = document.querySelectorAll('#itemsBody .item-row');
    rows.forEach(function(tr) {
        var btn = tr.querySelector('.btn-del-row');
        if (btn) { btn.disabled = true; }
    });
}

function escHtml(s) {
    return String(s)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// ── File name display ────────────────────────────────────────────────────
function showFileName(input, displayId) {
    var el = document.getElementById(displayId);
    if (!el) { return; }
    if (input.files && input.files[0]) {
        el.style.display = 'flex';
        el.innerHTML = '<i class="bi bi-paperclip"></i> ' +
            input.files[0].name.replace(/</g, '&lt;').replace(/>/g, '&gt;');
    } else {
        el.style.display = 'none';
    }
}

// ── Draft: lift required from both upload fields; restore on submit ──────
document.getElementById('draftBtn').addEventListener('click', function() {
    document.getElementById('proofInput').removeAttribute('required');
    document.getElementById('doDocInput').removeAttribute('required');
});
document.getElementById('submitBtn').addEventListener('click', function() {
    document.getElementById('proofInput').setAttribute('required', 'required');
    document.getElementById('doDocInput').setAttribute('required', 'required');
});
// ── Submit / draft guard ─────────────────────────────────────────────────
document.getElementById('createDoForm').addEventListener('submit', function(e) {
    var poVal    = document.getElementById('poNumberInput').value.trim();
    var isDraft  = (document.activeElement && document.activeElement.id === 'draftBtn');

    if (!poVal) {
        e.preventDefault();
        alert('Please select a Purchase Order from the left panel before continuing.');
        document.getElementById('poSelect').focus();
        return;
    }

    // Enforce both uploads required on submit (not draft)
    if (!isDraft) {
        var doDocInput = document.getElementById('doDocInput');
        if (!doDocInput.files || !doDocInput.files.length) {
            e.preventDefault();
            doDocInput.classList.add('field-error');
            doDocInput.scrollIntoView({behavior:'smooth', block:'center'});
            return;
        }
        var proofInput = document.getElementById('proofInput');
        if (!proofInput.files || !proofInput.files.length) {
            e.preventDefault();
            proofInput.classList.add('field-error');
            proofInput.scrollIntoView({behavior:'smooth', block:'center'});
            return;
        }
    }

    // Disable the clicked button to prevent double-submit
    if (document.activeElement && document.activeElement.name === 'action') {
        document.activeElement.disabled  = true;
        document.activeElement.style.opacity = '0.65';
    }
});
</script>
@endsection

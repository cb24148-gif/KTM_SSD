@extends('shared.admin.layout')

@section('title', 'Edit - ' . $po->po_number)
@section('page-title', 'Edit Purchase Order')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.purchase-orders.index') }}" class="text-decoration-none">Purchase Orders</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('admin.purchase-orders.show', $po->po_id) }}" class="text-decoration-none">{{ $po->po_number }}</a>
</li>
<li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')

@if($errors->any())
<div class="alert alert-danger mb-4">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Please fix the following errors:</strong>
    <ul class="mb-0 mt-1 ps-3">
        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.purchase-orders.update', $po->po_id) }}" method="POST"
      enctype="multipart/form-data" id="poEditForm">
@csrf
@method('PUT')

{{-- ── Section 1: Purchase Order Details ─────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <span><i class="bi bi-file-earmark-text me-2"></i>Purchase Order Details</span>
        <a href="{{ route('admin.purchase-orders.show', $po->po_id) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label">PO Number</label>
                <input type="text" class="form-control bg-light"
                       value="{{ $po->po_number }}" readonly
                       title="PO Number cannot be changed after creation">
                <div class="form-text"><i class="bi bi-lock me-1"></i>Auto-generated - cannot be changed.</div>
            </div>
            <div class="col-sm-6">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="approved" {{ old('status', $po->status) === 'approved' ? 'selected' : '' }}>
                        Approved (vendor can use)
                    </option>
                    <option value="draft" {{ old('status', $po->status) === 'draft' ? 'selected' : '' }}>
                        Draft (hidden from vendor)
                    </option>
                    <option value="cancelled" {{ old('status', $po->status) === 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-4">
                <label class="form-label">PO Date <span class="text-danger">*</span></label>
                <input type="date" name="issued_date"
                       class="form-control @error('issued_date') is-invalid @enderror"
                       value="{{ old('issued_date', $po->issued_date?->format('Y-m-d')) }}" required>
                @error('issued_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-8">
                <label class="form-label">KTM Project Reference <span class="text-danger">*</span></label>
                <input type="text" name="ktm_project_ref"
                       class="form-control @error('ktm_project_ref') is-invalid @enderror"
                       value="{{ old('ktm_project_ref', $po->ktm_project_ref) }}" required>
                @error('ktm_project_ref')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6">
                <label class="form-label">Expiry Date</label>
                <input type="date" name="expiry_date"
                       class="form-control @error('expiry_date') is-invalid @enderror"
                       value="{{ old('expiry_date', $po->expiry_date?->format('Y-m-d')) }}">
                @error('expiry_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Description / Scope of Work</label>
                <textarea name="description" rows="2"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $po->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- ── Section 2: Supplier & Financial ─────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header py-3">
        <i class="bi bi-shop me-2"></i>Supplier &amp; Financial
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-lg-8">
                <label class="form-label">Assign to Vendor / Supplier <span class="text-danger">*</span></label>
                <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                    <option value="">- Select Vendor / Supplier -</option>
                    @foreach($vendors as $v)
                    <option value="{{ $v->supplier_id }}"
                            {{ old('supplier_id', $po->supplier_id) == $v->supplier_id ? 'selected' : '' }}>
                        {{ $v->supplier_name }} &middot; {{ $v->vendor_number }}
                    </option>
                    @endforeach
                </select>
                @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-4">
                <label class="form-label">Contract Amount (RM)</label>
                <input type="number" name="amount" step="0.01" min="0"
                       class="form-control @error('amount') is-invalid @enderror"
                       value="{{ old('amount', $po->amount) }}">
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- ── Section 3: Items ──────────────────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <span><i class="bi bi-list-ul me-2"></i>Items</span>
        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addItemRow()">
            <i class="bi bi-plus-lg me-1"></i>Add Item
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0" id="itemsTable">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="width:120px;font-size:.75rem;">Item No. <span class="text-danger">*</span></th>
                        <th style="font-size:.75rem;">Description <span class="text-danger">*</span></th>
                        <th style="width:120px;font-size:.75rem;">Quantity <span class="text-danger">*</span></th>
                        <th style="width:56px;"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    @php
                        $editItems = old('items') ?? $po->getItemsArray();
                    @endphp
                    @foreach($editItems as $i => $row)
                    <tr class="item-row">
                        <td class="align-middle ps-2">
                            <input type="text" name="items[{{ $i }}][item_no]"
                                   class="form-control form-control-sm font-monospace @error('items.'.$i.'.item_no') is-invalid @enderror"
                                   value="{{ is_array($row) ? ($row['item_no'] ?? '100'.($i+1)) : '100'.($i+1) }}"
                                   placeholder="1001" required>
                            @error('items.'.$i.'.item_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </td>
                        <td class="align-middle">
                            <input type="text" name="items[{{ $i }}][description]"
                                   class="form-control form-control-sm @error('items.'.$i.'.description') is-invalid @enderror"
                                   value="{{ is_array($row) ? ($row['description'] ?? '') : '' }}"
                                   placeholder="Item description..." required>
                            @error('items.'.$i.'.description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </td>
                        <td class="align-middle">
                            <input type="number" name="items[{{ $i }}][quantity]"
                                   class="form-control form-control-sm @error('items.'.$i.'.quantity') is-invalid @enderror"
                                   value="{{ is_array($row) ? ($row['quantity'] ?? 1) : 1 }}"
                                   min="1" required>
                            @error('items.'.$i.'.quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </td>
                        <td class="align-middle text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="removeRow(this)" title="Remove"
                                    {{ count((array)$editItems) <= 1 ? 'disabled' : '' }}>
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer py-2 px-3" style="background:#f8f9fa;">
        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addItemRow()">
            <i class="bi bi-plus-lg me-1"></i>Add Item
        </button>
        <span class="text-muted ms-3" style="font-size:.78rem;">At least one item is required.</span>
    </div>
</div>

{{-- ── Section 4: Document & Notes ─────────────────────────────────── --}}
<div class="card mb-4">
    <div class="card-header py-3">
        <i class="bi bi-sticky me-2"></i>Notes &amp; Document
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Internal Notes</label>
                <textarea name="notes" rows="2"
                          class="form-control @error('notes') is-invalid @enderror"
                          placeholder="Optional internal notes...">{{ old('notes', $po->notes) }}</textarea>
                @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Attach Document (optional)</label>
                @if($po->document_path)
                <div class="mb-2 d-flex align-items-center gap-2" style="font-size:.85rem;">
                    <i class="bi bi-paperclip text-muted"></i>
                    <a href="{{ asset('storage/' . $po->document_path) }}" target="_blank"
                       class="text-decoration-none">Current document (click to view)</a>
                </div>
                @endif
                <input type="file" name="document"
                       class="form-control @error('document') is-invalid @enderror"
                       accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text">PDF, JPG or PNG - max 10 MB. Leave empty to keep current.</div>
                @error('document')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- ── Actions ────────────────────────────────────────────────────────── --}}
<div class="d-flex align-items-center gap-3 pt-1 pb-3">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>Save Changes
    </button>
    <a href="{{ route('admin.purchase-orders.show', $po->po_id) }}" class="btn btn-outline-secondary">Cancel</a>
</div>

</form>

@push('scripts')
<script>
let poItemIdx = {{ count(old('items') ?? $po->getItemsArray()) }};

function addItemRow() {
    const body   = document.getElementById('itemsBody');
    const rows   = body.querySelectorAll('.item-row');
    const idx    = poItemIdx++;
    const lastNo = rows.length > 0
        ? (parseInt(rows[rows.length - 1].querySelector('input[name$="[item_no]"]').value) || 1000) + 1
        : 1001;

    const tr = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML =
        '<td class="align-middle ps-2">' +
            '<input type="text" name="items[' + idx + '][item_no]"' +
            ' class="form-control form-control-sm font-monospace"' +
            ' value="' + lastNo + '" placeholder="1001" required>' +
        '</td>' +
        '<td class="align-middle">' +
            '<input type="text" name="items[' + idx + '][description]"' +
            ' class="form-control form-control-sm"' +
            ' placeholder="Item description..." required>' +
        '</td>' +
        '<td class="align-middle">' +
            '<input type="number" name="items[' + idx + '][quantity]"' +
            ' class="form-control form-control-sm"' +
            ' value="1" min="1" required>' +
        '</td>' +
        '<td class="align-middle text-center">' +
            '<button type="button" class="btn btn-sm btn-outline-danger"' +
            ' onclick="removeRow(this)" title="Remove"><i class="bi bi-trash"></i></button>' +
        '</td>';
    body.appendChild(tr);
    refreshRemoveBtns();
    tr.querySelector('input[name$="[item_no]"]').focus();
}

function removeRow(btn) {
    const rows = document.querySelectorAll('#itemsBody .item-row');
    if (rows.length <= 1) { return; }
    btn.closest('tr').remove();
    reindexRows();
    refreshRemoveBtns();
}

function reindexRows() {
    document.querySelectorAll('#itemsBody .item-row').forEach(function(tr, i) {
        tr.querySelectorAll('input').forEach(function(inp) {
            inp.name = inp.name.replace(/items\[\d+\]/, 'items[' + i + ']');
        });
    });
    poItemIdx = document.querySelectorAll('#itemsBody .item-row').length;
}

function refreshRemoveBtns() {
    const rows = document.querySelectorAll('#itemsBody .item-row');
    rows.forEach(function(tr) {
        const btn = tr.querySelector('button[onclick="removeRow(this)"]');
        if (btn) { btn.disabled = (rows.length === 1); }
    });
}
</script>
@endpush

@endsection
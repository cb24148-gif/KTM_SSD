@extends('shared.admin.layout')

@section('title', 'Manage Invoice')
@section('page-title', 'Manage Invoice')

@section('breadcrumb')
    <li class="breadcrumb-item active">Manage Invoice</li>
@endsection

@section('content')

{{-- ── Flash messages ── --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ══ SECTION 1 — DELIVERY ORDER REVIEWER ASSIGNMENT ══ --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
        <span>
            <i class="bi bi-clipboard-check me-2" style="color:#003087;"></i>
            Delivery Order Reviewer Assignment
        </span>
        @if($submittedDos->isNotEmpty())
            <span class="badge bg-warning text-dark" style="font-size:.72rem;">
                {{ $submittedDos->count() }} awaiting assignment
            </span>
        @endif
    </div>

    @if($submittedDos->isEmpty())
        <div class="text-center py-4 text-muted" style="font-size:.85rem;">
            <i class="bi bi-check-circle me-1 text-success"></i> No submitted delivery orders pending reviewer assignment.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">DO Number</th>
                        <th>PO Number</th>
                        <th>Supplier</th>
                        <th>Submitted Date</th>
                        <th>Status</th>
                        <th>Assigned Reviewer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submittedDos as $do)
                    <tr data-row-do="{{ $do->do_id }}">
                        <td class="px-4">
                            <span class="fw-semibold text-primary" style="font-size:.8rem;font-family:monospace;">{{ $do->do_number }}</span>
                        </td>
                        <td style="font-size:.82rem;font-family:monospace;">{{ $do->po_number ?? '—' }}</td>
                        <td style="font-size:.82rem;">{{ $do->supplier?->supplier_name ?? '—' }}</td>
                        <td style="font-size:.8rem;color:#6b7280;">
                            {{ $do->created_date ? \Carbon\Carbon::parse($do->created_date)->format('d M Y') : ($do->created_at ? $do->created_at->format('d M Y') : '—') }}
                        </td>
                        <td>
                            <span class="badge bg-warning bg-opacity-15 text-warning-emphasis" style="font-size:.7rem;">Submitted</span>
                        </td>
                        <td class="reviewer-cell" style="font-size:.82rem;">
                            @if($do->staff_id)
                                <span class="badge bg-success bg-opacity-15 text-success">{{ $do->staff_id }}</span>
                            @else
                                <span class="text-muted" style="font-size:.78rem;">— Unassigned</span>
                            @endif
                        </td>
                        <td>
                            @if($reviewerUsers->isNotEmpty())
                                <button type="button"
                                        class="btn btn-sm btn-primary open-assign-reviewer"
                                        data-do-id="{{ $do->do_id }}"
                                        data-do-number="{{ $do->do_number }}"
                                        data-po-number="{{ $do->po_number ?? '—' }}"
                                        data-supplier="{{ $do->supplier?->supplier_name ?? '—' }}"
                                        data-current-reviewer="{{ $do->staff_id ?? '' }}">
                                    <i class="bi bi-person-plus me-1"></i>
                                    {{ $do->staff_id ? 'Reassign' : 'Assign Reviewer' }}
                                </button>
                            @else
                                <span class="text-muted" style="font-size:.78rem;">No reviewer users</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- ══ SECTION 2 — INVOICE FINANCE ASSIGNMENT ══ --}}
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
        <span>
            <i class="bi bi-bank me-2" style="color:#003087;"></i>
            Invoice Finance Assignment
        </span>
        @if($submittedInvoices->isNotEmpty())
            <span class="badge bg-warning text-dark" style="font-size:.72rem;">
                {{ $submittedInvoices->count() }} awaiting assignment
            </span>
        @endif
    </div>

    @if($submittedInvoices->isEmpty())
        <div class="text-center py-4 text-muted" style="font-size:.85rem;">
            <i class="bi bi-check-circle me-1 text-success"></i> No submitted invoices pending finance assignment.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Invoice #</th>
                        <th>DO Number</th>
                        <th>Supplier</th>
                        <th>Issue Date</th>
                        <th class="text-end">Total (RM)</th>
                        <th>Status</th>
                        <th>Assigned Finance</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submittedInvoices as $inv)
                    <tr data-row-inv="{{ $inv->invoice_id }}">
                        <td class="px-4">
                            <span class="fw-semibold text-primary" style="font-size:.8rem;font-family:monospace;">{{ $inv->invoice_number }}</span>
                        </td>
                        <td style="font-size:.82rem;font-family:monospace;">{{ $inv->deliveryOrder?->do_number ?? '—' }}</td>
                        <td style="font-size:.82rem;">{{ $inv->supplier?->supplier_name ?? '—' }}</td>
                        <td style="font-size:.8rem;color:#6b7280;">
                            {{ $inv->issue_date ? \Carbon\Carbon::parse($inv->issue_date)->format('d M Y') : '—' }}
                        </td>
                        <td style="font-size:.82rem;font-family:monospace;text-align:right;">
                            {{ number_format($inv->total, 2) }}
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-15 text-primary" style="font-size:.7rem;">Submitted</span>
                        </td>
                        <td class="finance-cell" style="font-size:.82rem;">
                            @if($inv->staff_id && $inv->staff_id !== 'PENDING')
                                <span class="badge bg-success bg-opacity-15 text-success">{{ $inv->staff_id }}</span>
                            @else
                                <span class="text-muted" style="font-size:.78rem;">— Unassigned</span>
                            @endif
                        </td>
                        <td>
                            @if($financeUsers->isNotEmpty())
                                <button type="button"
                                        class="btn btn-sm btn-primary open-assign-finance"
                                        data-inv-id="{{ $inv->invoice_id }}"
                                        data-inv-number="{{ $inv->invoice_number }}"
                                        data-do-number="{{ $inv->deliveryOrder?->do_number ?? '—' }}"
                                        data-supplier="{{ $inv->supplier?->supplier_name ?? '—' }}"
                                        data-total="{{ number_format($inv->total, 2) }}"
                                        data-current-finance="{{ ($inv->staff_id && $inv->staff_id !== 'PENDING') ? $inv->staff_id : '' }}">
                                    <i class="bi bi-person-plus me-1"></i>
                                    {{ ($inv->staff_id && $inv->staff_id !== 'PENDING') ? 'Reassign' : 'Assign Finance' }}
                                </button>
                            @else
                                <span class="text-muted" style="font-size:.78rem;">No finance users</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- ══ MODAL — Assign Reviewer ══ --}}
<div class="modal fade" id="assignReviewerModal" tabindex="-1" aria-labelledby="assignReviewerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#003087;">
                <h5 class="modal-title text-white" id="assignReviewerModalLabel">
                    <i class="bi bi-clipboard-check me-2"></i>Assign Reviewer
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3 p-3 rounded" style="background:#f8fafc;border:1px solid #e5e7eb;">
                    <div class="row g-2" style="font-size:.83rem;">
                        <div class="col-6">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">DO Number</div>
                            <div class="fw-semibold" style="font-family:monospace;" id="rv-modal-do-number">—</div>
                        </div>
                        <div class="col-6">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">PO Number</div>
                            <div style="font-family:monospace;" id="rv-modal-po-number">—</div>
                        </div>
                        <div class="col-12">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Supplier</div>
                            <div id="rv-modal-supplier">—</div>
                        </div>
                    </div>
                </div>

                <div id="rv-modal-current-row" class="mb-3" style="display:none;">
                    <div class="alert alert-info py-2 px-3 mb-0" style="font-size:.82rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Currently assigned to: <strong id="rv-modal-current-reviewer"></strong>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="reviewerSelect">
                        Select Reviewer <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="reviewerSelect">
                        @foreach($reviewerUsers as $r)
                            <option value="{{ $r->user_id }}">{{ $r->username }} — {{ $r->email }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="assignReviewerError" class="alert alert-danger py-2 px-3 mb-0" style="display:none;font-size:.83rem;"></div>
            </div>
            <div class="modal-footer">
                <input type="hidden" id="assignDoId">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAssignReviewerBtn">
                    <i class="bi bi-check-lg me-1"></i>Assign Reviewer
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══ MODAL — Assign Finance ══ --}}
<div class="modal fade" id="assignFinanceModal" tabindex="-1" aria-labelledby="assignFinanceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#003087;">
                <h5 class="modal-title text-white" id="assignFinanceModalLabel">
                    <i class="bi bi-bank me-2"></i>Assign Finance Officer
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <div class="mb-3 p-3 rounded" style="background:#f8fafc;border:1px solid #e5e7eb;">
                    <div class="row g-2" style="font-size:.83rem;">
                        <div class="col-6">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Invoice #</div>
                            <div class="fw-semibold" style="font-family:monospace;" id="fi-modal-inv-number">—</div>
                        </div>
                        <div class="col-6">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">DO Number</div>
                            <div style="font-family:monospace;" id="fi-modal-do-number">—</div>
                        </div>
                        <div class="col-6">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Supplier</div>
                            <div id="fi-modal-supplier">—</div>
                        </div>
                        <div class="col-6">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Total (RM)</div>
                            <div class="fw-semibold" style="font-family:monospace;" id="fi-modal-total">—</div>
                        </div>
                        <div class="col-6">
                            <div style="color:#9ca3af;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Status</div>
                            <div><span class="badge bg-primary bg-opacity-15 text-primary" style="font-size:.7rem;">Submitted</span></div>
                        </div>
                    </div>
                </div>

                <div id="fi-modal-current-row" class="mb-3" style="display:none;">
                    <div class="alert alert-info py-2 px-3 mb-0" style="font-size:.82rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        Currently assigned to: <strong id="fi-modal-current-finance"></strong>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="financeSelect">
                        Select Finance Officer <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="financeSelect">
                        @foreach($financeUsers as $f)
                            <option value="{{ $f->user_id }}">{{ $f->username }} — {{ $f->email }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="assignFinanceError" class="alert alert-danger py-2 px-3 mb-0" style="display:none;font-size:.83rem;"></div>
            </div>
            <div class="modal-footer">
                <input type="hidden" id="assignInvoiceId">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmAssignFinanceBtn">
                    <i class="bi bi-check-lg me-1"></i>Assign Finance Officer
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss flash alerts
    var flash = document.querySelector('.alert-success.alert-dismissible, .alert-danger.alert-dismissible');
    if (flash) {
        setTimeout(function () {
            try { bootstrap.Alert.getOrCreateInstance(flash).close(); }
            catch (e) { flash.style.display = 'none'; }
        }, 4000);
    }

    // ── Assign Reviewer Modal ───────────────────────────────────────────────
    (function () {
        var modal       = document.getElementById('assignReviewerModal');
        if (!modal) return;
        var bsModal     = new bootstrap.Modal(modal);
        var doIdInput   = document.getElementById('assignDoId');
        var selectEl    = document.getElementById('reviewerSelect');
        var confirmBtn  = document.getElementById('confirmAssignReviewerBtn');
        var errorDiv    = document.getElementById('assignReviewerError');
        var currentRow  = document.getElementById('rv-modal-current-row');
        var currentSpan = document.getElementById('rv-modal-current-reviewer');

        document.querySelectorAll('.open-assign-reviewer').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var doId        = btn.dataset.doId;
                var doNumber    = btn.dataset.doNumber    || '—';
                var poNumber    = btn.dataset.poNumber    || '—';
                var supplier    = btn.dataset.supplier    || '—';
                var curReviewer = btn.dataset.currentReviewer || '';

                document.getElementById('rv-modal-do-number').textContent = doNumber;
                document.getElementById('rv-modal-po-number').textContent = poNumber;
                document.getElementById('rv-modal-supplier').textContent  = supplier;

                if (curReviewer) {
                    currentSpan.textContent   = curReviewer;
                    currentRow.style.display  = '';
                } else {
                    currentRow.style.display  = 'none';
                }

                doIdInput.value         = doId;
                errorDiv.style.display  = 'none';
                errorDiv.textContent    = '';
                confirmBtn.disabled     = false;
                bsModal.show();
            });
        });

        confirmBtn.addEventListener('click', function () {
            var doId       = doIdInput.value;
            var reviewerId = selectEl.value;
            if (!doId || !reviewerId) {
                errorDiv.textContent   = 'Please select a reviewer.';
                errorDiv.style.display = '';
                return;
            }

            confirmBtn.disabled    = true;
            errorDiv.style.display = 'none';

            fetch('/admin/delivery-orders/' + doId + '/assign-reviewer', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept':       'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ reviewer_id: parseInt(reviewerId, 10) }),
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    bsModal.hide();

                    var row    = document.querySelector('[data-row-do="' + data.do_id + '"]');
                    var cell   = row ? row.querySelector('.reviewer-cell') : null;
                    var actBtn = row ? row.querySelector('.open-assign-reviewer') : null;

                    if (cell) {
                        cell.innerHTML = '<span class="badge bg-success bg-opacity-15 text-success">' + data.reviewer + '</span>';
                    }
                    if (actBtn) {
                        actBtn.dataset.currentReviewer = data.reviewer;
                        actBtn.innerHTML = '<i class="bi bi-person-plus me-1"></i>Reassign';
                    }

                    var card = document.querySelector('.card.mb-4');
                    if (card) {
                        var alertEl = document.createElement('div');
                        alertEl.className = 'alert alert-success alert-dismissible fade show mx-4 mt-3';
                        alertEl.setAttribute('role', 'alert');
                        alertEl.innerHTML = '<i class="bi bi-check-circle me-1"></i>' + data.message
                            + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                        card.insertBefore(alertEl, card.querySelector('.table-responsive') || card.querySelector('.text-center'));
                        setTimeout(function () {
                            try { bootstrap.Alert.getOrCreateInstance(alertEl).close(); }
                            catch (e) { alertEl.style.display = 'none'; }
                        }, 4000);
                    }
                } else {
                    errorDiv.textContent   = data.message || 'Assignment failed. Please try again.';
                    errorDiv.style.display = '';
                    confirmBtn.disabled    = false;
                }
            })
            .catch(function () {
                errorDiv.textContent   = 'A network error occurred. Please try again.';
                errorDiv.style.display = '';
                confirmBtn.disabled    = false;
            });
        });
    }());

    // ── Assign Finance Modal ────────────────────────────────────────────────
    (function () {
        var modal        = document.getElementById('assignFinanceModal');
        if (!modal) return;
        var bsModal      = new bootstrap.Modal(modal);
        var invIdInput   = document.getElementById('assignInvoiceId');
        var selectEl     = document.getElementById('financeSelect');
        var confirmBtn   = document.getElementById('confirmAssignFinanceBtn');
        var errorDiv     = document.getElementById('assignFinanceError');
        var currentRow   = document.getElementById('fi-modal-current-row');
        var currentSpan  = document.getElementById('fi-modal-current-finance');

        document.querySelectorAll('.open-assign-finance').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var invId      = btn.dataset.invId;
                var invNumber  = btn.dataset.invNumber  || '—';
                var doNumber   = btn.dataset.doNumber   || '—';
                var supplier   = btn.dataset.supplier   || '—';
                var total      = btn.dataset.total      || '—';
                var curFinance = btn.dataset.currentFinance || '';

                document.getElementById('fi-modal-inv-number').textContent = invNumber;
                document.getElementById('fi-modal-do-number').textContent  = doNumber;
                document.getElementById('fi-modal-supplier').textContent   = supplier;
                document.getElementById('fi-modal-total').textContent      = 'RM ' + total;

                if (curFinance) {
                    currentSpan.textContent  = curFinance;
                    currentRow.style.display = '';
                } else {
                    currentRow.style.display = 'none';
                }

                invIdInput.value       = invId;
                errorDiv.style.display = 'none';
                errorDiv.textContent   = '';
                confirmBtn.disabled    = false;
                bsModal.show();
            });
        });

        confirmBtn.addEventListener('click', function () {
            var invId     = invIdInput.value;
            var financeId = selectEl.value;
            if (!invId || !financeId) {
                errorDiv.textContent   = 'Please select a finance officer.';
                errorDiv.style.display = '';
                return;
            }

            confirmBtn.disabled    = true;
            errorDiv.style.display = 'none';

            fetch('/admin/manage-invoice/invoices/' + invId + '/assign-finance', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept':       'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ finance_id: parseInt(financeId, 10) }),
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    bsModal.hide();

                    var row     = document.querySelector('[data-row-inv="' + data.invoice_id + '"]');
                    var cell    = row ? row.querySelector('.finance-cell') : null;
                    var actBtn  = row ? row.querySelector('.open-assign-finance') : null;

                    if (cell) {
                        cell.innerHTML = '<span class="badge bg-success bg-opacity-15 text-success">' + data.assignee + '</span>';
                    }
                    if (actBtn) {
                        actBtn.dataset.currentFinance = data.assignee;
                        actBtn.innerHTML = '<i class="bi bi-person-plus me-1"></i>Reassign';
                    }

                    var cards = document.querySelectorAll('.card.mb-4');
                    var card  = cards.length > 1 ? cards[1] : cards[0];
                    if (card) {
                        var alertEl = document.createElement('div');
                        alertEl.className = 'alert alert-success alert-dismissible fade show mx-4 mt-3';
                        alertEl.setAttribute('role', 'alert');
                        alertEl.innerHTML = '<i class="bi bi-check-circle me-1"></i>' + data.message
                            + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                        card.insertBefore(alertEl, card.querySelector('.table-responsive') || card.querySelector('.text-center'));
                        setTimeout(function () {
                            try { bootstrap.Alert.getOrCreateInstance(alertEl).close(); }
                            catch (e) { alertEl.style.display = 'none'; }
                        }, 4000);
                    }
                } else {
                    errorDiv.textContent   = data.message || 'Assignment failed. Please try again.';
                    errorDiv.style.display = '';
                    confirmBtn.disabled    = false;
                }
            })
            .catch(function () {
                errorDiv.textContent   = 'A network error occurred. Please try again.';
                errorDiv.style.display = '';
                confirmBtn.disabled    = false;
            });
        });
    }());

});
</script>
@endpush

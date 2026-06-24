@extends('shared.admin.layout')
@section('title', $do->do_number . ' - Review')
@section('page-title', 'Review Delivery Order')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.do.index') }}" class="text-decoration-none">DO Review</a>
    </li>
    <li class="breadcrumb-item active">{{ $do->do_number }}</li>
@endsection

@section('content')

@php
    $statusConfig = [
        'submitted'    => ['bg-primary',          'text-primary',   'Submitted',    'bi-send-fill'],
        'under_review' => ['bg-warning text-dark', 'text-warning',   'Under Review', 'bi-search'],
        'approved'     => ['bg-success',           'text-success',   'Approved',     'bi-check-circle-fill'],
        'rejected'     => ['bg-danger',            'text-danger',    'Rejected',     'bi-x-circle-fill'],
    ];
    $sc = $statusConfig[$do->status] ?? $statusConfig['submitted'];
@endphp

<div class="row g-4">

    {{-- ”-€ LEFT: DO details ”---------------------------------------€ --}}
    <div class="col-lg-8">

        {{-- Status banner --}}
        <div class="alert d-flex align-items-center gap-3 mb-4
            @if($do->status==='approved') alert-success
            @elseif($do->status==='rejected') alert-danger
            @elseif($do->status==='under_review') alert-warning
            @else alert-info @endif">
            <i class="bi {{ $sc[3] }}" style="font-size:1.3rem; flex-shrink:0;"></i>
            <div>
                <strong>{{ $sc[2] }}</strong>
                @if($do->status === 'rejected' && $do->reason)
                    <div class="mt-1" style="font-size:.85rem;">
                        <strong>Rejection reason:</strong> {{ $do->reason }}
                    </div>
                @endif
            </div>
        </div>

        {{-- DO Information --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-file-earmark-text me-2" style="color:#003087;"></i>
                Delivery Order Details
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="detail-label">DO Number</div>
                        <div class="detail-val mono">{{ $do->do_number }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">PO Number</div>
                        <div class="detail-val mono">{{ $do->po_number }}</div>
                    </div>
                    <div class=”col-sm-6”>
                        <div class=”detail-label”>Submitted On</div>
                        <div class=”detail-val”>{{ $do->created_at?->format('d M Y, H:i') ?? '—' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Submitted By</div>
                        <div class="detail-val">{{ $do->created_by }}</div>
                    </div>
                    @if($do->supplier)
                    <div class="col-sm-6">
                        <div class="detail-label">Supplier</div>
                        <div class="detail-val">{{ $do->supplier->supplier_name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Vendor Number</div>
                        <div class="detail-val mono">{{ $do->supplier->vendor_number }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Documents --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-files me-2" style="color:#003087;"></i>
                Attached Documents
            </div>
            <div class="list-group list-group-flush">

                {{-- DO Document --}}
                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                    <div class="doc-icon-wrap" style="background:#eff6ff; color:#003087;">
                        <i class="bi bi-file-earmark-arrow-up"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:.9rem;">DO Document</div>
                        <div class="text-muted" style="font-size:.78rem;">Official Delivery Order document</div>
                    </div>
                    @if($do->do_link)
                        <a href="{{ asset('storage/' . $do->do_link) }}"
                           target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> View / Download
                        </a>
                    @else
                        <span class="text-muted" style="font-size:.82rem;">
                            <i class="bi bi-dash-circle"></i> Not uploaded
                        </span>
                    @endif
                </div>

                {{-- Proof of Delivery --}}
                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                    <div class="doc-icon-wrap" style="background:#f0fdf4; color:#059669;">
                        <i class="bi bi-paperclip"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:.9rem;">Proof of Delivery</div>
                        <div class="text-muted" style="font-size:.78rem;">Delivery slip, signed receipt, or photo</div>
                    </div>
                    @if($do->proof_link)
                        <a href="{{ asset('storage/' . $do->proof_link) }}"
                           target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-eye"></i> View / Download
                        </a>
                    @else
                        <span class="text-muted" style="font-size:.82rem;">
                            <i class="bi bi-dash-circle"></i> Not uploaded
                        </span>
                    @endif
                </div>

            </div>
        </div>

    </div>

    {{-- ”-€ RIGHT: Review form ”--------------------------------------€ --}}
    <div class="col-lg-4">

        <div class="card sticky-top" style="top:80px;">
            <div class="card-header">
                <i class="bi bi-shield-check me-2" style="color:#003087;"></i>
                Review Decision
            </div>
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3">
                        @foreach($errors->all() as $e)
                            <div style="font-size:.84rem;"><i class="bi bi-exclamation-circle me-1"></i>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.do.review', $do->do_id) }}"
                      id="reviewForm">
                    @csrf

                    {{-- Status selection --}}
                    <div class="mb-3">
                        <label class="form-label">Set Status <span class="text-danger">*</span></label>
                        <div class="d-flex flex-column gap-2">

                            <label class="review-option {{ old('status') === 'under_review' ? 'selected' : '' }}">
                                <input type="radio" name="status" value="under_review"
                                       {{ old('status') === 'under_review' ? 'checked' : '' }}
                                       onchange="onStatusChange(this)">
                                <div class="review-option-body">
                                    <i class="bi bi-search" style="color:#7c3aed;"></i>
                                    <div>
                                        <div class="fw-bold" style="font-size:.88rem;">Under Review</div>
                                        <div class="text-muted" style="font-size:.76rem;">Documents are being reviewed</div>
                                    </div>
                                </div>
                            </label>

                            <label class="review-option {{ old('status') === 'approved' ? 'selected' : '' }}">
                                <input type="radio" name="status" value="approved"
                                       {{ old('status') === 'approved' ? 'checked' : '' }}
                                       onchange="onStatusChange(this)">
                                <div class="review-option-body">
                                    <i class="bi bi-check-circle-fill" style="color:#059669;"></i>
                                    <div>
                                        <div class="fw-bold" style="font-size:.88rem;">Approve</div>
                                        <div class="text-muted" style="font-size:.76rem;">PO & documents verified - allow invoice</div>
                                    </div>
                                </div>
                            </label>

                            <label class="review-option {{ old('status') === 'rejected' ? 'selected' : '' }}">
                                <input type="radio" name="status" value="rejected"
                                       {{ old('status') === 'rejected' ? 'checked' : '' }}
                                       onchange="onStatusChange(this)">
                                <div class="review-option-body">
                                    <i class="bi bi-x-circle-fill" style="color:#dc2626;"></i>
                                    <div>
                                        <div class="fw-bold" style="font-size:.88rem;">Reject</div>
                                        <div class="text-muted" style="font-size:.76rem;">Documents not accepted - requires reason</div>
                                    </div>
                                </div>
                            </label>

                        </div>
                    </div>

                    {{-- Rejection reason (shown only when Reject is selected) --}}
                    <div class="mb-3" id="reasonWrap"
                         style="{{ old('status') === 'rejected' ? '' : 'display:none;' }}">
                        <label class="form-label">
                            Rejection Reason <span class="text-danger">*</span>
                        </label>
                        <textarea name="reason"
                                  id="reasonField"
                                  class="form-control @error('reason') is-invalid @enderror"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Explain why this Delivery Order is rejected...">{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Required when rejecting. Max 1,000 characters.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="submitReviewBtn">
                        <i class="bi bi-shield-check"></i> Submit Decision
                    </button>

                </form>

                <hr class="my-3">

                <a href="{{ route('admin.do.index') }}"
                   class="btn btn-outline-secondary w-100 btn-sm">
                    <i class="bi bi-arrow-left"></i> Back to DO List
                </a>

            </div>
        </div>

    </div>
</div>

@push('styles')
<style>
.detail-label {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .07em; color: #6b7280; margin-bottom: 3px;
}
.detail-val { font-size: .92rem; color: #1a1a2e; font-weight: 500; }
.detail-val.mono { font-family: 'Courier New', monospace; color: #003087; font-weight: 700; }

.doc-icon-wrap {
    width: 40px; height: 40px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
}

.review-option {
    display: block; border: 1.5px solid #e5e7eb;
    border-radius: 8px; padding: 10px 12px; cursor: pointer;
    transition: border-color .15s, background .15s;
}
.review-option:hover { border-color: #003087; background: #f8faff; }
.review-option.selected { border-color: #003087; background: #eff6ff; }
.review-option input[type="radio"] { display: none; }
.review-option-body {
    display: flex; align-items: center; gap: 10px;
}
.review-option-body > i { font-size: 1.2rem; flex-shrink: 0; }
</style>
@endpush

@push('scripts')
<script>
function onStatusChange(radio) {
    // Highlight selected option
    document.querySelectorAll('.review-option').forEach(function(lbl) {
        lbl.classList.remove('selected');
    });
    if (radio.closest('.review-option')) {
        radio.closest('.review-option').classList.add('selected');
    }

    // Show/hide reason field
    var reasonWrap = document.getElementById('reasonWrap');
    if (reasonWrap) {
        reasonWrap.style.display = (radio.value === 'rejected') ? '' : 'none';
    }
}

// Guard: require reason when rejecting
document.getElementById('reviewForm').addEventListener('submit', function(e) {
    var status = document.querySelector('input[name="status"]:checked');
    if (!status) {
        e.preventDefault();
        alert('Please select a review status before submitting.');
        return;
    }
    if (status.value === 'rejected') {
        var reason = document.getElementById('reasonField');
        if (!reason || !reason.value.trim()) {
            e.preventDefault();
            reason.focus();
            reason.classList.add('is-invalid');
            return;
        }
    }
    var btn = document.getElementById('submitReviewBtn');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...'; }
});
</script>
@endpush

@endsection

@extends('shared.admin.layout')
@section('title', 'Review PO Submission')
@section('page-title', 'Review PO Submission')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.docs.index') }}" class="text-decoration-none">PO Submissions</a></li>
    <li class="breadcrumb-item active">{{ $submission->po_number ?? "PO-{$submission->id}" }}</li>
@endsection

@section('content')

@php
    $statusConfig = [
        'submitted'    => ['alert-info',    'bi-send-fill',          'Submitted'],
        'under_review' => ['alert-warning',  'bi-search',             'Under Review'],
        'approved'     => ['alert-success',  'bi-check-circle-fill',  'Approved'],
        'rejected'     => ['alert-danger',   'bi-x-circle-fill',      'Rejected'],
    ];
    $sc = $statusConfig[$submission->status] ?? $statusConfig['submitted'];
@endphp

<div class="row g-4">

    {{-- ”-€ LEFT: Submission details ”-----------------------------€ --}}
    <div class="col-lg-8">

        <div class="alert {{ $sc[0] }} d-flex align-items-center gap-3 mb-4">
            <i class="bi {{ $sc[1] }}" style="font-size:1.3rem;flex-shrink:0;"></i>
            <div>
                <strong>{{ $sc[2] }}</strong>
                @if($submission->po_number)
                    <div style="font-size:.85rem;margin-top:2px;">
                        PO Number: <strong style="font-family:'Courier New',monospace;">{{ $submission->po_number }}</strong>
                    </div>
                @endif
                @if($submission->status === 'rejected' && $submission->reason)
                    <div style="font-size:.85rem;margin-top:4px;"><strong>Rejection reason:</strong> {{ $submission->reason }}</div>
                @endif
            </div>
        </div>

        {{-- Submission Info --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-file-earmark-text me-2" style="color:#003087;"></i>Submission Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="detail-label">PO Number</div>
                        <div class="detail-val mono">{{ $submission->po_number ?? 'Not yet assigned' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Status</div>
                        <div class="detail-val">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Supplier</div>
                        <div class="detail-val">{{ $submission->supplier?->supplier_name ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Vendor Number</div>
                        <div class="detail-val mono">{{ $submission->supplier?->vendor_number ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Submitted On</div>
                        <div class="detail-val">{{ $submission->created_at?->format('d M Y, H:i') ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Reviewed By</div>
                        <div class="detail-val">
                            @if($submission->reviewed_by)
                                {{ $submission->reviewed_by }}
                                @if($submission->reviewed_at)
                                    <span style="font-size:.8rem;color:#6b7280;"> on {{ $submission->reviewed_at->format('d M Y') }}</span>
                                @endif
                            @else
                                <span style="color:#9ca3af;">-</span>
                            @endif
                        </div>
                    </div>
                    @if($submission->notes)
                    <div class="col-12">
                        <div class="detail-label">Notes from Supplier</div>
                        <div class="detail-val" style="white-space:pre-line;">{{ $submission->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- File --}}
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-paperclip me-2" style="color:#003087;"></i>Uploaded PO Document</div>
            <div class="list-group list-group-flush">
                <div class="list-group-item d-flex align-items-center gap-3 py-3">
                    <div class="doc-icon-wrap" style="background:#eff6ff;color:#003087;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:.9rem;">PO Document</div>
                        <div class="text-muted" style="font-size:.78rem;">
                            {{ basename($submission->file_path) }}
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i> View / Download
                    </a>
                </div>
            </div>
        </div>

        {{-- Linked DOs --}}
        @if($submission->deliveryOrders && $submission->deliveryOrders->count() > 0)
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-truck me-2" style="color:#003087;"></i>Linked Delivery Orders</div>
            <div class="list-group list-group-flush">
                @foreach($submission->deliveryOrders as $do)
                <div class="list-group-item d-flex align-items-center justify-content-between py-2">
                    <span style="font-family:'Courier New',monospace;font-weight:700;color:#003087;font-size:.88rem;">{{ $do->do_number }}</span>
                    <span class="badge bg-{{ $do->status === 'approved' ? 'success' : ($do->status === 'rejected' ? 'danger' : 'secondary') }}">
                        {{ ucfirst(str_replace('_',' ',$do->status)) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    {{-- ”-€ RIGHT: Review form ”------------------------------------€ --}}
    <div class="col-lg-4">
        <div class="card sticky-top" style="top:80px;">
            <div class="card-header"><i class="bi bi-shield-check me-2" style="color:#003087;"></i>Review Decision</div>
            <div class="card-body">

                @if($errors->any())
                <div class="alert alert-danger py-2 mb-3">
                    @foreach($errors->all() as $e)
                        <div style="font-size:.84rem;"><i class="bi bi-exclamation-circle me-1"></i>{{ $e }}</div>
                    @endforeach
                </div>
                @endif

                @if($submission->status === 'approved')
                <div class="alert alert-success py-2 mb-3" style="font-size:.85rem;">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    This PO is already approved with PO Number <strong style="font-family:'Courier New',monospace;">{{ $submission->po_number }}</strong>.
                </div>
                @endif

                <form method="POST" action="{{ route('admin.docs.review', $submission->id) }}" id="reviewForm">
                    @csrf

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
                                        <div class="text-muted" style="font-size:.76rem;">Mark as being reviewed</div>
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
                                        <div class="text-muted" style="font-size:.76rem;">Generate PO Number - supplier can submit DO</div>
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
                                        <div class="text-muted" style="font-size:.76rem;">Not accepted - requires reason</div>
                                    </div>
                                </div>
                            </label>

                        </div>
                    </div>

                    <div class="mb-3" id="reasonWrap" style="{{ old('status') === 'rejected' ? '' : 'display:none;' }}">
                        <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="reason"
                                  id="reasonField"
                                  class="form-control @error('reason') is-invalid @enderror"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Explain why this PO submission is rejected...">{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Required. Max 1,000 characters.</div>
                    </div>

                    @if($submission->status === 'submitted' || $submission->status === 'under_review')
                    <div class="alert alert-info py-2 mb-3" style="font-size:.82rem;">
                        <i class="bi bi-lightbulb me-1"></i>
                        Approving will automatically generate a PO Number (e.g. <strong>PO-{{ now()->year }}-NNNN</strong>).
                    </div>
                    @endif

                    <button type="submit" class="btn btn-primary w-100" id="submitReviewBtn">
                        <i class="bi bi-shield-check"></i> Submit Decision
                    </button>
                </form>

                <hr class="my-3">
                <a href="{{ route('admin.docs.index') }}" class="btn btn-outline-secondary w-100 btn-sm">
                    <i class="bi bi-arrow-left"></i> Back to PO Submissions
                </a>
            </div>
        </div>
    </div>

</div>

@push('styles')
<style>
.detail-label { font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#6b7280;margin-bottom:3px; }
.detail-val { font-size:.92rem;color:#1a1a2e;font-weight:500; }
.detail-val.mono { font-family:'Courier New',monospace;color:#003087;font-weight:700; }
.doc-icon-wrap { width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0; }
.review-option { display:block;border:1.5px solid #e5e7eb;border-radius:8px;padding:10px 12px;cursor:pointer;transition:border-color .15s,background .15s; }
.review-option:hover { border-color:#003087;background:#f8faff; }
.review-option.selected { border-color:#003087;background:#eff6ff; }
.review-option input[type="radio"] { display:none; }
.review-option-body { display:flex;align-items:center;gap:10px; }
.review-option-body>i { font-size:1.2rem;flex-shrink:0; }
</style>
@endpush

@push('scripts')
<script>
function onStatusChange(radio) {
    document.querySelectorAll('.review-option').forEach(function(l) { l.classList.remove('selected'); });
    if (radio.closest('.review-option')) radio.closest('.review-option').classList.add('selected');
    document.getElementById('reasonWrap').style.display = (radio.value === 'rejected') ? '' : 'none';
}
document.getElementById('reviewForm').addEventListener('submit', function(e) {
    var status = document.querySelector('input[name="status"]:checked');
    if (!status) { e.preventDefault(); alert('Please select a review decision.'); return; }
    if (status.value === 'rejected') {
        var reason = document.getElementById('reasonField');
        if (!reason.value.trim()) { e.preventDefault(); reason.focus(); reason.classList.add('is-invalid'); return; }
    }
    var btn = document.getElementById('submitReviewBtn');
    if (btn) { btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...'; }
});
</script>
@endpush

@endsection

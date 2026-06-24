@extends('module4.reviewer.layout')

@section('title', 'Review DO')
@section('page-title', 'Delivery Order Review')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('reviewer.do.index') }}" class="text-decoration-none">DO Reviews</a></li>
<li class="breadcrumb-item active">{{ $do->do_number }}</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header py-3 px-4">
                <i class="bi bi-truck me-2 text-muted"></i>Delivery Order Details
            </div>
            <div class="card-body px-4 py-3">
                <dl class="row mb-0" style="font-size:.9rem;">
                    <dt class="col-5 text-muted">DO Number</dt>
                    <dd class="col-7 fw-semibold">{{ $do->do_number }}</dd>

                    <dt class="col-5 text-muted">PO Number</dt>
                    <dd class="col-7">{{ $do->po_number ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Supplier</dt>
                    <dd class="col-7">{{ $do->supplier?->supplier_name ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Submitted By</dt>
                    <dd class="col-7" style="font-size:.85rem;">{{ $do->created_by ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Submitted On</dt>
                    <dd class="col-7" style="font-size:.85rem;">{{ $do->created_date?->format('d M Y, H:i') ?? $do->created_at?->format('d M Y, H:i') ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7">
                        <span class="status-chip chip-{{ $do->status }}">
                            {{ ucfirst(str_replace('_',' ',$do->status)) }}
                        </span>
                    </dd>

                    @if($do->reason)
                    <dt class="col-5 text-muted">Rejection Reason</dt>
                    <dd class="col-7 text-danger">{{ $do->reason }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        {{-- Proof of Delivery --}}
        <div class="card mb-3">
            <div class="card-header py-3 px-4">
                <i class="bi bi-image me-2 text-muted"></i>Proof of Delivery
            </div>
            <div class="card-body px-4 py-3">
                @if($do->proof_link)
                    @php $ext = strtolower(pathinfo($do->proof_link, PATHINFO_EXTENSION)); @endphp
                    @if(in_array($ext, ['jpg','jpeg','png']))
                        <img src="{{ asset('storage/' . $do->proof_link) }}"
                             alt="Proof of Delivery" class="img-fluid rounded mb-2" style="max-height:200px;object-fit:contain;">
                        <a href="{{ asset('storage/' . $do->proof_link) }}" target="_blank" class="btn btn-sm btn-outline-secondary d-block">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Full Size
                        </a>
                    @else
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:#f8f9fa;border:1px solid #e3e6ea;">
                            <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size:2rem;"></i>
                            <a href="{{ asset('storage/' . $do->proof_link) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-download me-1"></i>View / Download PDF
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0" style="font-size:.88rem;">No proof document attached.</p>
                @endif
            </div>
        </div>

        {{-- DO Document --}}
        <div class="card mb-3">
            <div class="card-header py-3 px-4">
                <i class="bi bi-file-earmark me-2 text-muted"></i>Delivery Order Document
            </div>
            <div class="card-body px-4 py-3">
                @if($do->do_link)
                    @php $ext2 = strtolower(pathinfo($do->do_link, PATHINFO_EXTENSION)); @endphp
                    @if(in_array($ext2, ['jpg','jpeg','png']))
                        <img src="{{ asset('storage/' . $do->do_link) }}"
                             alt="DO Document" class="img-fluid rounded mb-2" style="max-height:200px;object-fit:contain;">
                        <a href="{{ asset('storage/' . $do->do_link) }}" target="_blank" class="btn btn-sm btn-outline-secondary d-block">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Full Size
                        </a>
                    @else
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:#f8f9fa;border:1px solid #e3e6ea;">
                            <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size:2rem;"></i>
                            <a href="{{ asset('storage/' . $do->do_link) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-download me-1"></i>View / Download PDF
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0" style="font-size:.88rem;">No DO document uploaded.</p>
                @endif
            </div>
        </div>

        {{-- Review Action --}}
        @if(in_array($do->status, ['submitted', 'under_review']))
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-pencil-square me-2 text-muted"></i>Review Decision
            </div>
            <div class="card-body px-4 py-3">
                @if($errors->any())
                <div class="alert alert-danger mb-3">
                    @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
                </div>
                @endif
                @if(session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
                @endif

                <form action="{{ route('reviewer.do.review', $do->do_id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Decision</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">— Select —</option>
                            <option value="under_review" {{ old('status') === 'under_review' ? 'selected' : '' }}>Mark as Under Review</option>
                            <option value="approved"     {{ old('status') === 'approved'     ? 'selected' : '' }}>Approve</option>
                            <option value="rejected"     {{ old('status') === 'rejected'     ? 'selected' : '' }}>Reject</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason <span class="text-muted fw-normal">(required if rejecting)</span></label>
                        <textarea name="reason" rows="3"
                            class="form-control @error('reason') is-invalid @enderror"
                            placeholder="Enter reason or notes...">{{ old('reason') }}</textarea>
                        @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Submit Decision</button>
                        <a href="{{ route('reviewer.do.index') }}" class="btn btn-outline-secondary">Back</a>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body px-4 py-3 text-center text-muted" style="font-size:.88rem;">
                <i class="bi bi-check-circle me-1"></i>
                This DO has already been {{ ucfirst(str_replace('_',' ',$do->status)) }}.
                <div class="mt-2">
                    <a href="{{ route('reviewer.do.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

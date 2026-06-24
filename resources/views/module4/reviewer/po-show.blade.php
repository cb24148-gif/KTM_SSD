@extends('module4.reviewer.layout')

@section('title', 'Review PO Submission')
@section('page-title', 'PO Submission Review')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('reviewer.po.index') }}" class="text-decoration-none">PO Reviews</a></li>
<li class="breadcrumb-item active">{{ $submission->po_number ?? 'Submission #'.$submission->id }}</li>
@endsection

@section('content')
<div class="row g-4">
    {{-- Left: Submission Details --}}
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header py-3 px-4">
                <i class="bi bi-file-earmark-check me-2 text-muted"></i>Submission Details
            </div>
            <div class="card-body px-4 py-3">
                <dl class="row mb-0" style="font-size:.9rem;">
                    <dt class="col-5 text-muted">PO Number</dt>
                    <dd class="col-7 fw-semibold">{{ $submission->po_number ?? '— not yet assigned —' }}</dd>

                    <dt class="col-5 text-muted">Supplier</dt>
                    <dd class="col-7">{{ $submission->supplier?->supplier_name ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7">
                        <span class="status-chip chip-{{ $submission->status }}">
                            {{ ucfirst(str_replace('_',' ',$submission->status)) }}
                        </span>
                    </dd>

                    <dt class="col-5 text-muted">Submitted</dt>
                    <dd class="col-7">{{ $submission->created_at?->format('d M Y, H:i') ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Reviewed By</dt>
                    <dd class="col-7">{{ $submission->reviewed_by ?? '—' }}</dd>

                    <dt class="col-5 text-muted">Reviewed At</dt>
                    <dd class="col-7">{{ $submission->reviewed_at?->format('d M Y, H:i') ?? '—' }}</dd>

                    @if($submission->reason)
                    <dt class="col-5 text-muted">Rejection Reason</dt>
                    <dd class="col-7 text-danger">{{ $submission->reason }}</dd>
                    @endif

                    @if($submission->notes)
                    <dt class="col-5 text-muted">Supplier Notes</dt>
                    <dd class="col-7">{{ $submission->notes }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Linked DOs --}}
        @if($submission->deliveryOrders->count() > 0)
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-truck me-2 text-muted"></i>Linked Delivery Orders ({{ $submission->deliveryOrders->count() }})
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th class="px-4">DO Number</th><th>Date</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($submission->deliveryOrders as $do)
                        <tr>
                            <td class="px-4 fw-semibold">{{ $do->do_number }}</td>
                            <td style="font-size:.8rem;">{{ $do->do_date ? \Carbon\Carbon::parse($do->do_date)->format('d M Y') : '—' }}</td>
                            <td><span class="status-chip chip-{{ $do->status }}">{{ ucfirst(str_replace('_',' ',$do->status)) }}</span></td>
                            <td><a href="{{ route('reviewer.do.show', $do->do_id) }}" class="btn btn-sm btn-outline-secondary">View</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    {{-- Right: File + Action --}}
    <div class="col-lg-5">
        {{-- Document Preview --}}
        <div class="card mb-3">
            <div class="card-header py-3 px-4">
                <i class="bi bi-paperclip me-2 text-muted"></i>Uploaded Document
            </div>
            <div class="card-body px-4 py-3">
                @if($submission->file_path)
                    @php $ext = strtolower(pathinfo($submission->file_path, PATHINFO_EXTENSION)); @endphp
                    @if(in_array($ext, ['jpg','jpeg','png']))
                        <img src="{{ asset('storage/' . $submission->file_path) }}"
                             alt="PO Document" class="img-fluid rounded mb-2" style="max-height:260px;object-fit:contain;">
                        <div>
                            <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrows-fullscreen me-1"></i>Full Size
                            </a>
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background:#f8f9fa;border:1px solid #e3e6ea;">
                            <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size:2.5rem;"></i>
                            <div>
                                <div style="font-size:.85rem;font-weight:600;">{{ basename($submission->file_path) }}</div>
                                <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-sm btn-outline-danger mt-1">
                                    <i class="bi bi-download me-1"></i>View / Download
                                </a>
                            </div>
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0" style="font-size:.88rem;">No document uploaded.</p>
                @endif
            </div>
        </div>

        {{-- Review Action --}}
        @if(in_array($submission->status, ['submitted', 'under_review']))
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-pencil-square me-2 text-muted"></i>Review Decision
            </div>
            <div class="card-body px-4 py-3">
                @if($errors->any())
                <div class="alert alert-danger mb-3">
                    @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                    @endforeach
                </div>
                @endif

                <form action="{{ route('reviewer.po.review', $submission->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Decision</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">— Select —</option>
                            <option value="under_review" {{ old('status') === 'under_review' ? 'selected' : '' }}>Mark as Under Review</option>
                            <option value="approved" {{ old('status') === 'approved' ? 'selected' : '' }}>Approve (Generate PO Number)</option>
                            <option value="rejected" {{ old('status') === 'rejected' ? 'selected' : '' }}>Reject</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason / Notes <span class="text-muted fw-normal">(required if rejecting)</span></label>
                        <textarea name="reason" rows="3" class="form-control @error('reason') is-invalid @enderror"
                            placeholder="Enter reason for rejection or notes...">{{ old('reason') }}</textarea>
                        @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Submit Decision</button>
                        <a href="{{ route('reviewer.po.index') }}" class="btn btn-outline-secondary">Back</a>
                    </div>
                </form>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body px-4 py-3 text-center text-muted" style="font-size:.88rem;">
                <i class="bi bi-check-circle me-1"></i>This submission has already been {{ $submission->status }}.
                <div class="mt-2">
                    <a href="{{ route('reviewer.po.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

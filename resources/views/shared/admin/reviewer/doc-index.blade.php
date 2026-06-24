@extends('shared.admin.layout')
@section('title', 'PO Submission Review')
@section('page-title', 'PO Submission Review')

@section('breadcrumb')
    <li class="breadcrumb-item active">PO Submission Review</li>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#eff6ff;"><i class="bi bi-files" style="color:#003087;"></i></div>
                <div><div class="stat-value">{{ $counts['all'] }}</div><div class="stat-label">Total</div></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#eff6ff;"><i class="bi bi-send-fill" style="color:#003087;"></i></div>
                <div><div class="stat-value">{{ $counts['submitted'] }}</div><div class="stat-label">Submitted</div></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#faf5ff;"><i class="bi bi-search" style="color:#7c3aed;"></i></div>
                <div><div class="stat-value">{{ $counts['under_review'] }}</div><div class="stat-label">Under Review</div></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#f0fdf4;"><i class="bi bi-check-circle-fill" style="color:#059669;"></i></div>
                <div><div class="stat-value">{{ $counts['approved'] }}</div><div class="stat-label">Approved</div></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fef2f2;"><i class="bi bi-x-circle-fill" style="color:#dc2626;"></i></div>
                <div><div class="stat-value">{{ $counts['rejected'] }}</div><div class="stat-label">Rejected</div></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-3">
        <span><i class="bi bi-file-earmark-check me-2" style="color:#003087;"></i>PO Submissions</span>
        <span class="badge bg-secondary">{{ $counts['all'] }} total</span>
    </div>
    <div class="card-body p-0">
        @if($submissions->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>
                No PO submissions yet.
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>PO Number</th>
                        <th>Supplier</th>
                        <th>Submitted</th>
                        <th>Reviewed By</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $sub)
                    @php
                        $badge = match($sub->status) {
                            'submitted'    => 'bg-primary',
                            'under_review' => 'bg-warning text-dark',
                            'approved'     => 'bg-success',
                            'rejected'     => 'bg-danger',
                            default        => 'bg-secondary',
                        };
                        $label = match($sub->status) {
                            'submitted'    => 'Submitted',
                            'under_review' => 'Under Review',
                            'approved'     => 'Approved',
                            'rejected'     => 'Rejected',
                            default        => ucfirst($sub->status),
                        };
                    @endphp
                    <tr>
                        <td><span style="font-size:.82rem;color:#9ca3af;">#{{ $sub->id }}</span></td>
                        <td>
                            @if($sub->po_number)
                                <span style="font-family:'Courier New',monospace;font-size:.85rem;font-weight:700;color:#059669;">
                                    {{ $sub->po_number }}
                                </span>
                            @else
                                <span style="font-size:.78rem;color:#9ca3af;font-style:italic;">Not yet assigned</span>
                            @endif
                        </td>
                        <td>
                            <span style="font-size:.88rem;font-weight:600;">{{ $sub->supplier?->supplier_name ?? '-' }}</span>
                        </td>
                        <td><span style="font-size:.82rem;color:#6b7280;">{{ $sub->created_at?->format('d M Y') }}</span></td>
                        <td><span style="font-size:.82rem;color:#6b7280;">{{ $sub->reviewed_by ?? '-' }}</span></td>
                        <td>
                            <span class="badge {{ $badge }}">{{ $label }}</span>
                            @if($sub->status === 'rejected' && $sub->reason)
                                <div style="font-size:.72rem;color:#dc2626;margin-top:2px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"
                                     title="{{ $sub->reason }}">{{ $sub->reason }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.docs.show', $sub->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> Review
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

@endsection

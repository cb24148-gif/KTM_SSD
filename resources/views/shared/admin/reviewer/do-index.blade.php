@extends('shared.admin.layout')
@section('title', 'DO Review')
@section('page-title', 'Delivery Order Review')

@section('breadcrumb')
    <li class="breadcrumb-item active">DO Review</li>
@endsection

@section('content')

{{-- ”-€ Stat cards ”------------------------------------------------€ --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#eff6ff;">
                    <i class="bi bi-files" style="color:#003087;"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $counts['all'] }}</div>
                    <div class="stat-label">Total DOs</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#eff6ff;">
                    <i class="bi bi-send-fill" style="color:#003087;"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $counts['submitted'] }}</div>
                    <div class="stat-label">Submitted</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#faf5ff;">
                    <i class="bi bi-search" style="color:#7c3aed;"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $counts['under_review'] }}</div>
                    <div class="stat-label">Under Review</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#f0fdf4;">
                    <i class="bi bi-check-circle-fill" style="color:#059669;"></i>
                </div>
                <div>
                    <div class="stat-value">{{ $counts['approved'] }}</div>
                    <div class="stat-label">Approved</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ”-€ DO Table ”--------------------------------------------------€ --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-3">
        <span><i class="bi bi-file-earmark-check me-2" style="color:#003087;"></i>Submitted Delivery Orders</span>
        <span class="badge bg-secondary">{{ $counts['all'] }} total</span>
    </div>
    <div class="card-body p-0">
        @if($dos->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:.5rem;"></i>
                No submitted Delivery Orders yet.
            </div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>DO Number</th>
                        <th>PO Number</th>
                        <th>Supplier</th>
                        <th>Submitted On</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dos as $do)
                    @php
                        $statusBadge = match($do->status) {
                            'submitted'    => ['bg-primary',   'Submitted'],
                            'under_review' => ['bg-warning text-dark', 'Under Review'],
                            'approved'     => ['bg-success',   'Approved'],
                            'rejected'     => ['bg-danger',    'Rejected'],
                            default        => ['bg-secondary', ucfirst($do->status)],
                        };
                    @endphp
                    <tr>
                        <td>
                            <span class="fw-bold" style="font-family:'Courier New',monospace; color:#003087;">
                                {{ $do->do_number }}
                            </span>
                        </td>
                        <td>
                            <span style="font-family:'Courier New',monospace; font-size:.82rem;">
                                {{ $do->po_number }}
                            </span>
                        </td>
                        <td>{{ $do->supplier?->supplier_name ?? '-' }}</td>
                        <td>
                            <span style=”font-size:.82rem; color:#6b7280;”>
                                {{ $do->created_at?->format('d M Y') ?? '—' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $statusBadge[0] }}">{{ $statusBadge[1] }}</span>
                            @if($do->status === 'rejected' && $do->reason)
                                <div style="font-size:.72rem; color:#dc2626; margin-top:2px; max-width:160px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"
                                     title="{{ $do->reason }}">
                                    {{ $do->reason }}
                                </div>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.do.show', $do->do_id) }}"
                               class="btn btn-sm btn-outline-primary">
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

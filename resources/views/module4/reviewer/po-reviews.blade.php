@extends('module4.reviewer.layout')

@section('title', 'PO Reviews')
@section('page-title', 'PO Submission Reviews')
@section('breadcrumb')
<li class="breadcrumb-item active">PO Reviews</li>
@endsection

@section('content')
{{-- Count chips --}}
<div class="d-flex gap-2 mb-4 flex-wrap">
    <span class="badge rounded-pill bg-secondary px-3 py-2">All: {{ $counts['all'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#dbeafe;color:#1e40af;">Submitted: {{ $counts['submitted'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#fef3c7;color:#92400e;">Under Review: {{ $counts['under_review'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#d1fae5;color:#065f46;">Approved: {{ $counts['approved'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#fee2e2;color:#991b1b;">Rejected: {{ $counts['rejected'] }}</span>
</div>

<div class="card">
    <div class="card-header py-3 px-4">
        <i class="bi bi-file-earmark-check me-2 text-muted"></i>PO Submissions
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">PO Number</th>
                    <th>Supplier</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th>Reviewed By</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $sub)
                <tr>
                    <td class="px-4 fw-semibold">{{ $sub->po_number ?? '—' }}</td>
                    <td>{{ $sub->supplier?->supplier_name ?? '—' }}</td>
                    <td class="text-muted" style="font-size:.8rem;">
                        {{ $sub->created_at?->format('d M Y') ?? '—' }}
                    </td>
                    <td>
                        <span class="status-chip chip-{{ $sub->status }}">
                            {{ ucfirst(str_replace('_',' ',$sub->status)) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.82rem;">{{ $sub->reviewed_by ?? '—' }}</td>
                    <td>
                        <a href="{{ route('reviewer.po.show', $sub->id) }}" class="btn btn-sm btn-outline-primary">
                            Review
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No PO submissions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

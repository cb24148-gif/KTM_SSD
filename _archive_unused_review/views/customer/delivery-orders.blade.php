@extends('customer.layout')

@section('title', 'Delivery Orders')
@section('page-title', 'Delivery Orders')
@section('breadcrumb')
<li class="breadcrumb-item active">Delivery Orders</li>
@endsection

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <span class="badge rounded-pill bg-secondary px-3 py-2">All: {{ $counts['all'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#dbeafe;color:#1e40af;">Submitted: {{ $counts['submitted'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#fef3c7;color:#92400e;">Under Review: {{ $counts['under_review'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#d1fae5;color:#065f46;">Approved: {{ $counts['approved'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#fee2e2;color:#991b1b;">Rejected: {{ $counts['rejected'] }}</span>
</div>

<div class="card">
    <div class="card-header py-3 px-4">
        <i class="bi bi-truck me-2 text-muted"></i>All Delivery Orders
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">DO Number</th>
                    <th>PO Number</th>
                    <th>Supplier</th>
                    <th>DO Date</th>
                    <th>Status</th>
                    <th>Documents</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dos as $do)
                <tr>
                    <td class="px-4 fw-semibold">{{ $do->do_number }}</td>
                    <td>{{ $do->po_number ?? '—' }}</td>
                    <td>{{ $do->supplier?->supplier_name ?? '—' }}</td>
                    <td class="text-muted" style="font-size:.8rem;">
                        {{ $do->do_date ? \Carbon\Carbon::parse($do->do_date)->format('d M Y') : '—' }}
                    </td>
                    <td>
                        <span class="status-chip chip-{{ $do->status }}">
                            {{ ucfirst(str_replace('_',' ',$do->status)) }}
                        </span>
                    </td>
                    <td>
                        @if($do->do_link)
                            <a href="{{ asset('storage/' . $do->do_link) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-download me-1"></i>DO Doc
                            </a>
                        @else
                            <span class="text-muted" style="font-size:.8rem;">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No delivery orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

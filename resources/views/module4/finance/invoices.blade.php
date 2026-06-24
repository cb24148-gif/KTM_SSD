@extends('module4.finance.layout')

@section('title', 'Invoice Reviews')
@section('page-title', 'Invoice Reviews')
@section('breadcrumb')
<li class="breadcrumb-item active">Invoices</li>
@endsection

@section('content')
<div class="d-flex gap-2 mb-4 flex-wrap">
    <span class="badge rounded-pill bg-secondary px-3 py-2">All: {{ $counts['all'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#dbeafe;color:#1e40af;">Pending: {{ $counts['pending'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#fef3c7;color:#92400e;">Finance Review: {{ $counts['finance_review'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#fed7aa;color:#9a3412;">Processing: {{ $counts['payment_processing'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#d1fae5;color:#065f46;">Paid: {{ $counts['paid'] }}</span>
    <span class="badge rounded-pill px-3 py-2" style="background:#fee2e2;color:#991b1b;">Rejected: {{ $counts['rejected'] }}</span>
</div>

<div class="card">
    <div class="card-header py-3 px-4">
        <i class="bi bi-receipt me-2 text-muted"></i>All Invoices
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">Invoice #</th>
                    <th>DO Number</th>
                    <th>Supplier</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td class="px-4 fw-semibold">{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->deliveryOrder?->do_number ?? '—' }}</td>
                    <td>{{ $inv->supplier?->supplier_name ?? '—' }}</td>
                    <td>RM {{ number_format($inv->total, 2) }}</td>
                    <td>
                        <span class="status-chip chip-{{ $inv->status }}">
                            {{ ucfirst(str_replace('_',' ',$inv->status)) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $inv->created_at?->format('d M Y') ?? '—' }}</td>
                    <td>
                        <a href="{{ route('finance.invoice.show', $inv->invoice_id) }}" class="btn btn-sm btn-outline-primary">Review</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

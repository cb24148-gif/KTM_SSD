@extends('customer.layout')

@section('title', 'Payment Status')
@section('page-title', 'Payment Status')
@section('breadcrumb')
<li class="breadcrumb-item active">Payment Status</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value" style="color:#9a3412;">RM {{ number_format($totalProcessing, 2) }}</div>
            <div class="stat-label">In Payment Processing</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value text-success">RM {{ number_format($totalPaid, 2) }}</div>
            <div class="stat-label">Total Paid</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 px-4">
        <i class="bi bi-cash-coin me-2 text-muted"></i>Payment Tracker
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">Invoice #</th>
                    <th>DO Number</th>
                    <th>Supplier</th>
                    <th>Total (RM)</th>
                    <th>Payment Status</th>
                    <th>Last Updated</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td class="px-4 fw-semibold">{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->deliveryOrder?->do_number ?? '—' }}</td>
                    <td>{{ $inv->supplier?->supplier_name ?? '—' }}</td>
                    <td>{{ number_format($inv->total, 2) }}</td>
                    <td>
                        <span class="status-chip chip-{{ $inv->status }}">
                            {{ ucfirst(str_replace('_',' ',$inv->status)) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $inv->updated_at?->format('d M Y') ?? '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No payments in progress or completed.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

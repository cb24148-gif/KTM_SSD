@extends('module4.finance.layout')

@section('title', 'Payment Processing')
@section('page-title', 'Payment Processing')
@section('breadcrumb')
<li class="breadcrumb-item active">Payments</li>
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value text-warning">{{ $counts['payment_processing'] }}</div>
            <div class="stat-label">Processing</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-value text-success">{{ $counts['paid'] }}</div>
            <div class="stat-label">Paid</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 px-4">
        <i class="bi bi-cash-stack me-2 text-muted"></i>Payment Queue
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">Invoice #</th>
                    <th>Supplier</th>
                    <th>DO Number</th>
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
                    <td>{{ $inv->supplier?->supplier_name ?? '—' }}</td>
                    <td>{{ $inv->deliveryOrder?->do_number ?? '—' }}</td>
                    <td>RM {{ number_format($inv->total, 2) }}</td>
                    <td>
                        <span class="status-chip chip-{{ $inv->status }}">
                            {{ ucfirst(str_replace('_',' ',$inv->status)) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $inv->updated_at?->format('d M Y') ?? '—' }}</td>
                    <td>
                        <a href="{{ route('finance.invoice.show', $inv->invoice_id) }}" class="btn btn-sm btn-outline-primary">
                            Update
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No payment items found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

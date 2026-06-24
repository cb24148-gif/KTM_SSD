@extends('module4.finance.layout')

@section('title', 'Finance Dashboard')
@section('page-title', 'Finance Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-2">
        <div class="stat-card">
            <div class="stat-value">{{ $counts['pending'] }}</div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="stat-card">
            <div class="stat-value">{{ $counts['finance_review'] }}</div>
            <div class="stat-label">Under Review</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="stat-card">
            <div class="stat-value">{{ $counts['payment_processing'] }}</div>
            <div class="stat-label">Processing</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="stat-card">
            <div class="stat-value text-success">{{ $counts['paid'] }}</div>
            <div class="stat-label">Paid</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="stat-card">
            <div class="stat-value text-danger">{{ $counts['rejected'] }}</div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-2">
        <div class="stat-card">
            <div class="stat-value">{{ $counts['all'] }}</div>
            <div class="stat-label">Total Invoices</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
        <span><i class="bi bi-receipt me-2 text-muted"></i>Recent Invoices</span>
        <a href="{{ route('finance.invoices') }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">Invoice #</th>
                    <th>Supplier</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent as $inv)
                <tr>
                    <td class="px-4 fw-semibold">{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->supplier?->supplier_name ?? '—' }}</td>
                    <td>RM {{ number_format($inv->total, 2) }}</td>
                    <td>
                        <span class="status-chip chip-{{ $inv->status }}">
                            {{ ucfirst(str_replace('_',' ',$inv->status)) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.8rem;">
                        {{ $inv->created_at?->format('d M Y') ?? '—' }}
                    </td>
                    <td>
                        <a href="{{ route('finance.invoice.show', $inv->invoice_id) }}" class="btn btn-sm btn-outline-primary">Review</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-body d-flex gap-3 flex-wrap py-3 px-4">
                <a href="{{ route('finance.invoices') }}" class="btn btn-primary">
                    <i class="bi bi-receipt me-1"></i> Review Invoices
                </a>
                <a href="{{ route('finance.payments') }}" class="btn btn-outline-primary">
                    <i class="bi bi-cash-stack me-1"></i> Payment Processing
                </a>
                <a href="{{ route('finance.history') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-clock-history me-1"></i> Finance History
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

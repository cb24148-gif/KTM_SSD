@extends('module4.finance.layout')

@section('title', 'Finance History')
@section('page-title', 'Finance History')
@section('breadcrumb')
<li class="breadcrumb-item active">History</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header py-3 px-4">
        <i class="bi bi-clock-history me-2 text-muted"></i>Completed Invoices (Paid & Rejected)
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-4">Invoice #</th>
                    <th>Supplier</th>
                    <th>Total</th>
                    <th>Final Status</th>
                    <th>Last Updated</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td class="px-4 fw-semibold">{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->supplier?->supplier_name ?? '—' }}</td>
                    <td>RM {{ number_format($inv->total, 2) }}</td>
                    <td>
                        <span class="status-chip chip-{{ $inv->status }}">
                            {{ ucfirst(str_replace('_',' ',$inv->status)) }}
                        </span>
                    </td>
                    <td class="text-muted" style="font-size:.8rem;">{{ $inv->updated_at?->format('d M Y, H:i') ?? '—' }}</td>
                    <td>
                        <a href="{{ route('finance.invoice.show', $inv->invoice_id) }}" class="btn btn-sm btn-outline-secondary">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No completed invoices yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

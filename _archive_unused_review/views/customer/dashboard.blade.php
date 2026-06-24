@extends('customer.layout')

@section('title', 'Customer Dashboard')
@section('page-title', 'Customer Dashboard')

@section('content')
<div class="alert alert-info mb-4" style="border-radius:8px;border:none;">
    <i class="bi bi-info-circle me-2"></i>
    Welcome, <strong>{{ session('username') }}</strong>. This portal is read-only. Contact KTMB for queries.
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $totalDos }}</div>
                    <div class="stat-label">Delivery Orders</div>
                </div>
                <div class="stat-icon" style="background:#f3e8ff;">
                    <i class="bi bi-truck" style="color:#6d28d9;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value text-success">{{ $approvedDos }}</div>
                    <div class="stat-label">Approved DOs</div>
                </div>
                <div class="stat-icon" style="background:#d1fae5;">
                    <i class="bi bi-check-circle" style="color:#065f46;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $totalInvoices }}</div>
                    <div class="stat-label">Total Invoices</div>
                </div>
                <div class="stat-icon" style="background:#dbeafe;">
                    <i class="bi bi-receipt" style="color:#1e40af;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value text-success">{{ $paidInvoices }}</div>
                    <div class="stat-label">Paid Invoices</div>
                </div>
                <div class="stat-icon" style="background:#d1fae5;">
                    <i class="bi bi-cash-coin" style="color:#065f46;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
        <span><i class="bi bi-truck me-2 text-muted"></i>Recent Delivery Orders</span>
        <a href="{{ route('customer.dos') }}" class="btn btn-sm btn-outline-secondary">View All</a>
    </div>
    <div class="card-body p-0">
        @forelse($recentDos as $do)
        <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
            <div>
                <div class="fw-semibold" style="font-size:.88rem;">{{ $do->do_number }}</div>
                <div class="text-muted" style="font-size:.78rem;">
                    {{ $do->supplier?->supplier_name ?? '—' }} &mdash;
                    {{ $do->do_date ? \Carbon\Carbon::parse($do->do_date)->format('d M Y') : '—' }}
                </div>
            </div>
            <span class="status-chip chip-{{ $do->status }}">{{ ucfirst(str_replace('_',' ',$do->status)) }}</span>
        </div>
        @empty
        <div class="px-4 py-4 text-center text-muted" style="font-size:.88rem;">No delivery orders found.</div>
        @endforelse
    </div>
</div>
@endsection

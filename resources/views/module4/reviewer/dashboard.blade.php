@extends('module4.reviewer.layout')

@section('title', 'Review Dashboard')
@section('page-title', 'Review Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-value">{{ $pendingDos }}</div>
                    <div class="stat-label">Pending DO Reviews</div>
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
                    <div class="stat-value">{{ $underReviewDos }}</div>
                    <div class="stat-label">DOs Under Review</div>
                </div>
                <div class="stat-icon" style="background:#fef3c7;">
                    <i class="bi bi-hourglass-split" style="color:#92400e;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                <span><i class="bi bi-truck me-2 text-muted"></i>Recent DO Decisions</span>
                <a href="{{ route('reviewer.do.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentDos as $do)
                <div class="d-flex align-items-center justify-content-between px-4 py-3 border-bottom">
                    <div>
                        <div class="fw-600" style="font-size:.88rem;">{{ $do->do_number }}</div>
                        <div class="text-muted" style="font-size:.78rem;">{{ $do->supplier?->supplier_name ?? 'Unknown Supplier' }}</div>
                    </div>
                    <span class="status-chip chip-{{ $do->status }}">{{ ucfirst(str_replace('_',' ',$do->status)) }}</span>
                </div>
                @empty
                <div class="px-4 py-4 text-center text-muted" style="font-size:.88rem;">No recent decisions.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-body d-flex gap-3 flex-wrap py-3 px-4">
                <a href="{{ route('reviewer.do.index') }}" class="btn btn-primary">
                    <i class="bi bi-truck me-1"></i> Review Delivery Orders
                </a>
                <a href="{{ route('reviewer.history') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-clock-history me-1"></i> View History
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

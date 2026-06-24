@extends('shared.admin.layout')

@section('title', 'Purchase Orders')
@section('page-title', 'Purchase Orders')
@section('breadcrumb')
<li class="breadcrumb-item active">Purchase Orders</li>
@endsection

@section('content')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.purchase-orders.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>New Purchase Order
    </a>
</div>

{{-- Status filter tabs --}}
@php
    $statuses = ['all' => $pos->count(), 'approved' => $pos->where('status','approved')->count(), 'draft' => $pos->where('status','draft')->count(), 'cancelled' => $pos->where('status','cancelled')->count()];
    $filter = request('status', 'all');
    $filtered = $filter === 'all' ? $pos : $pos->where('status', $filter);
@endphp
<div class="d-flex gap-2 mb-3 flex-wrap">
    @foreach(['all' => 'All', 'approved' => 'Approved', 'draft' => 'Draft', 'cancelled' => 'Cancelled'] as $key => $label)
    <a href="{{ request()->fullUrlWithQuery(['status' => $key]) }}"
       class="btn btn-sm {{ $filter === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
        {{ $label }}
        <span class="badge {{ $filter === $key ? 'bg-white text-primary' : 'bg-secondary text-white' }} ms-1">
            {{ $statuses[$key] }}
        </span>
    </a>
    @endforeach
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between py-3">
        <span><i class="bi bi-file-earmark-text me-2"></i>Purchase Orders</span>
        <span class="badge bg-secondary">{{ $filtered->count() }} records</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>PO Number</th>
                    <th>Vendor</th>
                    <th>Project Ref</th>
                    <th class="text-end">Amount (RM)</th>
                    <th>Issued</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Doc</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($filtered as $po)
                @php $v = $vendors[$po->vendor_number] ?? null; @endphp
                <tr>
                    <td class="fw-bold font-monospace" style="font-size:.85rem;">{{ $po->po_number }}</td>
                    <td>
                        @if($v)
                            <div style="font-size:.87rem;font-weight:600;">{{ $v->supplier_name }}</div>
                            <div class="text-muted font-monospace" style="font-size:.74rem;">{{ $v->vendor_number }}</div>
                        @else
                            <span class="text-muted" style="font-size:.85rem;">{{ $po->vendor_number ?? '-' }}</span>
                        @endif
                    </td>
                    <td class="text-muted" style="font-size:.83rem;">{{ $po->ktm_project_ref ?? '-' }}</td>
                    <td class="text-end" style="font-size:.85rem;">
                        {{ $po->amount ? number_format($po->amount, 2) : '-' }}
                    </td>
                    <td style="font-size:.82rem;">{{ $po->issued_date?->format('d M Y') ?? '-' }}</td>
                    <td style="font-size:.82rem;">
                        @if($po->expiry_date)
                            @php $exp = $po->expiry_date; @endphp
                            <span class="{{ $exp->isPast() ? 'text-danger' : '' }}">{{ $exp->format('d M Y') }}</span>
                        @else -
                        @endif
                    </td>
                    <td>
                        @if($po->status === 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($po->status === 'draft')
                            <span class="badge bg-warning text-dark">Draft</span>
                        @else
                            <span class="badge bg-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        @if($po->document_path)
                            <a href="{{ asset('storage/' . $po->document_path) }}" target="_blank"
                               class="btn btn-sm btn-outline-secondary" title="View Document">
                                <i class="bi bi-paperclip"></i>
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.purchase-orders.show', $po->po_id) }}"
                           class="btn btn-sm btn-outline-primary me-1" style="font-size:.75rem;">View</a>
                        <a href="{{ route('admin.purchase-orders.edit', $po->po_id) }}"
                           class="btn btn-sm btn-outline-secondary" style="font-size:.75rem;">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>
                        No purchase orders found.
                        <a href="{{ route('admin.purchase-orders.create') }}">Create the first one</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
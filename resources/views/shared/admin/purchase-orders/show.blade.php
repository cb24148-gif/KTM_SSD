@extends('shared.admin.layout')

@section('title', 'PO - ' . $po->po_number)
@section('page-title', 'Purchase Order')
@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.purchase-orders.index') }}" class="text-decoration-none">Purchase Orders</a>
</li>
<li class="breadcrumb-item active">{{ $po->po_number }}</li>
@endsection

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center gap-2">
        @if($po->status === 'approved')
            <span class="badge bg-success fs-6">Approved</span>
        @elseif($po->status === 'draft')
            <span class="badge bg-warning text-dark fs-6">Draft</span>
        @else
            <span class="badge bg-danger fs-6">Cancelled</span>
        @endif
        <span class="text-muted" style="font-size:.85rem;">
            Created by {{ $po->created_by ?? 'system' }}
            @if($po->created_at) &middot; {{ $po->created_at->format('d M Y') }}@endif
        </span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.purchase-orders.print', $po->po_id) }}" target="_blank"
           class="btn btn-sm btn-outline-success">
            <i class="bi bi-printer me-1"></i>Print / View PO
        </a>
        <a href="{{ route('admin.purchase-orders.edit', $po->po_id) }}" class="btn btn-sm btn-primary">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('admin.purchase-orders.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">

    {{-- Left: PO Details --}}
    <div class="col-lg-8">

        <div class="card mb-4">
            <div class="card-header py-3">
                <i class="bi bi-file-earmark-text me-2"></i>Purchase Order Details
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">PO Number</div>
                        <div class="fw-bold font-monospace mt-1" style="font-size:1.05rem;color:#003087;">{{ $po->po_number }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">KTM Project Ref</div>
                        <div class="mt-1" style="font-size:.92rem;">{{ $po->ktm_project_ref ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Contract Amount</div>
                        <div class="fw-bold mt-1" style="font-size:.95rem;">
                            {{ $po->amount ? 'RM ' . number_format($po->amount, 2) : '-' }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Status</div>
                        <div class="mt-1">
                            @if($po->status === 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($po->status === 'draft')
                                <span class="badge bg-warning text-dark">Draft</span>
                            @else
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Issue Date</div>
                        <div class="mt-1" style="font-size:.9rem;">{{ $po->issued_date?->format('d M Y') ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Expiry Date</div>
                        <div class="mt-1" style="font-size:.9rem;">
                            @if($po->expiry_date)
                                <span class="{{ $po->expiry_date->isPast() ? 'text-danger fw-bold' : '' }}">
                                    {{ $po->expiry_date->format('d M Y') }}
                                    @if($po->expiry_date->isPast()) (Expired) @endif
                                </span>
                            @else -
                            @endif
                        </div>
                    </div>
                    @if($po->description)
                    <div class="col-12">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Description</div>
                        <div class="mt-1" style="font-size:.9rem;white-space:pre-line;">{{ $po->description }}</div>
                    </div>
                    @endif
                    @if($po->notes)
                    <div class="col-12">
                        <div class="text-muted" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;">Internal Notes</div>
                        <div class="mt-1 p-3 rounded" style="font-size:.88rem;background:#f8f9fa;white-space:pre-line;">{{ $po->notes }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Items --}}
        @php $poItems = $po->getItemsArray(); @endphp
        <div class="card mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <span><i class="bi bi-list-ul me-2"></i>Items</span>
                <span class="badge bg-secondary">{{ count($poItems) }}</span>
            </div>
            @if(!empty($poItems) && ($poItems[0]['description'] ?? '') !== '')
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead style="background:#f8f9fa;">
                        <tr>
                            <th style="width:100px;font-size:.75rem;">Item No.</th>
                            <th style="font-size:.75rem;">Description</th>
                            <th style="width:120px;font-size:.75rem;">Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($poItems as $item)
                        <tr>
                            <td class="font-monospace fw-bold ps-3" style="font-size:.85rem;color:#003087;">
                                {{ $item['item_no'] ?? '-' }}
                            </td>
                            <td style="font-size:.88rem;">{{ $item['description'] ?? '-' }}</td>
                            <td class="text-center fw-bold" style="font-size:.88rem;">{{ $item['quantity'] ?? 1 }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="card-body text-muted text-center py-4" style="font-size:.87rem;">
                <i class="bi bi-inbox d-block mb-1" style="font-size:1.5rem;"></i>
                No items added yet.
                <a href="{{ route('admin.purchase-orders.edit', $po->po_id) }}">Add items</a>
            </div>
            @endif
        </div>

        {{-- Uploaded document (optional, legacy) --}}
        @if($po->document_path)
        <div class="card mb-4">
            <div class="card-header py-3">
                <i class="bi bi-paperclip me-2"></i>Attached Document
            </div>
            <div class="card-body">
                @php
                    $ext    = strtolower(pathinfo($po->document_path, PATHINFO_EXTENSION));
                    $docUrl = asset('storage/' . $po->document_path);
                    $isImg  = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                @endphp
                @if($isImg)
                    <img src="{{ $docUrl }}" alt="PO Document"
                         style="max-width:100%;border-radius:8px;border:1px solid #e5e7eb;">
                @else
                    <div class="d-flex align-items-center gap-3 p-3"
                         style="background:#fef2f2;border-radius:8px;">
                        <i class="bi bi-file-pdf" style="font-size:2rem;color:#dc2626;"></i>
                        <div>
                            <div class="fw-bold" style="font-size:.9rem;">Attached PDF</div>
                            <a href="{{ $docUrl }}" target="_blank"
                               class="btn btn-sm btn-outline-danger mt-2">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Open PDF
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        @endif

    </div>

    {{-- Right: Vendor + Delivery Orders --}}
    <div class="col-lg-4">

        {{-- Vendor Card --}}
        <div class="card mb-3">
            <div class="card-header py-2 px-3">
                <i class="bi bi-shop me-1 text-muted"></i>
                <strong style="font-size:.88rem;">Assigned Vendor</strong>
            </div>
            @if($vendor)
            <div class="card-body px-3 py-2" style="font-size:.87rem;">
                <div class="fw-bold">{{ $vendor->supplier_name }}</div>
                <div class="text-muted font-monospace" style="font-size:.8rem;">{{ $vendor->vendor_number }}</div>
                @if($vendor->email)<div class="text-muted mt-1">{{ $vendor->email }}</div>@endif
                @if($vendor->phone)<div class="text-muted">{{ $vendor->phone }}</div>@endif
                @if($vendor->contact_person)<div class="text-muted">Contact: {{ $vendor->contact_person }}</div>@endif
            </div>
            @else
            <div class="card-body px-3 py-2 text-muted" style="font-size:.85rem;">
                Vendor not found ({{ $po->vendor_number ?? 'no vendor_number' }})
            </div>
            @endif
        </div>

        {{-- Delivery Orders using this PO --}}
        @php
            $relatedDos = \App\Models\Module2\DeliveryOrder::where('po_number', $po->po_number)
                ->orderByDesc('created_at')->get();
        @endphp
        <div class="card mb-3">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <span>
                    <i class="bi bi-truck me-1 text-muted"></i>
                    <strong style="font-size:.88rem;">Delivery Orders</strong>
                </span>
                <span class="badge bg-secondary">{{ $relatedDos->count() }}</span>
            </div>
            <div class="card-body p-0">
                @forelse($relatedDos as $do)
                <div class="px-3 py-2 border-bottom" style="font-size:.85rem;">
                    <div class="fw-bold font-monospace">{{ $do->do_number }}</div>
                    <div class="d-flex align-items-center gap-2 mt-1">
                        <span class="badge
                            {{ $do->status === 'approved' ? 'bg-success' :
                               ($do->status === 'rejected' ? 'bg-danger' :
                               ($do->status === 'submitted' || $do->status === 'under_review' ? 'bg-info' : 'bg-secondary')) }}"
                            style="font-size:.7rem;">
                            {{ ucfirst(str_replace('_',' ',$do->status)) }}
                        </span>
                        @if($do->do_date)
                        <span class="text-muted" style="font-size:.78rem;">{{ \Carbon\Carbon::parse($do->do_date)->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="px-3 py-3 text-muted text-center" style="font-size:.85rem;">
                    No DOs created from this PO yet.
                </div>
                @endforelse
            </div>
        </div>

        {{-- Quick actions --}}
        <div class="card">
            <div class="card-body py-3 px-3">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.purchase-orders.print', $po->po_id) }}" target="_blank"
                       class="btn btn-outline-success btn-sm">
                        <i class="bi bi-printer me-1"></i>Print / View PO
                    </a>
                    <a href="{{ route('admin.purchase-orders.edit', $po->po_id) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil me-1"></i>Edit this PO
                    </a>
                    <a href="{{ route('admin.purchase-orders.create') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-plus me-1"></i>Create Another PO
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection